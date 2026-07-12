<?php

namespace Controllers;

use Auth;
use Models\User;

class AuthController
{
    public function home(): void
    {
        if (Auth::check()) {
            $role = Auth::user()['role'];
            redirect($role === 'admin' ? '/admin/dashboard' : '/user/dashboard');
        }
        layout('public', 'home', ['title' => 'Kourawel Exchanger']);
    }

    public function about(): void
    {
        layout('public', 'about', ['title' => 'À propos']);
    }

    public function terms(): void
    {
        layout('public', 'terms', ['title' => 'Conditions générales']);
    }

    public function loginForm(): void
    {
        if (Auth::check()) redirect('/');
        layout('public', 'auth.login', ['title' => 'Connexion']);
    }

    public function login(): void
    {
        $email    = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $errors   = validate($_POST, ['email' => 'required|email', 'password' => 'required']);

        if (!empty($errors)) {
            storeOldInput($_POST);
            $_SESSION['errors'] = $errors;
            redirect('/auth/login');
        }

        $user = User::findByEmail($email);
        if (!$user || !Auth::verifyPassword($password, $user['password_hash'])) {
            $_SESSION['errors'] = ['email' => ['Email ou mot de passe incorrect.']];
            storeOldInput($_POST);
            redirect('/auth/login');
        }

        if (!$user['is_active']) {
            $_SESSION['errors'] = ['email' => ['Ce compte est désactivé.']];
            redirect('/auth/login');
        }

        unset($user['password_hash'], $user['remember_token'], $user['reset_token'], $user['reset_token_expires']);
        Auth::login($user);

        $role = $user['role'];
        redirect($role === 'admin' ? '/admin/dashboard' : '/user/dashboard');
    }

    public function registerForm(): void
    {
        if (Auth::check()) redirect('/');
        layout('public', 'auth.register', ['title' => 'Inscription']);
    }

    public function register(): void
    {
        $errors = validate($_POST, [
            'name'     => 'required',
            'surname'  => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (!empty($errors)) {
            storeOldInput($_POST);
            $_SESSION['errors'] = $errors;
            redirect('/auth/register');
        }

        if (User::findByEmail($_POST['email'])) {
            $_SESSION['errors'] = ['email' => ['Cet email est déjà utilisé.']];
            storeOldInput($_POST);
            redirect('/auth/register');
        }

        $userId = User::create([
            'name'          => $_POST['name'],
            'surname'       => $_POST['surname'],
            'email'         => $_POST['email'],
            'phone_number'  => $_POST['phone_number'] ?? null,
            'country'       => $_POST['country'] ?? null,
            'country_code'  => $_POST['country_code'] ?? null,
            'password_hash' => Auth::hashPassword($_POST['password']),
            'role'          => 'user',
        ]);

        $user = User::findById($userId);
        unset($user['password_hash'], $user['remember_token'], $user['reset_token'], $user['reset_token_expires']);
        Auth::login($user);

        $_SESSION['success'] = 'Inscription réussie !';
        redirect('/user/dashboard');
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('/');
    }

    public function forgotPasswordForm(): void
    {
        layout('public', 'auth.forgot-password', ['title' => 'Mot de passe oublié']);
    }

    public function forgotPassword(): void
    {
        $email = $_POST['email'] ?? '';
        $user  = User::findByEmail($email);

        if ($user) {
            $token = bin2hex(random_bytes(32));
            User::update($user['id'], [
                'reset_token'         => $token,
                'reset_token_expires' => date('Y-m-d H:i:s', strtotime('+1 hour')),
            ]);

            $resetLink = "http://{$_SERVER['HTTP_HOST']}/auth/reset-password?token=$token&email=" . urlencode($email);
            // In production, send email here
            $_SESSION['success'] = "Lien de réinitialisation envoyé (simulé) : $resetLink";
        } else {
            $_SESSION['success'] = 'Si cet email existe, un lien de réinitialisation a été envoyé.';
        }
        redirect('/auth/login');
    }

    public function resetPasswordForm(): void
    {
        $token = $_GET['token'] ?? '';
        $email = $_GET['email'] ?? '';
        if (empty($token) || empty($email)) {
            redirect('/auth/login');
        }
        layout('public', 'auth.reset-password', [
            'title' => 'Réinitialiser le mot de passe',
            'token' => $token,
            'email' => $email,
        ]);
    }

    public function resetPassword(): void
    {
        $token    = $_POST['token'] ?? '';
        $email    = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = User::findByEmail($email);
        if (!$user || $user['reset_token'] !== $token || strtotime($user['reset_token_expires']) < time()) {
            $_SESSION['errors'] = ['token' => ['Lien invalide ou expiré.']];
            redirect('/auth/login');
        }

        User::update($user['id'], [
            'password_hash'      => Auth::hashPassword($password),
            'reset_token'        => null,
            'reset_token_expires'=> null,
        ]);

        $_SESSION['success'] = 'Mot de passe réinitialisé avec succès.';
        redirect('/auth/login');
    }

    public function verifyOtpForm(): void
    {
        Auth::requireAuth();
        layout('user', 'verify-otp', ['title' => 'Vérification OTP']);
    }

    public function verifyOtp(): void
    {
        Auth::requireAuth();
        $otp  = $_POST['otp'] ?? '';
        $user = Auth::user();

        // In production, verify with Twilio
        User::update($user['id'], ['phone_verified' => 1]);
        $_SESSION['success'] = 'Téléphone vérifié avec succès.';
        redirect('/user/dashboard');
    }

    public function resendOtp(): void
    {
        Auth::requireAuth();
        // In production, send OTP via Twilio
        $_SESSION['success'] = 'Un nouveau code OTP a été envoyé.';
        redirect('/verify');
    }
}
