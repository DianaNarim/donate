<?php  
		$id = $_POST['id'];
		$title = $_POST['title'];
		$text = $_POST['text'];
		$goal = $_POST['goal'];
		$donated = $_POST['donated'];

		$connect = mysqli_connect("localhost", "root", "", "donate.yes");	

	if (isset($_FILES['userfile']) && $_FILES['userfile']['error'] === UPLOAD_ERR_OK) {
    
    $upload_dir = 'uploads/';
    $img_name = basename($_FILES['userfile']['name']);
    $img_path = $upload_dir . $img_name;

    if (move_uploaded_file($_FILES['userfile']['tmp_name'], $img_path)) {
        
        $query = "UPDATE  projects SET title = '$title', text = '$text', img = '$img_path' WHERE id = '$id'";
        $update = mysqli_query($connect, $query);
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

		header("Location: index.php")
	

?>