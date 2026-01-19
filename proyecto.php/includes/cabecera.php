<?php require_once "conexion.php" //
?>
<?php require_once "helpers.php" ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog</title>
    <link rel="stylesheet" href="./css/style.css">
    <!-- bootstrap link -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>

<body>
    <div class="container">
        <header class="col-md-12 mt-3">
            <nav class="navbar navbar-dark bg-dark navbar-expand-lg  ">
                <div class="container-fluid">
                    <div id="logo">
                        <a class="navbar-brand" href="index.php">Autobet</a>
                    </div>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarScroll">
                        <ul class="navbar-nav me-auto my-2 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px;">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="index.php">Inicio</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Marcas
                                </a>
                                <ul class="dropdown-menu">
                                    <!--<li><a class="dropdown-item" href="#">Action</a></li> -->
                                    <?php

                                    $marcas = conseguirMarcas($dlb); // llamamos a la función conseguirMarcas pasándole la conexión a la base de datos
                                    // verificamos si hay marcas disponibles
                                    if (!empty($marcas)):
                                        // recorremos el array de marcas con un bucle while
                                        while ($marca = mysqli_fetch_assoc($marcas)):
                                    ?>
                                            <li>
                                                <a class="dropdown-item" href="categorias.php?id=<?=$marca['id']?>"><?=$marca['nombre']?></a><?php //aca muestro el nombre y cuando toco se lleva el id de la categoria?>
                                                                                                                
                                            </li>
                                    <?php
                                        endwhile;
                                    endif;
                                    ?>
                                </ul>
                            </li>
                            <?php if (!isset($_SESSION['usuario'])): //si no existe esta session no me muetra todo esto /////////
                            ?>
                                <li class="nav-item">
                                    <a type="button" class="nav-link active" data-bs-toggle="modal" data-bs-target="#inicio-sesion">
                                        Inicio de sesion
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a type="button" class="nav-link active" data-bs-toggle="modal" data-bs-target="#registro">
                                        Registro
                                    </a>
                                </li>

                            <?php endif; ?>

                            <?php if (isset($_SESSION['usuario'])): //si existe $_SESSION['usuario'] es porqe se logeo correctamente y me muestra esto
                            ?>

                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Bienvenido, <?= $_SESSION['usuario']['nombre'] . ' ' . $_SESSION['usuario']['apellidos']; ?></a><?php //$_SESSION['usuario']es un array asociativo le muestro el nombre y el apellido 
                                                                                                                                                                                                                                            ?>
                                    <!--botones-->

                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="crear-entradas.php" class="boton boton-verde">Crear entradas</a>
                                            <a class="dropdown-item" href="crear-categoria.php" class="dropdown-item">Crear categoria</a>
                                            <a class="dropdown-item" href="mis-datos.php" class="dropdown-item">Mis datos</a>
                                            <a class="dropdown-item" href="cerrar.php" class="dropdown-item">Cerrar sesión</a>
                                        </li>
                                    </ul>

                                </li>
                        
                            <?php endif; ?>
                        </ul>
                         <form action="buscar.php" method="POST" class="d-flex" role="search">
                      <input name="busqueda" class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                      <button class="btn btn-outline-success" type="submit">Search</button>
                    </form>

                    </div>

                    <?php if (!isset($_SESSION['usuario'])): //si no existe esta session no me muetra todo esto /////////
                    ?>
                        <!--agregado inicio sesion-->
                        <!-- Modal -->
                        <div class="modal fade" id="inicio-sesion" tabindex="-1" aria-labelledby="inicio-sesion" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="login.php" method="POST">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="exampleModalLabel">Identificate</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" name="email" class="form-control" id="email">

                                            <label for="password" class="form-label">Password</label>
                                            <input type="password" name="password" class="form-control" id="password">
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                            <button type="submit" class="btn btn-primary">Entrar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!--fin agregado inicio sesion-->

                        <!--agregado registro sesion-->
                        <!-- Modal -->
                        <div class="modal fade" id="registro" tabindex="-1" aria-labelledby="registro" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="registro.php" method="POST">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="exampleModalLabel">Registro</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">

                                            <label for="nombre" class="form-label">Nombre</label>
                                            <input type="text" name="nombre" class="form-control" id="nombre">

                                            <?php echo isset($_SESSION['errores']) ? mostrarError($_SESSION['errores'], 'nombre') : ''; ?><?php //si existe la session errores mostramos lo q dice con la funcion mostrarerrores 
                                                                                                                                            ?>

                                            <label for="apellidos" class="form-label">Apellidos</label>
                                            <input type="text" name="apellidos" class="form-control" id="apellidos">
                                            <?php echo isset($_SESSION['errores']) ? mostrarError($_SESSION['errores'], 'apellidos') : ''; ?><?php //si existe la session errores mostramos lo q dice con la funcion mostrarerrores 
                                                                                                                                                ?>

                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" name="email" class="form-control" id="email">
                                            <?php echo isset($_SESSION['errores']) ? mostrarError($_SESSION['errores'], 'email') : ''; ?><?php //si existe la session errores mostramos lo q dice con la funcion mostrarerrores 
                                                                                                                                            ?>

                                            <label for="password" class="form-label">Password</label>
                                            <input type="password" name="password" class="form-control" id="password">

                                            <?php echo isset($_SESSION['errores']) ? mostrarError($_SESSION['errores'], 'password') : ''; ?><?php //si existe la session errores mostramos lo q dice con la funcion mostrarerrores 
                                                                                                                                            ?>

                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                            <button type="submit" class="btn btn-primary">Registrar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!--fin agregado registro sesion-->
                    <?php endif;  ?>
                </div>
            </nav>
        </header>