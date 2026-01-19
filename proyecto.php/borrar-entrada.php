<?php
require_once 'includes/conexion.php';

if(isset($_SESSION['usuario']) && isset($_GET['id'])){ //verifacmos si el usuario está logueado y si se ha pasado un ID
	$entrada_id = $_GET['id']; //obtenemos el ID de la entrada a borrar
    //obtenemos el ID del usuario logueado
	$usuario_id = $_SESSION['usuario']['id'];
	
	$sql = "DELETE FROM entradas WHERE usuario_id = $usuario_id AND id = $entrada_id";
	$borrar = mysqli_query($dlb, $sql);
}

header("Location: index.php");