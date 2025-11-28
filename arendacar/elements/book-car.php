<?php
session_start();
require_once 'connect.php'; // Подключаем файл для соединения с базой данных

// Проверяем, была ли отправлена форма
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Проверяем, установлены ли данные в POST-запросе
    if (isset($_POST['submit'])) {
        // Получаем данные из формы
        $date_begin = $_POST['date_begin'];
        $date_end = $_POST['date_end'];
        $car = $_POST['car'];
        $total_price = $_POST['total_price_hidden'];
        $referer = $_POST['referer'];
        
        // Получаем fio текущего пользователя из сессии
        $fio = $_SESSION['user_fio'];

        // Получаем idc текущего пользователя из таблицы client
        $query = "SELECT idc FROM client WHERE fio = '$fio'";
        $result = mysqli_query($connect, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $user_id = $row['idc'];

            // Устанавливаем статус заказа "В обработке"
            $status = "В обработке";

            // Вставляем заказ в таблицу rental
            $sql = "INSERT INTO rental (ida, idc, date_start, date_end, total_price, done) VALUES ('$car', '$user_id', '$date_begin', 
            '$date_end', '$total_price', '$status')";
            
            // Выполняем запрос
            if (mysqli_query($connect, $sql)) {
                $_SESSION['message-sucs'] = "Заказ успешно добавлен.";
                header("Location: $referer");
            } else {
                $_SESSION['message-error'] = "Ошибка при добавлении заказа: " . mysqli_error($connect);
                header("Location: $referer");
            }
        } else {
            $_SESSION['message-error'] = "Ошибка: Пройдите авторизацию для бронирования.";
            header("Location: $referer");
        }
        mysqli_close($connect); // Закрываем соединение с базой данных
    } else {
        $_SESSION['message-error'] = "Ошибка: некорректный запрос.";
        header("Location: $referer");
    }
} else {
    $_SESSION['message-error'] = "Ошибка: неверный метод запроса.";
    header("Location: $referer");
}
?>