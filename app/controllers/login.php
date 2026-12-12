<?php

declare(strict_types=1);

require_guest();

$errors = [];
$login_data = [];

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $login_data = $_POST;

    $email = trim((string)($login_data["email"] ?? ""));
    $user = false;

    if ($email === "" || mb_strlen($email) > 128 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors["email"] = "Введите корректный e-mail";
    } else {
        $user = get_user_by_email($email);
        if (empty($user)) {
            $errors["email"] = "Пользователя с таким e-mail не существует";
        }
    }

    $password = trim((string)($login_data["password"] ?? ""));
    if ($password === "" || mb_strlen($password) > 255) {
        $errors["password"] = "Введите пароль";
    } elseif (!empty($user) && !password_verify($password, (string)($user["password_hash"] ?? ""))) {
        $errors["password"] = "Вы ввели неверный пароль";
    }

    if (empty($errors) && !empty($user)) {
        unset($user["password_hash"]);

        $_SESSION["user"] = $user;
        header("Location: /");
        exit();
    }
}

$categories = get_categories();

$nav_list = include_template("templates/nav_list.php", compact("categories"));
$title = "Вход";

$content = include_template("pages/login.php", compact("nav_list", "login_data", "errors"));

render_page($content, $title, compact("nav_list"));
