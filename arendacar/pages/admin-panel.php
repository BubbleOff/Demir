<?php
    session_start();
    require_once '../elements/connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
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
                    if(isset($_SESSION['admin_login'])) {
                        // Если администратор авторизован, отображаем его логин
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
            
            <main class="main__admin-panel">
            <div class="admin__panel-h1">
                <h1>Админ панель</h1>
                <a href="../elements/log-out.php">Выйти</a>  
            </div>
            <?php
            // Запрос на получение всех заказов из таблицы rental

            /*SELECT rental.*, auto.brand, auto.name, manager.fio AS manager_fio, client.fio AS client_fio -
            Эта часть определяет, какие столбцы будут выбраны из таблицы rental, auto, manager и client. 
            Здесь rental.* означает, что мы выбираем все столбцы из таблицы rental,
            auto.brand, auto.name - конкретные столбцы из таблицы auto.
            manager.fio AS manager_fio и client.fio AS client_fio указывают на то, что мы выбираем столбец fio из таблиц manager и client соответственно,
            и даем им псевдонимы manager_fio и client_fio.

            FROM rental: Эта часть указывает, что основная таблица для выборки данных - это таблица rental.

            JOIN auto ON rental.ida = auto.ida: Это объединение таблиц rental и auto по условию равенства значений столбца ida в обеих таблицах.

            JOIN manager ON rental.idm = manager.idm: Это объединение таблиц rental и manager по условию равенства значений столбца idm в обеих таблицах.

            JOIN client ON rental.idc = client.idc: Это объединение таблиц rental и client по условию равенства значений столбца idc в обеих таблицах. */

            $query = "SELECT rental.*, auto.brand, auto.name, manager.fio AS manager_fio, client.fio AS client_fio FROM rental 
            JOIN auto ON rental.ida = auto.ida
            JOIN manager ON rental.idm = manager.idm
            JOIN client ON rental.idc = client.idc";
            $result = mysqli_query($connect, $query);

            // Проверяем, есть ли заказы
            if(mysqli_num_rows($result) > 0) {
                echo "<table class='table__update'>";
                    echo "<tr>";
                    echo "<th>Заказал</th>";
                    echo "<th>Машина</th>";
                    echo "<th>Проверил</th>";
                    echo "<th>Дата начала аренды</th>";
                    echo "<th>Дата окончания аренды</th>";
                    echo "<th>Окончательная цена</th>";
                    echo "<th>Статус заказа</th>";
                    echo "<th>Действие</th>";
                echo "</tr>";
            
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                        echo "<form class='form__update' action='../elements/update-order.php' method='post'>";
                            /* Идентификатор пользователя */
                            echo "<input type='hidden' name='order_idr' value='" . $row['idr'] . "'>";

                            echo "<td>" . $row['client_fio'] . "</td>";

                            echo "<td>";
                                echo "<select name='new_brand'>";
                                    echo "<option value='1'";
                                    if ($row['name'] == 'Octavia') {
                                        echo " selected";
                                    }
                                    echo ">Octavia</option>";

                                    echo "<option value='2'";
                                    if ($row['name'] == 'Camry') {
                                        echo " selected";
                                    }
                                    echo ">Camry</option>";

                                    echo "<option value='3'";
                                    if ($row['name'] == 'Rio') {
                                        echo " selected";
                                    }
                                    echo ">Rio</option>";

                                    echo "<option value='4'";
                                    if ($row['name'] == 'Solaris') {
                                        echo " selected";
                                    }
                                    echo ">Solaris</option>";

                                    echo "<option value='5'";
                                    if ($row['name'] == 'Rapid') {
                                        echo " selected";
                                    }
                                    echo ">Rapid</option>";

                                    echo "<option value='6'";
                                    if ($row['name'] == 'Polo') {
                                        echo " selected";
                                    }
                                    echo ">Polo</option>";
                                
                                 echo "</select>";
                            echo "</td>";

                            echo "<td>";
                                echo "<select name='new_manager_fio' value='" . $row["manager_fio"] . "'>";

                                echo "<option value='1'";
                                if ($row['idm'] == '1') {
                                    echo " selected";
                                }
                                echo ">Фролов Петр Андреевич</option>";

                                echo "<option value='2'";
                                if ($row['idm'] == '2') {
                                    echo " selected";
                                }
                                echo ">Иванов Иван Иванович</option>";

                                echo "<option value='3'";
                                if ($row['idm'] == '3') {
                                    echo " selected";
                                }
                                echo ">Петров Петр Петрович</option>";

                                echo "<option value='4'";
                                if ($row['idm'] == '4') {
                                    echo " selected";
                                }
                                echo ">Федоров Федор Федорович</option>";

                                echo "<option value='5'";
                                if ($row['idm'] == '5') {
                                    echo " selected";
                                }
                                echo ">Миринов Вениамин Куприянович</option>";
                            echo "</td>";

                            echo "<td>";
                                echo "<input type='date' name='new_date_start' value='" . $row['date_start'] . "'>";
                            echo "</td>";

                            echo "<td>";
                                echo "<input type='date' name='new_date_end' value='" . $row['date_end'] . "'>";
                            echo "</td>";

                            echo "<td>";
                                echo "<input type='text' name='new_price' value='" . $row['total_price'] . "'>";
                            echo "</td>";

                            echo "<td>";
                                echo "<select name='select_done_update'>";
                                
                                    echo "<option value='В обработке'";
                                    if ($row['done'] == 'В обработке') {
                                        echo " selected";
                                    }
                                    echo ">В обработке</option>";

                                    echo "<option value='Принято'";
                                    if ($row['done'] == 'Принято') {
                                        echo " selected";
                                    }
                                    echo ">Принято</option>";

                                    echo "<option value='Отклонено'";
                                    if ($row['done'] == 'Отклонено') {
                                        echo " selected";
                                    }
                                    echo ">Отклонено</option>";

                                echo "</select>";
                            echo "</td>";

                            echo "<td>";
                                echo "<button class='btn__update' type='submit'>Сохранить</button>";   

                                echo "<p class='message-yes'>";
                                    echo $_SESSION['message-sucs'] ?? ''; // Если существует, выводим значение, иначе пустую строку
                                    unset($_SESSION['message-sucs']); // Удаляем значение из сессии
                                echo "</p>";

                                echo "<p class='message-no'>";
                                    echo $_SESSION['message-error'] ?? ''; // Если существует, выводим значение, иначе пустую строку
                                    unset($_SESSION['message-error']); // Удаляем значение из сессии
                                echo "</p>";

                            echo "</td>";
                        echo "</form>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>У вас пока нет заказов.</p>";
            }
            // Закрываем соединение с базой данных
            mysqli_close($connect);
        ?>
            </main>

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