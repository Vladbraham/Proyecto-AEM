<?php require_once 'includes/redireccion.php'; ?>
<?php require_once 'includes/conexion.php'; ?>
<?php require_once 'includes/helpers.php'; ?>
<?php
	$entrada_actual = conseguirEntrada($dlb, $_GET['id']);

	if(!isset($entrada_actual['id'])){//si no ay nada lo redirecciono
		header("Location: index.php");
	}
?>
<?php require_once 'includes/cabecera.php'; ?>
<?php //require_once 'includes/lateral.php'; ?>

<!-- CAJA PRINCIPAL -->
<div id="principal">
	<h1>Editar entrada</h1>
	<p class="text-dark">
		Edita tu entrada <?=$entrada_actual['marcas']?>
	</p>
	<br/>
	<div class="row justify-content-lg-center">
     <div class="col-10 col-m-6 col-lg-4 m-3">
	<form action="guardar-entrada.php?editar=<?=$entrada_actual['id']?>" method="POST">
		<label class="col-form-label" for="titulo">Titulo:</label>
		<input class="form-control" type="text" name="titulo" value="<?=$entrada_actual['marcas']?>"/>
		<?php echo isset($_SESSION['errores_entrada']) ? mostrarError($_SESSION['errores_entrada'], 'titulo') : ''; ?>

		<label class="col-form-label" for="descripcion">Descripción:</label>
		<textarea class="form-control" name="descripcion"><?=$entrada_actual['descripcion']?></textarea>
		<?php echo isset($_SESSION['errores_entrada']) ? mostrarError($_SESSION['errores_entrada'], 'descripcion') : ''; ?>

		<label class="col-form-label" for="marcas">Marca</label>
		<select class="form-select" name="marca">
		<option selected disabled>Marcas</option>
			<?php
				$marcas = conseguirMarcas($dlb);
				if(!empty($marcas)):
				while($marca = mysqli_fetch_assoc($marcas))://lo hago asociativo porqe en la funcion no se hizo
			?>
			<option value="<?=$marca['id']?>"<?=($marca['id'] == $entrada_actual['marcas_id']) ? 'selected="selected"' : ''?>><?php //igualando los id de las categorias pongo el enfoqe en la categoria actual y selected="selected me selecciona el elemento ?>
					<?=$marca['nombre']?>
				</option>
			<?php
				endwhile;
				endif;
			?>
		</select>
		<?php echo isset($_SESSION['errores_entrada']) ? mostrarError($_SESSION['errores_entrada'], 'marca') : ''; ?><?php //me muestra un error si lo ay q viene de guardar-entrada ?>

		<input class="btn btn-primary mt-3" type="submit" value="Guardar" />
	</form>
	</div>
    </div>
	<?php borrarErrores(); ?>
</div> <!--fin principal-->

<?php require_once 'includes/pie.php'; ?>
