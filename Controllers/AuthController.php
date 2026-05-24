<?php
namespace Controllers;

use Models\User;

require_once __DIR__ . "/ControllerBase.php";

class AuthController extends ControllerBase {

    public function Login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $login = trim($_POST['login'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = User::FindByLogin($login);

            if ($user && password_verify($password, $user->GetPassword())) {
                $_SESSION['user_id'] = $user->GetId();
                $_SESSION['user_login'] = $user->GetLogin();
                $_SESSION['user_name'] = $user->GetFullName();
                header("Location: http://localhost/Kursach/products");
                exit();
            } else {
                $error = "Неверный логин или пароль!";
            }
        }

        $this->View("Auth/Login", ['error' => $error ?? null], "Вход в систему");
    }

    public function Logout() {
        session_destroy();
        header("Location: /?route=login");
        exit();
    }
}