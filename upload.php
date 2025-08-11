<?php
      $target_dir = "7/image/"; //адресс моей папки
      $fullnamefile = $target_dir . basename($_FILES['userfile']['name']); // это все название файле вместе с адресом папки которая должна упасть в базу данных


      $upload = move_uploaded_file($_FILES['userfile']['tmp_name'], $fullnamefile);
      $img = $upload;

   
?>