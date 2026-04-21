<?php
namespace app\controller;

use support\Request;
use support\Response;
use app\model\User;

class AuthController
{
    public function register(Request $request): Response
    {
        if ($request->method() === 'GET') {
            return view('auth/register');
        }

        $email = $request->post('email');
        $password = $request->post('password');
        $name = $request->post('name');

        if (User::findByEmail($email)) {
            return json(['error' => 'Email sudah terdaftar'], 422);
        }

        $user = new User;
        $user->name = $name;
        $user->email = $email;
        $user->password = password_hash($password, PASSWORD_DEFAULT);
        $user->save();

        $request->session()->set('user_id', $user->id);
        return redirect('/dashboard');
    }

    public function login(Request $request): Response
    {
        if ($request->method() === 'GET') {
            return view('auth/login');
        }

        $email = $request->post('email');
        $password = $request->post('password');

        $user = User::findByEmail($email);
        if (!$user || !$user->verifyPassword($password)) {
            return json(['error' => 'Email atau password salah'], 401);
        }

        $request->session()->set('user_id', $user->id);
        return redirect('/dashboard');
    }

    public function logout(Request $request): Response
    {
        $request->session()->forget('user_id');
        return redirect('/login');
    }

    public function dashboard(Request $request): Response
    {
        $user = User::find($request->session()->get('user_id'));
        return view('auth/dashboard', ['user' => $user]);
    }
}
