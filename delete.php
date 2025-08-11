<?php  

		$id = $_GET['id'];

		$connect = mysqli_connect("localhost", "root", "", "donate.yes");
		$query = "DELETE FROM projects WHERE id = '$id'";

		$delete = mysqli_query($connect, $query);

		header("Location: index.php")
	

?>