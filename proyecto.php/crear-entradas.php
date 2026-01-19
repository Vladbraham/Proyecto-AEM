<?php require_once 'includes/redireccion.php'; ?>
<?php require_once 'includes/cabecera.php'; ?>

<!-- CAJA PRINCIPAL -->
<div id="principal">
	<h1>Crear entradas</h1>
	<p class="text-dark">
		Añade nuevas entradas al sistema para que los usuarios puedan
		leerlas y ver contenido del carro.
	</p>
	<br/>
<div class="row justify-content-lg-center">
 <div class="col-10 col-m-6 col-lg-4 m-3">
	<form action="guardar-entrada.php" method="POST">
		<label class="col-form-label" for="titulo">Titulo</label>
		<input class="form-control" type="text" name="titulo" />
		<?php echo isset($_SESSION['errores_entrada']) ? mostrarError($_SESSION['errores_entrada'], 'titulo') : ''; ?>
        

		<label class="col-form-label" for="descripcion">Descripción:</label>
		<textarea class="form-control" name="descripcion"></textarea>
		<?php echo isset($_SESSION['errores_entrada']) ? mostrarError($_SESSION['errores_entrada'], 'descripcion') : ''; ?>

		<label class="col-form-label" for="marcas">Marca</label>
		<select class="form-select" name="marca">
		<option selected disabled>Marcas</option>
			<?php
				$marcas = conseguirMarcas($dlb);
				if(!empty($marcas)):
				while($marca = mysqli_fetch_assoc($marcas)): //creamos el asociativo
			?>
				<option value="<?=$marca['id']?>"><?php //este option es para desplegar el menu de las categorias cuando elijo el nombre manda el id de la categoria?>
					<?=$marca['nombre']?>
				</option>
			<?php
				endwhile;
				endif;
			?>
		</select>
		<?php echo isset($_SESSION['errores_entrada']) ? mostrarError($_SESSION['errores_entrada'], 'marca') : ''; ?>

		<input class="btn btn-dark mt-3" type="submit" value="Guardar" />
	</form>
    <?php borrarErrores(); //llamamos a la función borrar errores para que no se repitan los errores ?>
    
 </div>
</div>
</div> <!--fin principal-->

<?php require_once 'includes/pie.php'; ?>
