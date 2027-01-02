# AurumPay: technical specification

Demo wallet. Server-rendered Laravel, no API, no real money. `README.md` is the step-by-step guide for people; everything technical is here.

**Stack:** PHP 8.4+ (`bcmath`, `pdo_sqlite`), Laravel 13, Blade, Tailwind 4 (tokens in CSS, no config file), Alpine 3, three.js, jsQR, Vite 8, PHPUnit 13. SQLite by default, PostgreSQL works too (`database/DEMO-ACCOUNTS.txt`). Sessions and cache are in the database.

## Commands

```bash
composer run setup          # packages, .env, key, database, build
php artisan db:seed         # demo data: maya.putri@example.com, password "password", PIN "123456"
php artisan serve           # http://localhost:8000
npm run dev                 # while changing CSS or JS
npm run build               # afterwards, when "dev" is not running
php artisan test            # add --filter=name for one
vendor/bin/pint --dirty     # style of changed PHP files
```

A page without styling: `public/hot` was left behind by a stopped `npm run dev`. Delete it.

## Where things are

```
app/Http/Controllers/   one per subject, thin
app/Services/           the rules: money, PIN, rates, accounts
app/Support/            small helpers for showing things
app/Enums/              Currency, CardStyle
database/seeders/       PeopleSeeder, then PaymentHistorySeeder
resources/views/
  pages/                one file per page, in folders per subject: account, auth, card, home, money, people, pockets
  components/           parts used more than once, in the same kind of folders (list below)
  errors/               404, 419, 429, offline
resources/js/
  app.js                registers everything
  forms/                one script per form
  page/                 behaviour of the page: menu, windows, camera, short messages
  card-3d/              index (scene), light (reflections), move (dragging)
  shared/               money, pocket-amount, account-number
resources/css/          app.css imports one file per subject
tests/Feature/          one file per subject
```

A page over about 100 lines has a folder with its name for its parts: `pages/money/send.blade.php` includes `pages/money/send/who.blade.php`. Parts share the variables of the page. Used on more than one page: make it a component.

## Request to response

Route (`routes/web.php`) → controller: validates, calls a service, redirects → service: changes data in one transaction → next page shows the result. Controllers never write a balance. Views never query, except through `auth()->user()`.

## Data

All money columns are decimals. `created_at` is UTC and shown in `config('app.display_timezone')` (Asia/Jakarta).

| Table | Columns that matter | Rules |
|---|---|---|
| `users` | `name`, `email`, `account_number`, `password`, `pin` (both hashed), `card_style`, `deleted_at` | `email` and `account_number` unique. Soft deletes |
| `pockets` | `user_id`, `currency`, `balance` | One per user and currency. Balance ≥ 0 (triggers in SQLite, CHECK elsewhere) |
| `transfers` | `reference` `TRF-…`, `sender_id`, `recipient_id`, `currency`, `amount`, `notes` | One per payment |
| `conversions` | `reference` `CNV-…`, `user_id`, `from_/to_currency`, `from_/to_amount`, `rate`, `rate_date` | One per conversion |
| `transactions` | `user_id`, `type`, `currency`, `amount` (signed), `balance_after`, `description`, `notes`, `transfer_id`, `conversion_id`, `idempotency_key` | The history. Key unique per user |
| `exchange_rates` | `currency`, `per_dollar`, `published_on`, `fetched_at` | One row per currency |
| `recipients` | `user_id`, `recipient_account_number`, `recipient_name` | Saved people. Unique per user and number |

- `transactions.type`: `deposit`, `withdraw`, `transfer`, `conversion`.
- A transfer writes two `transactions` (sender −, recipient +), a conversion two (one per pocket). Only the first carries the `idempotency_key`.
- Order history by `id`, not by date.
- Foreign keys to `users` restrict deletion, except `recipients`.
- A migration that rebuilds `pockets` in SQLite must create its balance triggers again.

## Money rules

1. Only `WalletService` changes a balance. Every change writes a line with `balance_after`.
2. It locks the users (`lockForUpdate`, ordered by id) before it reads a pocket. The order prevents deadlocks.
3. Amounts are strings: `bcmath` in PHP, `BigInt` in `resources/js/shared/money.js`. Never store the result of a float.
4. Conversions cut off after the last cent, in PHP and JavaScript alike, so what the page shows is what the server does.
5. Every money form holds `<x-form.key />`. The same key again returns the first transaction; `wasRecentlyCreated` tells them apart.
6. Validate an amount with `Currency::amountRules()`: at least 1, at most `limit()`, no more than `decimals()` (0 for IDR and JPY).
7. Confirm the PIN before looking up an account, so numbers can't be tested without it.
8. A transfer keeps its currency and opens a pocket for the recipient when needed.

## Services and support (`app/`)

| Class | Contract |
|---|---|
| `Services/WalletService` | `deposit`, `withdraw`, `transfer`, `convert` → `Transaction`. Throws `ValidationException` on `amount` or `account_number` |
| `Services/PinService` | `confirm(User, pin)`. Error `pin` with the tries left; `pin_locked` from the 5th wrong try, 15 minutes. Counts before it checks |
| `Services/ExchangeRates` | `available()`, `rate(from, to)` with 14 decimals, `publishedOn()`. Scoped: one set of rates per request |
| `Services/AccountFinder` | `findOther(User, number)`: the owner of an account number. Error `account_number` for an unknown number or your own |
| `Services/AccountDeleter` | Removes the user's own data, renames the other side to "Deleted account", soft deletes the row |
| `Services/QrCodeService` | `svg(text)` → inline SVG |
| `Enums/Currency` | Cases in display order. `BASE` = IDR. `format`, `signed`, `number`, `label`, `word`, `plural`, `forScript` |
| `Enums/CardStyle` | `black` (default), `bronze`, `white`, `gold`. Colours are in `cards.css` |
| `Support/Money` | `account()` groups a number `3517 688 746`; `rate()` writes from the stronger currency: `1 USD = Rp18,429` |
| `Support/FormOptions` | First values for the money forms, including old input after an error |
| `Support/LocalTime` | `format(time, 'j F Y')` and `day(time)` (Today, Yesterday, 3 May) in the display time zone |
| `Support/Text` | `initials('Budi Santoso')` → `BS` |
| `Support/Appearance` | Reads the cookies `theme`, `menu`, `hide_menu` |

**Rates:** `api.frankfurter.dev` (ECB, base USD, no key), 4 s timeout. Fetched again after 60 minutes, retried 5 minutes after a failure. The saved rates work for 7 days, then converting is off. The form posts the exact rate it showed; another rate gives error `rate` and moves nothing.

## Routes

| Controller | Does |
|---|---|
| `HomeController` | Home of one pocket |
| `TransferController` | Send |
| `FundsController` | Add money, Withdraw |
| `ConversionController` | Convert |
| `HistoryController` | History and receipts |
| `PocketController`, `CardController`, `RecipientController` | Pockets, card style, saved people |
| `AuthController`, `ProfileController`, `DeleteAccountController`, `AppearanceController` | Account and settings |

Everything under `/dashboard` needs a login.

| Path | GET | POST |
|---|---|---|
| `/` | Welcome, or Home when logged in | |
| `/auth/login`, `/auth/signup` | Forms | Log in: 5 tries a minute per email and address (error `locked` = seconds). Sign up → `/dashboard/card/ready` once |
| `/dashboard?pocket=USD` | Home for one pocket, 7 latest lines | |
| `/dashboard/add`, `/dashboard/withdraw` | Forms | `/dashboard/funds` with `type` |
| `/dashboard/transfer?account_number=` | Send | Send → receipt |
| `/dashboard/convert?pocket=` | Convert | Convert → receipt |
| `/dashboard/activity?search=&direction=in\|out` | History, 15 a page | |
| `/dashboard/activity/{id}` | Receipt. 404 for anyone but the owner | |
| `/dashboard/pockets`, `…/open` | Pockets, closed currencies | Open a pocket |
| `/dashboard/card`, `…/style`, `…/ready` | Card and QR code | `…/style` saves |
| `/dashboard/recipients`, `…/new` | People, 12 a page | Save. `…/verify` returns `{name}` as JSON, 10 a minute |
| `/dashboard/qrscan`, `/dashboard/more`, `/dashboard/appearance`, `/dashboard/profile` | Pages | Appearance writes cookies. Profile needs the current password for a new email or password |
| `/dashboard/profile/delete` | Form | Needs the password. Error bag `deletion` |
| `/offline` | Saved by `public/sw.js`, shown without internet | |

Read query values with `queryText()` / `queryPocket()` and a posted currency with `formPocket()` (all in `Controller`): anyone can send an array or nonsense.

## Views (`resources/views/components`)

| Folder | Parts |
|---|---|
| `layout` | `page` (frame after login), `auth` (frame for Log in and Sign up), `message` (error pages), `head`, `header`, `phone-header`, `phone-menu` with `floating-item` or `docked-item`, `toast`, `brand`, `account-button` |
| `ui` | `button`, `window`, `notice`, `empty`, `info-row`, `menu-link`, `logo` |
| `form` | `field`, `pin`, `pin-check` (PIN or "locked"), `amount`, `big-amount` (phone), `search`, `error`, `key` |
| `money` | `transactions`, `receipt`, `funds-form`, `quick-amounts`, `not-enough`, `action-tile` |
| `pocket` | `tabs`, `row`, `flag`, `picker` (window with currencies), `choice` (half of the converter), `closed` |
| `card` | `account`, `qr`, `mini`, `style-picker` |
| `people`, `account` | `row`, `form` · `delete-form`, `tiny-screen` |

- `<x-layout.page>` props: `title`, `heading`, `back`, `menu`, `fade`, `glow`, `glow-bind`, `bare`, `tall`. Slots: `top` (on the glow), default (on the sheet), `left`, `right`. `pages/welcome` stands alone.
- `<x-ui.window>` is a `<dialog>`: a sheet from the bottom on a phone, a panel from 1024 px.
- `data-window="id"` on a link opens that window on a big screen and follows the link on a phone. Add money, Withdraw, Add person and Delete account work this way, so each form exists as a page and in a window.
- `data-open`, `data-close`, `data-copy` work everywhere (`page/buttons.js`).

## Scripts (`resources/js`)

Alpine components, registered in `app.js`: `fundsForm`, `sendForm`, `convertForm` (all on top of `pocket-amount.js`), `recipientForm`, `loginForm`, `appearanceForm`, `scanner`, `toast`.

- `combine()` merges components and keeps getters alive. Object spread would freeze them.
- `sendForm` is three steps on a phone and one page from 1024 px, with the same fields.
- `typeAmount()` writes the commas while typing and keeps the cursor in place. A typed comma is a decimal point.
- Loaded only when needed: `card-3d/` with three.js (Welcome), `jsqr` (after "Start camera").
- The 3D card stays a picture without WebGL, with reduced motion, or in data-saving mode.

## Design (`resources/css`)

`tokens.css` colours, sizes, corners · `base.css` elements, scrollbar, print · `page.css` glow, sheet, `short:`, rows, grouped lists · `glass.css` the floating material · `cards.css` card styles · `windows.css` dialogs · `page-transitions.css` · `fonts.css`


- Two halves on every page: the **glow** (dark in both themes) and the **sheet** (dark or light). Text uses `foreground` on the glow and `sheet-foreground` on the sheet.
- Use tokens, not raw colours. Two themes: `light-dark(light, dark)`. Theme `dark` (default), `light` or `auto` is `data-theme` on `<html>`, set by the server, so nothing flashes.
- `--d` on a page puts the full bronze at its lowest text, so words never land on bright gold.
- The look follows Apple, the glow and the gold are ours. Greys have a little blue (red = green, blue +2 to +5), and a higher surface is lighter: `sheet`, `sheet-card`, `sheet-muted`. A window starts one step higher (`windows.css`).
- Rows that belong together: `group-list` on the `ul` or `dl`. A row under the mouse gets a rounded fill, 8px inside the card, and the lines above and below it fade out. Two columns: add `in-pairs`. Thin lines (0.5px) between rows, no borders around things, quiet buttons are grey and filled.
- `glass` is only for what floats: the phone menu and short messages. Never for lists, cards or windows. It turns solid with reduced transparency or more contrast. `data-refract` bends the page at its edge (`page/refraction.js`, Chromium only).
- Gold is for the brand and the main action: one gold action per screen. On a phone with the menu that is Scan, so use `ink` there.
- Everything you can press shows it: `:active` in `base.css`, a fill for rows. At least 44px to tap.
- Corners: 6 small, 10 fields and squares, 14 tiles and messages, 20 lists, sheets and windows, 22 cards, pills for buttons.
- San Francisco on Apple devices, Instrument Sans elsewhere, equal-width digits everywhere. Sentence case, no capitals. Type sizes are Apple's text styles: `text-label` … `text-title`, and ours for amounts up to `text-amount-xl`.
- No active border on fields. Errors have a red one.
- From one page to another the named parts glide (view transitions, `view-transition-class: solid`). Only after login. Between two pockets on Home only what differs fades, 0.2s (type `pocket`, set in `head.blade.php`).
- Layout changes at 640 and 1024 px, and `short:` for a phone on its side. Check 320, 390, 754, 1024 and 1440 px.
- The custom scrollbar is only for a mouse from 1024 px. Below that it makes phone previews scroll sideways.

## Words

Short and plain. Say what happened to the money: "Wrong PIN. No money moved." Amounts are `Rp7,110,000`, minus is `−`.

## Tests (`tests/Feature`)

| File | About |
|---|---|
| `WalletTest` | Money and PIN |
| `ConversionTest` | Rates and pockets |
| `AccountTest` | Sign up, log in, card, deleting |
| `HistoryTest` | Receipts, search, money in and out |
| `RecipientTest` | Saved people |
| `PagesTest` | Every page opens, and only after login |
| `DemoDataTest` | The demo data adds up |

- `TestCase` blocks the internet: use `Http::fake()` for rates.
- `User::factory()->withBalance('100.00', Currency::USD)`. Tests make their own data and don't use the seeders.
- A new page goes into the list in `PagesTest`. A new money or account rule needs its own test.
- Two test runs at once need their own `VIEW_COMPILED_PATH` on Windows, or they fight over compiled pages.

## Demo data

`PeopleSeeder` makes Maya Putri and 12 others, `PaymentHistorySeeder` gives them 118 days of payments up to today, through `WalletService` with a moved clock. The random numbers have a fixed seed. No Faker, so it also runs without dev packages. The list of logins is `database/DEMO-ACCOUNTS.txt`: change both together. Everyone knows these passwords, so never seed a public site.

## Code style

Readable before clever or short. One job per method, names that say what something is, comments only for the reason. PHP: `vendor/bin/pint`. Blade: tags with children on their own lines, about 120 characters wide (`.bladeformatterrc.json`; that formatter breaks PHP inside `:x-data`, so check its result).

## Watch out

- Text that a script fills in also needs a first value from the server, or the page jumps while it loads.
- `x-show` elements that start hidden need `x-cloak`.
- Icons are Heroicons: `<x-heroicon-o-name>`, or `-s-` for solid.
- PHP on Windows has no certificate list, so `ExchangeRates` uses the one of Windows there.
- Never commit `.env` or a database file.
