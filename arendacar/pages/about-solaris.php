<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <title>Document</title>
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
            <main>
            <h1 class="info__car-h1">Hyundai Solaris</h1>
            <div class="info__about">
                <div class="swiper mySwiper">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide"><img src="../img/hyundai-solaris.jpg"></div>
                        <div class="swiper-slide"><img src="../img/hyundai-solaris2.jpg"></div>
                        <div class="swiper-slide"><img src="../img/hyundai-solaris3.jpg"></div>
                    </div>            
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
                <div class="info__about-car">
                    <div class="info__car-left">
                        <p>Год выпуска</p>
                        <hr>
                        <p>Коробка передач</p>
                        <hr>
                        <p>Кол-во мест</p>
                        <hr>
                        <p>Кондиционер</p>
                        <hr>
                        <p>Привод</p>
                        <hr>
                        <p>Вид топлива</p>
                    </div>
                    <hr>
                    <div class="info__car-right">
                        <p><strong>2021</strong></p>
                        <hr>
                        <p><strong>автомат</strong></p>
                        <hr>
                        <p><strong>5</strong></p>
                        <hr>
                        <p><strong>есть</strong></p>
                        <hr>
                        <p><strong>передний</strong></p>
                        <hr>
                        <p><strong>АИ-95</strong></p>
                    </div>
                </div>
                <div class="info__car-form">
                    <form action="../elements/book-car.php" method="POST">
                        <p class="book__label" for="date-begin">Дата начала аренды</p>
                        <input type="date" name="date_begin" class="input" required>
                        <p class="book__label" for="date-end">Дата окнончания аренды</p>
                        <input type="date" name="date_end" class="input" required>
                        <input type="hidden" name="car" value="4"> <!-- Скрытое поле для передачи марки автомобиля -->
                        <p class="book__label" for="total_price">Окончательная цена</p>
                        <input type="text" name="total_price_hidden" class="input" value="2550" readonly> <!-- Поле для отображения стоимости -->
                        <input type="hidden" name="referer" value="<?php echo $_SERVER['PHP_SELF']; ?>">
                        <!--
                            $_SERVER['PHP_SELF'] - это переменная суперглобального массива $_SERVER,
                            которая содержит имя текущего исполняемого сценария (файл скрипта),
                            который обрабатывается в данный момент сервером.
                            Используя $_SERVER['PHP_SELF'], мы можем получить имя текущего скрипта (в данном случае, имя файла PHP),
                            который используется в атрибуте value скрытого поля в форме.
                            Это позволяет нам передавать имя текущего скрипта вместе с другими данными формы при её отправке.
                        -->
                        <button type="submit" name="submit" class="inputbtn">Забронировать</button>

                        <p class="message-yes">
                            <?php
                                echo $_SESSION['message-sucs'] ?? ''; // Если существует, выводим значение, иначе пустую строку
                                unset($_SESSION['message-sucs']); // Удаляем значение из сессии
                            ?>
                        </p>
                        <p class="message-no">
                            <?php
                                echo $_SESSION['message-error'] ?? ''; // Если существует, выводим значение, иначе пустую строку
                                unset($_SESSION['message-error']); // Удаляем значение из сессии
                            ?>
                        </p>
                    </form>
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
        var swiper = new Swiper(".mySwiper", {
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        });
    </script>
</body>
</html>