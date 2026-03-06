<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect('/');
            return;
        }
        $this->view('login', ['title' => 'Login']);
    }

    public function login(): void
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (Auth::attempt($email, $password)) {
            $this->redirect('/index.php');
            return;
        }

        $this->view('login', ['title' => 'Login', 'error' => 'Invalid credentials']);
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('/login.php');
    }
}
