<?php
// conexion.php
$servidor = "localhost";
$usuario = "root";
$password = "";
$base_datos = "proyecto";
$dlb=mysqli_connect($servidor, $usuario, $password, $base_datos);
//funcion para verificar la conexion y consulta
mysqli_query($dlb, "SET NAMES 'utf8'");

//iniciar sesion
if(!isset($_SESSION)) {
    session_start();
}