<?php
session_start();//variable de session

if(isset($_SESSION['usuario'])){//si existe esta session es porqe se logeo correctamente y me muestra esto
	session_destroy();//borra todas las sessiones
}

header("Location: index.php");
