<?php

namespace App\Http\Controllers;

use App\Models\Recipient;
use App\Services\AccountFinder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * The people a user saved. The app calls this page "People".
 */
class RecipientController extends Controller
{
    private const PER_PAGE = 12;

    public function index(Request $request): View
    {
        $search = $this->queryText($request, 'search');

        $recipients = Recipient::where('user_id', $request->user()->id)
            ->when($search !== '', fn ($query) => $query->whereAny(
                ['recipient_name', 'recipient_account_number'], 'like', "%$search%"
            ))
            ->latest('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('pages.people.index', ['recipients' => $recipients]);
    }

    public function store(Request $request, AccountFinder $accounts): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'account_number' => ['required', 'digits:10'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $accounts->findOther($user, $data['account_number']);

        // The database refuses duplicates too, so two requests at once still save one person.
        $recipient = Recipient::createOrFirst(
            ['user_id' => $user->id, 'recipient_account_number' => $data['account_number']],
            ['recipient_name' => $data['name']],
        );

        if (! $recipient->wasRecentlyCreated) {
            throw ValidationException::withMessages(['account_number' => 'You already saved this account.']);
        }

        return redirect()
            ->route('recipients.index')
            ->with('success', "{$data['name']} is saved.");
    }

    /**
     * Tells the page whose account a number is, while someone types it.
     */
    public function verify(Request $request, AccountFinder $accounts): JsonResponse
    {
        $data = $request->validate(['account_number' => ['required', 'digits:10']]);
        $account = $accounts->findOther($request->user(), $data['account_number']);

        return response()->json(['name' => $account->name]);
    }
}
