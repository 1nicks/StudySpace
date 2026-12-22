<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Course;
use App\Services\UserService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register', [
            'courses' => Course::active()->orderBy('name')->get(),
        ]);
    }

    public function store(RegisterRequest $request, UserService $users): RedirectResponse
    {
        $user = $users->registerStudent($request->validated());

        // Envia o link de confirmação. Se o envio falhar, o erro é registrado e o
        // cadastro continua: a pessoa pede outro link em Compartilhados.
        rescue(fn () => event(new Registered($user)));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('status', 'Conta criada. Boas-vindas ao StudySpace.');
    }
}
