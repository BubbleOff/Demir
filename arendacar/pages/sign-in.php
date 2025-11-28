<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Авторизация</title>
</head>
<body>
    <div class="first__floor">
        <div class="second__floor">
            <!-- HEADER -->
            <header>
                <div class="logo__header">
                    <a href="../index.php"><img src="../img/logo.png" alt=""></a>
                </div>
                <div class="inner__header">   
                    <div class="menu__header">
                        <nav class="menu">
                            <ul class="menu__inner">
                                <li class="menu__li"><a class="menu__item" href="../index.php">Каталог</a></li>
                                <li class="menu__li"><a class="menu__item" href="about-company.php">О компании</a></li>
                                <li class="menu__li"><a class="menu__item" href="contacts.php">Контакты</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="auto__header">
                <?php
                    if(isset($_SESSION['user_login'])) {
                        // Если пользователь авторизован, отображаем его логин
                        echo '<a href="personal-office.php" class="user-login">';
                        echo '<img src="../img/personal.png" alt="Иконка пользователя" class="user-icon">';
                        echo $_SESSION['user_login'];
                        echo '</a>';
                    } elseif (isset($_SESSION['admin_login'])) {
                        // Если пользователь авторизован, отображаем его логин
                        echo '<a href="personal-admin.php" class="user-login">';
                        echo '<img src="../img/personal.png" alt="Иконка пользователя" class="user-icon">';
                        echo $_SESSION['admin_login'];
                        echo '</a>';
                    } else {
                        // Если пользователь не авторизован, отображаем ссылку для входа в кабинет
                        echo '<a class="autoButton" href="sign-in.php">Войти в кабинет</a>';
                    }
                    ?>
                </div>
            </header>
            <!-- MAIN -->
            <main class="main__sign-in">
                <div class="log__form">
                    <h2 class="log__title">Авторизация</h2>
                    <form action="../elements/log-in.php" method="POST">
                        <p class="log__label">Ваш логин:</p>
                        <input type="text" placeholder="Логин" name="login" class="input">
                        <p class="log__label">Ваш пароль:</p>
                        <input type="password" placeholder="Пароль" name="pass" class="input">
                        <button type="submit" name="sub" class="inputbtn">Авторизироваться</button>
                        <p>Нет аккаунта?</p><a href="sign-up.php">Зарегистрироваться</a>

                        <p class="message-yes">
                            <?php
                                echo $_SESSION['message-sucs'] ?? ''; // Если существует, выводим значение, иначе пустую строку
                                unset($_SESSION['message-sucs']); // Удаляем значение из сессии
                            ?>
                        </p>
                        <p class="message-no">
                            <?php
                                echo $_SESSION['message-error'] ?? '';
                                unset($_SESSION['message-error']);
                            ?>
                        </p>
                    </form>
                </div>
            </main>
            <!-- FOOTER -->
            <footer>
                <div class="footer__inner">
                    <div class="footer__left">
                        <p>2024 © Прокат автомобилей в Екатеринбурге</p>
                        <p class="footer__left-in">+7 (800) 555-80-33</p>
                    </div>
                    <div class="footer__right">
                        <p>e-k2@bk.ru</p>
                        <p class="footer__right-in">Екатеринбург, ул.Энгельса д.36 ДД Филитц, офис 414/3</p>
                    </div>
                </div>
            </footer>
        </div>
    </div>
</body>
</html>