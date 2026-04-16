<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Fortify::loginView(function () {
            return view('auth.login');
        });

        Fortify::registerView(function () {
            return view('auth.register');
        });

        Fortify::authenticateUsing(function ($request) {

            if (\Illuminate\Support\Facades\Auth::attempt([
                'email' => $request->email,
                'password' => $request->password
            ])) {

                return \Illuminate\Support\Facades\Auth::user();
            }

            return null;
        });

        Fortify::redirects([
            'login' => '/articles/create',
            'register' => '/articles/create',
        ]);
    }
}