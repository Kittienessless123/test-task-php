<?php

namespace Server\App\Http\Controller;

use Server\App\Core\Http\Request;
use Server\App\Core\Http\Response;
use Server\App\Core\Exceptions\HttpException;
use Server\App\Repositories\UserRepository;

class AuthController
{
    private UserRepository $userRepository;

    public function __construct()
    {
        $this->userRepository = new UserRepository();
    }

    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['user']) && !empty($_SESSION['user']);
    }

    public function showLoginForm(): void
    {
        if (self::isLoggedIn()) {
            header('Location: /?action=list');
            exit;
        }

        $error = $_SESSION['auth_error'] ?? null;
        unset($_SESSION['auth_error']);

        require_once __DIR__ . '/../../../resources/templates/login.php';
    }

    public function login(Request $request): void
    {
        if ($request->method() !== 'POST') {
            header('Location: /?action=login');
            exit;
        }

        $login = $request->post('login', '');
        $password = $request->post('password', '');

        if (empty($login) || empty($password)) {
            $_SESSION['auth_error'] = 'All fields are required';
            header('Location: /?action=login');
            exit;
        }

        $user = $this->userRepository->findByLogin($login);

        if (!$user) {
            $_SESSION['auth_error'] = 'Incorrect login or password';
            header('Location: /?action=login');
            exit;
        }

        if (!$user->verifyPassword($password)) {
            $_SESSION['auth_error'] = 'Incorrect login or password';
            header('Location: /?action=login');
            exit;
        }

        $_SESSION['user'] = $user->getLogin();
        $_SESSION['user_id'] = $user->getId();
        $_SESSION['user_login'] = $user->getLogin();

        if ($request->post('remember')) {
            setcookie('remember_me', $user->getLogin(), time() + 86400 * 30, '/');
        }

        header('Location: /?action=list');
        exit;
    }

    public function logout(): void
    {
        session_destroy();

        if (isset($_COOKIE['remember_me'])) {
            setcookie('remember_me', '', time() - 3600, '/');
        }

        header('Location: /?action=login');
        exit;
    }

    public function checkRememberMe(): void
    {
        if (!self::isLoggedIn() && isset($_COOKIE['remember_me'])) {
            $login = $_COOKIE['remember_me'];

            $user = $this->userRepository->findByLogin($login);
            if ($user) {
                $_SESSION['user'] = $user->getLogin();
                $_SESSION['user_id'] = $user->getId();
                $_SESSION['user_login'] = $user->getLogin();
                header('Location: /?action=list');
                exit;
            }
        }
    }

    public static function getCurrentUser(): ?string
    {
        return $_SESSION['user_login'] ?? null;
    }
}