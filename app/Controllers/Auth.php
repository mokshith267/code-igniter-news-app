<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    protected $helpers = ['form', 'url'];

    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login(): string|RedirectResponse
    {
        if (session()->get('user')) {
            return redirect()->to(site_url('/'));
        }

        return view('templates/header', ['title' => 'Login'])
            . view('auth/login')
            . view('templates/footer');
    }

    public function attemptLogin(): RedirectResponse
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if ($username === '' || $password === '') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Username and password are required.');
        }

        $user = $this->userModel->findByUsername($username);
        if ($user === null || ! password_verify($password, (string) $user['password_hash'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Invalid username or password.');
        }

        session()->set('user', $user['username']);

        return redirect()->to(site_url('/'))
            ->with('message', 'Logged in as ' . $user['username'] . '.');
    }

    public function register(): string|RedirectResponse
    {
        if (session()->get('user')) {
            return redirect()->to(site_url('/'));
        }

        return view('templates/header', ['title' => 'Create Account'])
            . view('auth/register')
            . view('templates/footer');
    }

    public function attemptRegister(): RedirectResponse
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');
        $confirm  = (string) $this->request->getPost('password_confirm');

        $errors = [];
        if (mb_strlen($username) < 3 || mb_strlen($username) > 50) {
            $errors[] = 'Username must be between 3 and 50 characters.';
        }
        if (mb_strlen($password) < 4) {
            $errors[] = 'Password must be at least 4 characters.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }
        if ($username !== '' && $this->userModel->findByUsername($username) !== null) {
            $errors[] = 'That username is already taken.';
        }

        if ($errors !== []) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $errors);
        }

        $this->userModel->insert([
            'username'      => $username,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        session()->set('user', $username);

        return redirect()->to(site_url('/'))
            ->with('message', 'Account created. Logged in as ' . $username . '.');
    }

    public function logout(): RedirectResponse
    {
        session()->remove('user');

        return redirect()->to(site_url('/'))
            ->with('message', 'You have been logged out.');
    }
}
