<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Requests\RegisterUserRequest;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View { return view('auth.register'); }
    public function store(RegisterUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = User::create([...$validated, 'password' => Hash::make($validated['password']), 'role' => 'buyer']);
        event(new Registered($user));
        Auth::login($user);
        return redirect()->route('dashboard');
    }
}
