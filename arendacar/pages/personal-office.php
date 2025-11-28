<?php
    session_start();
    require_once '../elements/connect.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Личный кабинет</title>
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
                    } else {
                        // Если пользователь не авторизован, отображаем ссылку для входа в кабинет
                        echo '<a class="autoButton" href="sign-in.php">Войти в кабинет</a>';
                    }
                    ?>
                </div>
            </header>
            <!-- MAIN -->
            <main class="main__personal-office">
                <div class="personal__h1">
                    <h1>Ваши заказы</h1>
                    <a href="../elements/log-out.php">Выйти</a>  
                </div>
                <div class="personal"> 
                    <div class="personal__block">
                        <?php
                        // Получаем логин текущего пользователя из сессии
                            $login = $_SESSION['user_login'];

                            /* SELECT rental.*, auto.* - Эта часть запроса указывает, какие столбцы мы хотим выбрать из таблицы rental и auto. 
                            Здесь rental.* означает, что мы хотим выбрать все столбцы из таблицы rental, а auto.* означает,
                            что мы хотим выбрать все столбцы из таблицы auto. */

                            /* rental.id AS rental_id - Этот фрагмент создает псевдоним для столбца id из таблицы rental, называя его rental_id.
                            Это сделано для удобства использования этого столбца в дальнейшем коде. */

                            /* FROM rental - Это указывает, что мы берем данные из таблицы rental. */

                            /* JOIN auto ON rental.ida = auto.ida - Это означает, что мы объединяем таблицу rental с таблицей auto по условию,
                            что значение столбца ida в обеих таблицах совпадает. Это называется внутренним объединением (INNER JOIN). */

                            /* WHERE rental.idc IN (SELECT idc FROM client WHERE login = '$login') - Это фильтр,
                            который ограничивает результаты запроса. Он выбирает только те строки из таблицы rental,
                            где значение столбца idc присутствует в подзапросе, который выбирает idc из таблицы client,
                            где значение столбца login равно указанному значению (в данном случае, это значение переменной $login). */

                            $query = "SELECT rental.*, auto.*, rental.idr AS rental_idr, client.fio AS client_fio, manager.fio AS manager_fio
                            FROM rental
                            JOIN auto ON rental.ida = auto.ida
                            LEFT JOIN manager ON rental.idm = manager.idm
                            JOIN client ON rental.idc = client.idc
                            WHERE rental.idc IN (SELECT idc FROM client WHERE login = '$login')";
                            $result = mysqli_query($connect, $query);

                            // Проверяем, есть ли заказы
                            if(mysqli_num_rows($result) > 0) {
                                // Выводим каждый заказ в виде строки таблицы
                                echo "<table class='table__personal-office'>";
                                echo "<tr>";
                                    echo "<th>Заказал</th>";
                                    echo "<th>Машина</th>";
                                    echo "<th>Проверил</th>";
                                    echo "<th>Дата начала аренды</th>";
                                    echo "<th>Дата окончания аренды</th>";
                                    echo "<th>Окончательная цена</th>";
                                    echo "<th>Статус заказа</th>";
                                    echo "<th></th>";
                                echo "</tr>";

                                while($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                        echo "<td>" . $row['client_fio'] . "</td>";
                                        echo "<td>" . $row['brand'] . " " . $row['name'] . "</td>";
                                        echo "<td>" . $row['manager_fio'] . "</td>";
                                        echo "<td>" . $row['date_start'] . "</td>";
                                        echo "<td>" . $row['date_end'] . "</td>";
                                        echo "<td>" . $row['total_price'] . "</td>";
                                        echo "<td>" . $row['done'] . "</td>";
                                        echo "<td>";
                                        echo "<form method='post'>";
                                        echo "<input type='hidden' name='rental_idr' value='" . $row['rental_idr'] . "'>";
                                        echo "<button type='submit' name='cancel_order'>Отменить</button>";
                                        echo "</form>";
                                        echo "</td>";
                                    echo "</tr>";
                                }
                                echo "</table>";
                            } else {
                                echo "<p>У вас пока нет заказов.</p>";
                            }
                        ?>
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

<?php
    if(isset($_POST['cancel_order'])) {
        // Получаем идентификатор заказа из формы
        $rental_id = $_POST['rental_idr'];

        // Выполняем SQL-запрос для удаления заказа из базы данных
        $query = "DELETE FROM rental WHERE rental.idr = $rental_id";
        $result = mysqli_query($connect, $query);

        // Проверяем, удалось ли выполнить запрос
        if($result) {
            // Заказ успешно удален
            echo "<p>Заказ успешно отменен.</p>";
        } else {
            // Произошла ошибка при удалении заказа
            echo "<p>Произошла ошибка при отмене заказа.</p>";
        }

        // Закрываем соединение с базой данных
        mysqli_close($connect);
    }
?>