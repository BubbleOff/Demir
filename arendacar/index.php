<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <div class="first__floor">
        <div class="second__floor">
            <!-- HEADER -->
            <header>
                <div class="logo__header">
                    <a href="index.php"><img src="img/logo.png" alt=""></a>
                </div>
                <div class="inner__header">   
                    <div class="menu__header">
                        <nav class="menu">
                            <ul class="menu__inner">
                                <li class="menu__li"><a class="menu__item" href="index.php">Каталог</a></li>
                                <li class="menu__li"><a class="menu__item" href="pages/about-company.php">О компании</a></li>
                                <li class="menu__li"><a class="menu__item" href="pages/contacts.php">Контакты</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="auto__header">
                    <?php
                    if(isset($_SESSION['user_login'])) {
                        // Если пользователь авторизован, отображаем его логин
                        echo '<a href="pages/personal-office.php" class="user-login">';
                        echo '<img src="img/personal.png" alt="Иконка пользователя" class="user-icon">';
                        echo $_SESSION['user_login'];
                        echo '</a>';
                    } elseif(isset($_SESSION['admin_login'])) {
                        // Если администратор авторизован, отображаем его логин
                        echo '<a href="pages/admin-panel.php" class="admin-login">';
                        echo '<img src="img/personal.png" alt="Иконка пользователя" class="user-icon">';
                        echo $_SESSION['admin_login'];
                        echo '</a>';
                    } else {
                        // Если пользователь не авторизован, отображаем ссылку для входа в кабинет
                        echo '<a class="autoButton" href="pages/sign-in.php">Войти в кабинет</a>';
                    }
                    
/*                     if(isset($_SESSION['admin_login'])) {
                        // Если пользователь авторизован, отображаем его логин
                        echo '<a href="pages/personal-office.php" class="user-login">';
                        echo '<img src="img/personal.png" alt="Иконка пользователя" class="user-icon">';
                        echo $_SESSION['admin_login'];
                        echo '</a>';
                    } else {
                        // Если пользователь не авторизован, отображаем ссылку для входа в кабинет
                        echo '<a class="autoButton" href="pages/sign-in.php">Войти в кабинет</a>';
                    } */
                    ?>
                </div>
            </header>
            <!-- MAIN -->
            <main class="main__index">
                <h1>Каталог</h1>
                <div class="row__one">
                    <div class="card">
                        <div class="card__inner">
                            <div class="card__img">
                                <a href="pages/about-camry.php"><img src="img/camry.jpg" alt=""></a>
                            </div>
                            <h3 class="card__name">Toyota Camry</h3>
                            <div class="details">
                                <div>Год выпуска <strong>2021</strong></div>
                                <div>КПП <strong>А</strong></div>
                                <div>Мест <strong>5</strong></div>
                            </div>
                            <hr>
                            <div class="card__price">
                                <div>
                                    <p class="card__text">1 сутки</p>
                                    <p class="card__text">от <strong>3 200 ₽</strong></p>
                                    <button onclick="redirectToPage1()" class="card__details-btn" href="pages/about-camry.php">ПОДРОБНЕЕ</button>
                                </div>
                                <div>
                                    <p class="card__text">3 суток</p>
                                    <p class="card__text">от <strong>18 000 ₽</strong></p>
                                    <button onclick="redirectToPage1()" class="card__book-btn" href="#">ЗАБРОНИРОВАТЬ</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card__inner">
                            <div class="card__img">
                                <a href="pages/about-solaris.php"><img src="img/hyundai-solaris.jpg" alt=""></a>
                            </div>
                            <h3 class="card__name">Hyundai Solaris</h3>
                            <div class="details">
                                <div>Год выпуска <strong>2021</strong></div>
                                <div>КПП <strong>М</strong></div>
                                <div>Мест <strong>5</strong></div>
                            </div>
                            <hr>
                            <div class="card__price">
                                <div>
                                    <p class="card__text">1 сутки</p>
                                    <p class="card__text">от <strong>2 600 ₽</strong></p>
                                    <button onclick="redirectToPage2()" class="card__details-btn" href="#">ПОДРОБНЕЕ</button>
                                </div>
                                <div>
                                    <p class="card__text">3 суток</p>
                                    <p class="card__text">от <strong>14 000 ₽</strong></p>
                                    <button onclick="redirectToPage2()" class="card__book-btn" href="#">ЗАБРОНИРОВАТЬ</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card__inner">
                            <div class="card__img">
                                <a href="pages/about-rio.php"><img src="img/kia-rio.jpg" alt=""></a>
                            </div>
                            <h3 class="card__name">Kia Rio</h3>
                            <div class="details">
                                <div>Год выпуска <strong>2021</strong></div>
                                <div>КПП <strong>А</strong></div>
                                <div>Мест <strong>5</strong></div>
                            </div>
                            <hr>
                            <div class="card__price">
                                <div>
                                    <p>1 сутки</p>
                                    <p>от <strong>2 500 ₽</strong></p>
                                    <button onclick="redirectToPage3()" class="card__details-btn" href="#">ПОДРОБНЕЕ</button>
                                </div>
                                <div>
                                    <p class="card__text">3 суток</p>
                                    <p class="card__text">от <strong>18 000 ₽</strong></p>
                                    <button onclick="redirectToPage3()" class="card__book-btn" href="#">ЗАБРОНИРОВАТЬ</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row__two">
                    <div class="card">
                        <div class="card__inner">
                            <div class="card__img">
                                <a href="pages/about-octavia.php"><img src="img/skoda-octavia.jpg" alt=""></a>
                            </div>
                            <h3 class="card__name">Skoda Octavia</h3>
                            <div class="details">
                                <div>Год выпуска <strong>2019</strong></div>
                                <div>КПП <strong>А</strong></div>
                                <div>Мест <strong>5</strong></div>
                            </div>
                            <hr>
                            <div class="card__price">
                                <div>
                                    <p class="card__text">1 сутки</p>
                                    <p class="card__text">от <strong>2 000 ₽</strong></p>
                                    <button onclick="redirectToPage4()" class="card__details-btn" href="#">ПОДРОБНЕЕ</button>
                                </div>
                                <div>
                                    <p class="card__text">3 суток</p>
                                    <p class="card__text">от <strong>16 000 ₽</strong></p>
                                    <button onclick="redirectToPage4()" class="card__book-btn" href="#">ЗАБРОНИРОВАТЬ</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card__inner">
                            <div class="card__img">
                                <a href="pages/about-rapid.php"><img src="img/skoda-rapid.jpg" alt=""></a>
                            </div>
                            <h3 class="card__name">Skoda Rapid</h3>
                            <div class="details">
                                <div>Год выпуска <strong>2021</strong></div>
                                <div>КПП <strong>А</strong></div>
                                <div>Мест <strong>5</strong></div>
                            </div>
                            <hr>
                            <div class="card__price">
                                <div>
                                    <p class="card__text">1 сутки</p>
                                    <p class="card__text">от <strong>2 700 ₽</strong></p>
                                    <button onclick="redirectToPage5()" class="card__details-btn" href="#">ПОДРОБНЕЕ</button>
                                </div>
                                <div>
                                    <p class="card__text">3 суток</p>
                                    <p class="card__text">от <strong>22 000 ₽</strong></p>
                                    <button onclick="redirectToPage5()" class="card__book-btn" href="#">ЗАБРОНИРОВАТЬ</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card__inner">
                            <div class="card__img">
                                <a href="pages/about-polo.php"><img src="img/vw-polo.jpg" alt=""></a>
                            </div>
                            <h3 class="card__name">Volkswagen Polo</h3>
                            <div class="details">
                                <div>Год выпуска <strong>2021</strong></div>
                                <div>КПП <strong>М</strong></div>
                                <div>Мест <strong>5</strong></div>
                            </div>
                            <hr>
                            <div class="card__price">
                                <div>
                                    <p class="card__text">1 сутки</p>
                                    <p class="card__text">от <strong>3 200 ₽</strong></p>
                                    <button onclick="redirectToPage6()" class="card__details-btn" href="#">ПОДРОБНЕЕ</button>
                                </div>
                                <div>
                                    <p class="card__text">3 суток</p>
                                    <p class="card__text">от <strong>16 300 ₽</strong></p>
                                    <button onclick="redirectToPage6()" class="card__book-btn" href="#">ЗАБРОНИРОВАТЬ</button>
                                </div>
                            </div>
                        </div>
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
    <script>
        function redirectToPage1() {
            var redirectTo = "http://localhost/interface/pages/about-camry.php";
            window.location.href = redirectTo;
        }

        function redirectToPage2() {
            var redirectTo = "http://localhost/interface/pages/about-solaris.php";
            window.location.href = redirectTo;
        }

        function redirectToPage3() {
            var redirectTo = "http://localhost/interface/pages/about-rio.php";
            window.location.href = redirectTo;
        }

        function redirectToPage4() {
            var redirectTo = "http://localhost/interface/pages/about-octavia.php";
            window.location.href = redirectTo;
        }

        function redirectToPage5() {
            var redirectTo = "http://localhost/interface/pages/about-rapid.php";
            window.location.href = redirectTo;
        }

        function redirectToPage6() {
            var redirectTo = "http://localhost/interface/pages/about-polo.php";
            window.location.href = redirectTo;
        }
</script>
</body>
</html>