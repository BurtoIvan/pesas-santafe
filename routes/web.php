<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

Route::get('/login', function () {
    return view('login');
});

Route::post('/login', function () {
    $email = request('email');
    $pass  = request('password');

    $user = DB::table('users')->where('email', $email)->first();

    if ($user && $pass === '1234') {     // <--- CLAVE FIJA 1234
        Session::put('user_id', $user->id);
        Session::put('user_name', $user->name);
        Session::put('user_role', $user->role);
        return redirect('/dashboard');
    }

    return redirect('/login')->with('error', 'Datos incorrectos');
});

Route::get('/dashboard', function () {
    if (!Session::has('user_id')) {
        return redirect('/login');
    }
    return view('dashboard');
});

Route::get('/', function () {
    return redirect('/login');
});