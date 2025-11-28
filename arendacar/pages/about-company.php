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
                <main class="main__about-company">
                    <h1>О компании</h1>
                    <div class="company__block-first">
                        <div class="company__img-first">
                        <img src="../img/about-company1.jpg" alt="#"> 
                        </div>
                        <div class="company__text-first">
                            <p class="company__text-content1"><strong>Добро пожаловать в Demir –</strong> вашего надежного партнера в мире автомобильных аренд. Наша компания специализируется на предоставлении широкого спектра услуг по аренде автомобилей, обеспечивая комфорт и уверенность нашим клиентам в каждом их путешествии.</p>
                            <hr>
                            <p class="company__text-content2"><strong>Мы стремимся быть более чем просто арендным агентством.</strong> Demir создана для того, чтобы сделать ваше путешествие незабываемым и беззаботным. Независимо от того, куда вас занесет дорога, мы гарантируем, что вы получите автомобиль высочайшего качества, соответствующий вашим потребностям.</p>
                        </div>
                    </div>
                <div class="company__block-fortext">
                    <div class="company__block-second">
                        <div class="company__text-second">
                            <p class="company__text-content3"><strong>Demir была основана с ясным видением –</strong> предоставить клиентам безопасные, надежные и доступные автомобили для аренды по всему миру. Мы стремимся обеспечить наших клиентов транспортными средствами высочайшего качества, независимо от их потребностей и бюджета.</p>
                            <hr>
                            <p class="company__text-content4"><strong>Что делает нас особенными?</strong> Наша команда состоит из опытных профессионалов, которые делят общую страсть к обслуживанию клиентов и обеспечению безупречного опыта аренды. Мы стремимся к постоянному совершенствованию наших услуг, чтобы удовлетворить самые высокие стандарты наших клиентов.</p>
                        </div>
                        <div class="company__img-second">
                            <img src="../img/about-company2.jpg" alt="#">
                        </div>
                    </div>
                    <p>Наше преимущество заключается не только в качестве автомобилей, но и в том, что мы предлагаем индивидуальные решения для каждого клиента. Мы готовы выслушать ваши требования и предложить наилучший вариант, который соответствует вашему бюджету и ожиданиям.</p>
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