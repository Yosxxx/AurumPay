# AurumPay

**Know where your money went.** AurumPay is a wallet for the browser. You keep money in it, send it to other people, and change it into other currencies. After every payment you see what was left, so you never have to work it out yourself.

It's a demo for learning: **there is no real money in it.** Please don't use a password or PIN that you use anywhere else.

![The first page of AurumPay](docs/welcome.jpg)

[Why we made it](#why-we-made-it) · [What you can do](#what-you-can-do) · [Before and after](#before-and-after) · [Run it](#run-it-on-your-computer) · [Try it](#try-it-in-five-minutes) · [How it works](#how-it-works) · [About the project](#about-the-project)

## Why we made it

Most wallets show a list of payments and one balance. When the balance surprises you, you have to add everything up to find out why. AurumPay puts the balance next to each payment, for both people:

| | Amount | Left after it |
|---|---|---|
| Money added | +Rp500,000 | Rp500,000 |
| Lunch, to Ayu Lestari | −Rp50,000 | Rp450,000 |
| Taxi, from Citra Wulandari | +Rp25,000 | Rp475,000 |

## What you can do

| | |
|---|---|
| **Home** | See your balance, your latest payments and your card |
| **Add and withdraw** | Put demo money in, or take it out |
| **Send** | Pay someone by account number, from your saved people, or by scanning their QR code |
| **Receive** | Show your own QR code |
| **Pockets** | Keep rupiah, US dollar, euro, yen, pound and Singapore dollar apart |
| **Convert** | Change money between your pockets at a real exchange rate |
| **History** | Search all payments, see only money in or out, and open a receipt |
| **People** | Save the people you pay often |
| **Appearance** | Light or dark, and four styles for your card |

It works on phones, tablets and computers.

![Home, history and pockets on a phone](docs/phone.webp)

## Before and after

The first version was our course project in 2025. In December 2026 it was rebuilt from top to bottom.

| | Before: version 1 | After: version 2 |
|---|---|---|
| **Log in** | ![Log in, version 1](docs/before/login.jpg) | ![Log in, version 2](docs/after/login.jpg) |
| **Home** | ![Home, version 1](docs/before/home.jpg) | ![Home, version 2](docs/after/home.jpg) |
| **History** | ![History, version 1](docs/before/history.jpg) | ![History, version 2](docs/after/history.jpg) |
| **On a phone** | ![Home and sending on a phone, version 1](docs/before/phone.webp) | ![Home and sending on a phone, version 2](docs/after/phone.webp) |

What changed, besides the look:

- **The balance after each payment** is in the history. Version 1 showed only the amounts.
- **Six currencies**, each in its own pocket, with real exchange rates. Version 1 had only dollars.
- **The PIN is needed for every payment**, and locks after five wrong tries.
- **Receipts, a light theme and card styles** are new.

## Run it on your computer

**Step 1. Install three programs**, if you don't have them yet:

- [PHP](https://www.php.net/downloads) 8.4 or newer
- [Composer](https://getcomposer.org/download/)
- [Node.js](https://nodejs.org) 22.12 or newer

**Step 2. Get the project:**

```bash
git clone https://github.com/Yosxxx/AurumPay.git
cd AurumPay
```

**Step 3. Set it up.** This installs everything and makes your own empty database. It takes a few minutes.

```bash
composer run setup
```

**Step 4. Add the demo people** and four months of payments:

```bash
php artisan db:seed
```

**Step 5. Start it:**

```bash
php artisan serve
```

**Step 6. Open <http://localhost:8000> and log in:**

| Email | Password | PIN |
|---|---|---|
| `maya.putri@example.com` | `password` | `123456` |

To stop, press <kbd>Ctrl</kbd> + <kbd>C</kbd> in the window of step 5.

All other demo accounts, and how to use PostgreSQL instead of SQLite, are in [database/DEMO-ACCOUNTS.txt](database/DEMO-ACCOUNTS.txt).

| If this happens | Do this |
|---|---|
| The page has no colours | Run `npm run build` and load the page again |
| "Could not find driver" | Remove the `;` before `extension=pdo_sqlite` in `php.ini`. `php --ini` shows where that file is |
| Port 8000 is taken | Use `php artisan serve --port=8001` and open that number |
| You want to start again | `php artisan migrate:fresh --seed` empties the database and fills it with new demo data |

## Try it in five minutes

1. **Look at Home** as Maya. Every line shows what was left after it.
2. **Send Rp50,000 to Ayu Lestari.** Choose *Send*, tap the name, type the amount and enter the PIN.
3. **See the other side.** Open a private window and log in as `ayu.lestari@example.com`. The money is there, with your note.
4. **Convert some rupiah to yen.** You see the rate and the result before you confirm.
5. **Enter a wrong PIN.** Nothing moves, and AurumPay says so.
6. **Change the look** under your initials, *Appearance*.

## How it works

### Your account
When you sign up, you choose a password and a six-digit PIN. You get an account number of ten digits and an empty rupiah pocket. The **password** opens your account. The **PIN** confirms that money may leave it.

### Pockets
Each currency has its own pocket with its own balance. Rupiah is the main one: every account starts with it, and the total of all pockets is counted in it. You open other pockets when you need them.

### Sending money
1. Say who it is for. AurumPay shows the name that belongs to the account number, so you can check it.
2. Say how much, with a note if you like. The other person sees the note too.
3. Check what you keep, and enter your PIN.

The money stays in its own currency. If you send dollars to someone without a dollar pocket, they get one. A payment can't be taken back, so a receipt shows its details and its reference number.

You can't send more than you have, or send money to yourself.

### Changing money
Rates come from the European Central Bank, which publishes them once every working day. You see the rate, its date and what you will get before you confirm. There is no fee.

If the rate changes while you are looking at the page, nothing is changed yet: you first see the new amount. If there is no rate from the last seven days, converting is off until there is one.

### Keeping it safe
- After five wrong PINs, the PIN is locked for 15 minutes. After five wrong passwords, logging in is locked for a minute.
- Pressing a button twice never pays twice.
- Two payments at the same moment can't spend the same money.
- After every mistake you read what happened to your money: *"Wrong PIN. No money moved."*

### Deleting your account
Your name, email, pockets, history and saved people are removed, after you enter your password. The people you paid keep their side of each payment, under the name "Deleted account". Otherwise their own balance would no longer add up.

## How it is made

AurumPay is a [Laravel 13](https://laravel.com) application. Laravel gets every request, checks it, does the calculation and builds the page. The pages are styled with [Tailwind CSS](https://tailwindcss.com). [Alpine.js](https://alpinejs.dev) handles what happens while you type, and [three.js](https://threejs.org) draws the card on the first page. Exchange rates come through [Frankfurter](https://frankfurter.dev), and the icons are [Heroicons](https://heroicons.com).

The complete technical specification is in [CLAUDE.md](CLAUDE.md).

## About the project

AurumPay started as the group project for **Web Programming (COMP6821001)** at BINUS University, in November and December 2025.

| Learning outcome of the course | Where to see it |
|---|---|
| Describe the concept of web programming | Pages built on the server, forms, sessions, and rules that are checked on the server and not only in the browser |
| Design web applications with a structured approach | One frame and a set of small parts that every page reuses, for small and big screens |
| Identify a proper technique to build one | Laravel's routes, controllers, models, migrations, validation and tests |
| Create an application with a PHP framework that solves a problem | A wallet that explains its own balance |

### Two versions

- [**Version 1**](https://github.com/Yosxxx/AurumPay/tree/v1.0.0) is the group project as it was handed in for the course.
- **Version 2**, this one, is a rebuild from December 2026, made with the help of AI (Claude). It has a new design, pockets, conversions and the safety rules above. [See the difference](#before-and-after).
