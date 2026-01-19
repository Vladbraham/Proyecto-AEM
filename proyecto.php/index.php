<?php require_once 'includes/cabecera.php'; ?>

<div class="row justify-content-center mt-1 ">
    <!-- Slider -->
    <div class="slider col-lg-12 col-md-12 col-sm-12 costum-slider">
        <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="false">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="img/carro1.png" class="d-block w-100" alt="...">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>BMW Serie 3 2025</h5>
                        <p>Elegancia y dinamismo en el nuevo BMW Serie 3: eficiencia híbrida, asistentes inteligentes y confort premium en cada trayecto.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="img/carro2.webp" class="d-block w-100" alt="...">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Ford Mustang GT 2025</h5>
                        <p>Siente la adrenalina con el Mustang GT 2025: motor V8 renovado, líneas agresivas y conectividad total para los amantes de la velocidad.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="img/carro3.webp" class="d-block w-100" alt="...">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Tesla Model S Plaid 2025</h5>
                        <p>Descubre el futuro con el Model S Plaid: aceleración eléctrica instantánea, autonomía líder y un interior minimalista de lujo.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="img/carro4.jpg" class="d-block w-100" alt="...">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Toyota Supra 2025</h5>
                        <p>Vive la emoción al máximo con el nuevo Supra 2025: diseño deportivo, tecnología avanzada y potencia turbo para una experiencia de manejo inigualable.</p>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>

</div>
<!-- End Slider -->
<!--entradas  debemos hacer un bucle para que nos mande toda la informacion -->
<h1 class="m-5">Carros recien agregados</h1>
<div class="card-group  m-4">
    <?php
    $entradas = conseguirEntradas($dlb, true);
    if (!empty($entradas)):
        while ($entrada = mysqli_fetch_assoc($entradas)): //lo hacemos asociativo
    ?>
            <div class="card m-1">
                <img src=".." class="card-img-top" alt="...">
                <a href="entrada.php?id=<?= $entrada['id'] ?>"><?php //me lleva a ver el detalle de la entrada y poder hacer abm de ella  ?>
                    <div class="card-body">
                        <h5 class="card-title"><?= $entrada['marcas'] ?></h5>

                        <p class="card-text"><small class="text-dark"><?= substr($entrada['descripcion'], 0, 180) . "..." ?><?php // substr es una funcion q me limita los caracteres q yo quiera de 0 a 180
                                                                                                                        ?></small></p>

                        <p class="card-text"><small class="text-muted"><?= $entrada['Marca'] . ' | ' . $entrada['fecha'] ?></small></p>

                    </div>
                    </a>
            </div>
    <?php
        endwhile;
    endif;
    ?>

</div>

<div id="ver-todas">
    <a href="entradas.php">Ver todas las entradas</a>
</div>

<?php require_once 'includes/pie.php';  ?>



































<?php

/*verificar la conexión
colocamos if oara verificar si la conexión se ha realizado correctamente
include 'includes/conexion.php';

if(mysqli_connect_error()){
    echo "Error de conexión con la base de datos: " . mysqli_connect_error();
}else {
    echo "Conexión exitosa a la base de datos. <br>";
}*/
?>