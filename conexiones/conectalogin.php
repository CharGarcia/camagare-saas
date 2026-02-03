<?php
//conexion a las bases de datos
function conenta_login(){
$host_db = "camagare.com";
$user_db = "Char";
$pass_db = "CmGr1980";
$db_name = "sistema";
$conexion = new mysqli($host_db, $user_db, $pass_db, $db_name);
	if(mysqli_connect_errno()){
		?>
		<div class="alert alert-danger alert-dismissable">
		<a href="../sistema/includes/logout.php" class="close" data-dismiss="alert" aria-label="close"><span aria-hidden="true">&times;</span></a>
		<strong>Algo pasa!</strong"> Error en la conexión a la base de datos! </div>
		 <?php
		echo mysqli_connect_error();
		header('Location: /sistema/index.php');
		exit;
	}
	mysqli_set_charset($conexion,"utf8");
return $conexion;
}

?>
