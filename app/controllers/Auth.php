<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class Auth extends Controller
{
    public function login()
    {
        if (!empty($_SESSION['authenticated'])) {
            redirect('/products');
            return;
        }
        $this->call->view('auth/login', ['error' => $_SESSION['login_error'] ?? null]);
        unset($_SESSION['login_error']);
    }

    public function authenticate()
    {
        $username = trim((string) $this->request->post('username'));
        $password = (string) $this->request->post('password');
        $validUser = getenv('ADMIN_USER') ?: 'admin';
        $validPassword = getenv('ADMIN_PASSWORD') ?: 'admin123';

        if (hash_equals($validUser, $username) && hash_equals($validPassword, $password)) {
            session_regenerate_id(true);
            $_SESSION['authenticated'] = true;
            $_SESSION['username'] = $username;
            redirect('/products');
            return;
        }

        $_SESSION['login_error'] = 'Invalid username or password.';
        redirect('/login');
    }

    public function logout()
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        redirect('/login');
    }
}
