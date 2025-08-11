<?php  

	$connect = mysqli_connect("localhost", "root", "", "donate.yes");

	if ($connect == true) {
		
	};



	$txt = "SELECT * FROM projects";

	$query = mysqli_query($connect, $txt);

	$rows = mysqli_num_rows($query);


?>


<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<style>
		html{
			height:100%;

		}
		body{
			height:100%;
		}
		
		.title{
			font-family:Arial;
			font-size:90px
		}
	</style>
</head>
<body class="text-light bg-dark" style="background-attachment:fixed; background: linear-gradient(90deg,rgba(21, 31, 69, 1) 30%, rgba(80, 150, 204, 1) 73%, rgba(171, 255, 224, 1) 100%);;">
<div class="col-12 py-3">
	<div class="d-flex">
		<div class="col-2 pt-3">
			<a href="" class="text-light ms-3 fw-bold" style="text-decoration: none;">О компании</a>
			<a href="" class="text-light ms-3 fw-bold" style="text-decoration: none;">Все проекты</a>
		</div>
		<div class="col-8 text-center">
			<h1 class="fw-bold">Donate.yes</h1>
			<p style="color: #A3FFDD">Донатная платформа для любых проектов</p>
		</div>
		<div class="col-2 text-left pt-3">
			<a href="add.php" class="text-light fs-4 fw-bold" style="text-decoration: none;"> Добавить проект + </a>
			

		</div>
	</div>
</div>
<div class="col-12" style='overflow:hidden'>
	
	<div class="d-flex mt-5 col-10 mx-auto">
		<div class="col-6 py-5 mt-5" >
			<h1 class="title fw-bold" style="font-family: cursive;">Реализуй свои мечты</h1>
		</div>
		<div class="col-6">
            <!--картинка-->
		</div>
	</div>
	<div class="d-flex mt-2 flex-wrap">
		<!--карточка проекта-->

		<?php  
				for ($i=0; $i < $rows; $i++) { 
				$stroka = mysqli_fetch_assoc($query); 
									
		?>	
		<div class="col-4 p-3 text-dark mt-2" >
			<div class="col-12 bg-light rounded p-3" >

				
				<div class="rounded" style="background-image: url(<?php echo $stroka['img'];?>); background-size: cover; background-position: center; height:500px">				
				</div>
				
				<div>
					<h3>
						<?php
							echo $stroka['title'];
						?>
						
					</h3>

					<p>
						<?php
							echo $stroka['text'];
						?>
							
					</p>

					<p> <span class="fw-bold"> Всего собрать: 
						<?php
							echo $stroka['goal'];
						?>
							
						</span>  руб.</p>

					<p><span class="fw-bold"> Собрано: 
						<?php
							echo $stroka['donated'];
						?>
					</span>  руб.</p>


					<button class="btn btn-success">Поддержать проект</button>


					<div class="d-flex">


						<button class="btn update"><img src="edit.png" class="w-75"></button>


						
						<form action="update.php" method="POST" enctype="multipart/form-data" class="upd" style="display: none;">									
								<input type="hidden" name="id" value="<?php echo $stroka['id']?>">
											
								<input type="text" name="title" value="<?php echo $stroka['title']?>" class="form-control mt-2" placeholder="Заголовок проекта" name="title">

								<input type="text" name="text" value="<?php echo $stroka['text']?>" class="form-control mt-2" placeholder="Описание проекта" name="text">

								<label for="userfile">Выберите изображение:</label>
    							<input type="file" name="userfile" id="userfile" />

								<button class="btn-sm" style="background-color: lightgray; width: 100px; border: none; margin-top: 5px; "> Подтвердить</button>
										
						</form>


						<form action="delete.php" method="GET">
							<input type="hidden" name="id" value="<?php echo $stroka['id']?>">
							<button class="btn delete"><img src="delete_icon.png" class="w-75" ></button>
						</form>	


					</div>	


				</div>					
			</div>
		</div>	
	<?php } ?>	
    	
	</div>
</div>

<script type="text/javascript">

										let btn = document.querySelectorAll(".update") 
										let dlt = document.querySelectorAll(".delete") 
										let upd = document.querySelectorAll(".upd") 

										for ( i = 0; i < btn.length; i++) {

											btn[i].onclick = function() {

												for ( i = 0; i < upd.length; i++) { 


												upd[i].style.display = "block"

											 	
											 	btn[i].style.display = "none" 
											 	dlt[i].style.display = "none"

												}
											}			
										}										
										
										


										 
</script>
</body>
</html>