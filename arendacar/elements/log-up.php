<?php
    session_start();
    require_once 'connect.php';

        if (isset($_POST['sub'])) {
            // Получаем данные из формы
            $fio = $_POST['name'];
            $passport = $_POST['passport'];
            $tel = $_POST['tel'];
            $email = $_POST['email'];
            $login = $_POST['login'];
            $password = $_POST['pass1'];
            $password_confirm = $_POST['pass2'];
        
            // Проверяем, все ли поля заполнены
            if (empty($fio) || empty($passport) || empty($tel) || empty($email) || empty($login) || empty($password) || empty($password_confirm)) {
                $_SESSION['message-error'] = 'Пожалуйста, заполните все поля формы';
                header('Location: ../pages/sign-up.php');
                exit(); // Прекращаем выполнение скрипта, чтобы избежать выполнения дальнейших действий
            }
        
            // Проверяем длину пароля
            if (strlen($password) < 6) {
                $_SESSION['message-error'] = 'Пароль должен содержать не менее 6 символов';
                header('Location: ../pages/sign-up.php');
                exit();
            }

            // Проверяем, совпадают ли пароли
            if ($password !== $password_confirm) {
                $_SESSION['message-error'] = 'Пароли не совпадают';
                header('Location: ../pages/sign-up.php');
                exit();
            }

            // Проверка номера телефона в формате +7(XXX)-XXX-XX-XX
            $phone_pattern = "/^\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}$/";

            // Проверяем, соответствует ли введенный номер шаблону
            if (!preg_match($phone_pattern, $tel)) {
                $_SESSION['message-error'] = 'Пожалуйста, введите номер телефона в формате +7(XXX)-XXX-XX-XX';
                header('Location: ../pages/sign-up.php');
                exit();
            }

            /* !preg_match - проверяет, соответствует ли строка шаблону регулярного выражения. */

            /*
            ^      : Символ начала строки. Это указывает, что регулярное выражение должно начинаться с начала строки.
            \+     : Символ «+». Обратная косая черта \ используется для экранирования специальных символов, поэтому + становится литералом.
            7      : Цифра «7». Просто указывает на цифру 7.
            \(     : Открывающая скобка. Так как скобки имеют специальное значение в регулярных выражениях, они также должны быть экранированы.
            \d     : Любая цифра. Это сокращение обозначает любую цифру от 0 до 9.
            {3}    : Квантификатор. Указывает, что предшествующий элемент должен повторяться точно 3 раза. Таким образом, \d{3} означает три подряд идущие цифры.
            \)-    : Закрывающая скобка и тире. Просто символы, которые должны точно соответствовать.
            \d{3}  : Три подряд идущие цифры.
            -      : Тире.
            \d{2}  : Две подряд идущие цифры.
            -      : Тире.
            \d{2}  : Две подряд идущие цифры.
            $      : Символ конца строки. Это указывает, что регулярное выражение должно заканчиваться в конце строки.
            */

        
            // Проверяем занятость логина
            $query = "SELECT * FROM client WHERE login = '$login'";
            $result = mysqli_query($connect, $query);
            if (mysqli_num_rows($result) > 0) {
                $_SESSION['message-error'] = 'Этот логин уже занят';
                header('Location: ../pages/sign-up.php');
                exit();
            }

            else {
                $query = "INSERT INTO client (fio, passport, phone, email, login, password) VALUES ('$fio', '$passport', '$tel', '$email', '$login', '$password')";
                if (mysqli_query($connect, $query)) {
                    $_SESSION['message-sucs'] = 'Регистрация прошла успешно';
                    header('Location: ../pages/sign-in.php');
                    exit();
                } else {
                    $_SESSION['message-error'] = 'Ошибка при регистрации пользователя';
                    header('Location: ../pages/sign-up.php');
                    exit();
                }
            }
        }
    ?> 
