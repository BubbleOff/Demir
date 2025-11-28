<?php
    session_start();
    require_once 'connect.php';

    // Проверка, была ли отправлена форма
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Получение данных из формы
        $order_idr = $_POST['order_idr'];
        $new_brand = $_POST['new_brand'];
        $new_manager_fio = $_POST['new_manager_fio'];
        $new_date_start = $_POST['new_date_start'];
        $new_date_end = $_POST['new_date_end'];
        $new_total_price = $_POST['new_price'];
        $new_done = $_POST['select_done_update'];

        // Подготовка запроса UPDATE
        $query = "UPDATE rental SET ida = '$new_brand', idm = '$new_manager_fio', date_start = '$new_date_start', date_end = '$new_date_end', 
        total_price = '$new_total_price', done = '$new_done' WHERE idr = '$order_idr'";

        // Выполнение запроса
        if (mysqli_query($connect, $query)) {
            $_SESSION['message-sucs'] = 'Заказ успешно обновлен';
            header('Location: ../pages/admin-panel.php');
        } else {
            $_SESSION['message-error'] = 'Ошибка при обновлении статуса заказа';
        }

        // Закрытие соединения с базой данных
        mysqli_close($connect);
    }
?>