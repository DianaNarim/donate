<?php

// Подключение к базе данных
$connect = mysqli_connect("localhost", "root", "", "donate.yes");

// Проверка подключения
if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}

// Получение данных из формы через $_POST
$title = $_POST['title'];
$text = $_POST['text'];
$goal = $_POST['goal'];
$donated = $_POST['donated'];

// --- Обработка загрузки изображения ---
if (isset($_FILES['userfile']) && $_FILES['userfile']['error'] === UPLOAD_ERR_OK) {
    
    // Указываем относительный путь к папке uploads
    $upload_dir = 'uploads/';
    $img_name = basename($_FILES['userfile']['name']);
    $img_path = $upload_dir . $img_name;

    // Перемещаем файл из временной папки в нашу
    if (move_uploaded_file($_FILES['userfile']['tmp_name'], $img_path)) {
        
        // Если файл успешно перемещен, вставляем данные в БД
        // В БД сохраняем ОТНОСИТЕЛЬНЫЙ путь к файлу
        $query = "INSERT INTO projects(title, text, goal, donated, img) VALUES ('$title', '$text', '$goal', '$donated', '$img_path')";
        $insert = mysqli_query($connect, $query);

        if ($insert) {
            header("Location: index.php");
            exit();
        } else {
            echo "Ошибка при добавлении записи: " . mysqli_error($connect);
        }
    } else {
        echo "Ошибка при перемещении файла. Проверьте, существует ли папка 'uploads' и есть ли у неё права на запись.";
    }
} else {
    echo "Ошибка загрузки файла.";
}

mysqli_close($connect);

?>