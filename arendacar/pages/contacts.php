<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>О компании</title>
</head>
<body> 
    <div class="third__floor">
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
                        echo '<a href="admin-panel.php" class="admin-login">';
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
            <main class="main__contacts">
                <div class="contacts__before">
                    <h1>Контакты</h1>
                </div>
                <div class="contacts">
                    <div class="contacts__left">
                        <h1><strong>+7 (800) 555-80-33</strong></h1>
                        <hr>
                        <div class="mode">
                            <h2>Режим работы</h1>
                            <p>Прием заявок: 09:00 - 19:00 (без выходных). Круглосуточная доставка автомобилей при предварительном бронировании до 19:00.</p>
                        </div>
                        <hr>
                        <div class="office">
                            <h2>Где нас найти</h2>
                            <p>Екатеринбург, ул.Энгельса д.36 ДД Филитц, офис 414/3</p>
                        </div>
                        <hr>
                        <div class="email">
                            <h2>Свяжитесь с нами</h2>
                            <p>e-k2@bk.ru</p>
                        </div>
                    </div>
                    <div class="contacts__right">
                        <div class="map" style="position:relative;overflow:hidden;"><a href="https://yandex.ru/maps/org/filitts/1033121886/?utm_medium=mapframe&utm_source=maps" style="color:#eee;font-size:12px;position:absolute;top:0px;">Филитцъ</a><a href="https://yandex.ru/maps/54/yekaterinburg/category/business_center/184107509/?utm_medium=mapframe&utm_source=maps" style="color:#eee;font-size:12px;position:absolute;top:14px;">Бизнес-центр в Екатеринбурге</a><iframe src="https://yandex.ru/map-widget/v1/?ll=60.621386%2C56.834031&mode=search&oid=1033121886&ol=biz&sll=60.621386%2C56.830490&source=serp_navig&text=%D0%95%D0%BA%D0%B0%D1%82%D0%B5%D1%80%D0%B8%D0%BD%D0%B1%D1%83%D1%80%D0%B3%2C%20%D1%83%D0%BB.%D0%AD%D0%BD%D0%B3%D0%B5%D0%BB%D1%8C%D1%81%D0%B0%20%D0%B4.36%20%D0%94%D0%94%20%D0%A4%D0%B8%D0%BB%D0%B8%D1%82%D1%86%2C%20%D0%BE%D1%84%D0%B8%D1%81%20414%2F3&z=8" width="560" height="400" frameborder="1" allowfullscreen="true" style="position:relative;"></iframe></div>
                    </div>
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