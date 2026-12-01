<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class AuthMiddleware
{
    public function handle($next)
    {
        if (empty($_SESSION['authenticated'])) {
            if (!headers_sent()) {
                header('Location: ' . site_url('/login'), true, 302);
            }
            return;
        }

        return $next();
    }
}
