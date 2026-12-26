export const isAccountNumber = (text) => /^\d{10}$/.test(text);

// 1510268753 becomes 1510 268 753, also while it is not complete yet.
export const groupAccount = (digits) =>
    [digits.slice(0, 4), digits.slice(4, 7), digits.slice(7)].filter(Boolean).join(' ');

// Reads the digits of a field and writes them back in groups, with the cursor in the same place.
export function readAccount(input) {
    const before = input.value.slice(0, input.selectionStart).replace(/\D/g, '').length;
    const digits = input.value.replace(/\D/g, '').slice(0, 10);
    input.value = groupAccount(digits);
    const at = groupAccount(digits.slice(0, before)).length;
    input.setSelectionRange(at, at);

    return digits;
}

// Asks the server who owns an account. Throws an Error with a message for the user.
export async function findAccount({ url, token }, accountNumber) {
    if (!isAccountNumber(accountNumber)) {
        throw new Error('An account number has 10 digits.');
    }

    let response;
    let data;

    try {
        response = await fetch(url, {
            method: 'POST',
            headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
            body: JSON.stringify({ account_number: accountNumber }),
        });
        data = await response.json();
    } catch {
        throw new Error('Could not check the account. Try again.');
    }

    if (response.status === 429) {
        throw new Error('Too many checks. Wait a minute and try again.');
    }

    if (!response.ok) {
        throw new Error(data.message);
    }

    return data.name;
}
