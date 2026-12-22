<?php

namespace App\Http\Controllers;

use App\Http\Requests\Account\AccountRequest;
use App\Services\AccountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function __construct(private readonly AccountService $accounts) {}

    public function edit(Request $request): View
    {
        return view('account.edit', ['user' => $request->user()]);
    }

    public function update(AccountRequest $request): RedirectResponse
    {
        $this->accounts->update($request->user(), $request->validated('name'), $request->file('photo'));

        return redirect()->route('account.edit')->with('status', 'Conta atualizada.');
    }
}
