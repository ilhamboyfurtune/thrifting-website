<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'username' => 'required|alpha_num|min:3|max:50|unique:users,username',
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:users,email',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
            'password' => ['required', 'confirmed', Password::defaults()],
            'terms' => 'accepted',
        ]);
        unset($data['terms']);
        $data['password'] = Hash::make($data['password']);

        $user = new User;
        $user->forceFill($data)->save();

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
