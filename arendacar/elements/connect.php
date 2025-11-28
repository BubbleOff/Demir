<?php
    // Параметры подключения к базе данных
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "demir";

    // Создание соединения с базой данных
    $connect = new mysqli($servername, $username, $password, $dbname);

    // Проверка соединения на наличие ошибок
    if ($connect->connect_error) {
        die("Ошибка подключения к базе данных: " . $connect->connect_error);
    }
?>