<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Регистрация</title>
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
                        echo '<a href="admin-panel.php" class="user-login">';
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
            <main class="main__sign-up">
                <div class="reg__form">
                    <h2 class="reg__title">Регистрация</h2>
                    <form action="../elements/log-up.php" method="POST">
                        <p class="reg__label" for="fio">Ваше ФИО:</p>
                        <input type="text" placeholder="Фамилия Имя Отчество" name="name" class="input">
                        <p class="reg__label" for="passport">Ваш паспорт:</p>
                        <input type="text" placeholder="Номер серия паспорта" name="passport" class="input">
                        <p class="reg__label" for="phone">Номер телефона:</pp>
                        <input type="tel" placeholder="Мобильный телефон" name="tel" class="input">
                        <p class="reg__label" for="email">Электронная почта:</p>
                        <input type="email" placeholder="Email" name="email" class="input">
                        <p class="reg__label" for="login">Придумайте логин:</p>
                        <input type="text" placeholder="Логин" name="login" class="input">
                        <p class="reg__label" for="password">Придумайте пароль</p>
                        <input type="password" placeholder="Пароль" name="pass1" class="input">
                        <p class="reg__label" for="#confpassword">Повторите пароль</p>
                        <input type="password" placeholder="Подтвердите пароль" name="pass2" class="input">
                        <button type="submit" name="sub" class="inputbtn">Зарегистрироваться</button>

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