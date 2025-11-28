<?php
    session_start();
    require_once 'connect.php';

    $login = $_POST['login'];
    $password = $_POST['pass'];

    // Проверка на пользователя
    $check_user = mysqli_query($connect, "SELECT * FROM client WHERE login='$login' AND password='$password'");
    if(mysqli_num_rows($check_user) > 0) {
        $user = mysqli_fetch_assoc($check_user);
        $_SESSION['user_fio'] = $user['fio'];
        $_SESSION['user_login'] = $login;
        header('Location: ../index.php');
        exit(); 
    }

    // Проверка на администратора
    $check_admin = mysqli_query($connect, "SELECT * FROM manager WHERE login='$login' AND password='$password'");
    if(mysqli_num_rows($check_admin) > 0) {
        $admin = mysqli_fetch_assoc($check_admin);
        $_SESSION['admin_login'] = $login;
        header('Location: ../pages/admin-panel.php');
        exit();     
    }
    else 
    {
        $_SESSION['message-error'] = 'Не верный логин или пароль';
        header('Location: ../pages/sign-in.php');
        exit();
    }
?>