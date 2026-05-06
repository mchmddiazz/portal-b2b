<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/loginLuxuryChocolate', function () {
    return view('loginLuxuryChocolate');
})->name('loginLuxuryChocolate');

Route::get('/loginGlobalCoffee', function () {
    return view('loginGlobalCoffee');
})->name('loginGlobalCoffee');

Route::post('/loginGlobalCoffee', function (Request $request) {
    $credentials = $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ]);

    $user = DB::table('user')
        ->where('username', $credentials['username'])
        ->first();

    if ($user && md5($credentials['password']) === $user->password) {
        session([
            'authenticated' => true,
            'login_type' => 'globalCoffee',
            'username' => $user->username,
            // 'active_user' => $user->name,
        ]);

        return redirect()->route('globalCoffee');
    }

    return back()->withErrors(['login' => 'Invalid username or password.'])->withInput();
    // return response()->json(['username' => $credentials['username'], 'password' => md5($credentials['password'])]);
})->name('check_login_globalCoffee');

Route::post('/loginLuxuryChocolate', function (Request $request) {
    $credentials = $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ]);

    $user = DB::table('user')
        ->where('username', $credentials['username'])
        ->first();

    if ($user && md5($credentials['password']) === $user->password) {
        session([
            'authenticated' => true,
            'login_type' => 'luxuryChocolate',
            // 'active_user' => $user->name,
        ]);

        return redirect()->route('luxuryChocolate');
    }

    return back()->withErrors(['login' => 'Invalid username or password.'])->withInput();
})->name('check_login_luxuryChocolate');

Route::get('/luxuryChocolate', function () {
    if (!session('authenticated')) {
        return redirect()->route('loginLuxuryChocolate')->with('status', 'Please log in first.');
    }

    if (session('login_type') !== 'luxuryChocolate') {
        abort(403);
    }

    return view('luxuryChocolate');
})->name('luxuryChocolate');

Route::get('/globalCoffee', function () {
    if (!session('authenticated')) {
        return redirect()->route('loginGlobalCoffee')->with('status', 'Please log in first.');
    }

    if (session('login_type') !== 'globalCoffee') {
        abort(403);
    }

    return view('globalCoffee');
})->name('globalCoffee');

Route::get('/logout', function () {
    session()->invalidate();
    session()->regenerateToken();

    return redirect('/');
})->name('logout');