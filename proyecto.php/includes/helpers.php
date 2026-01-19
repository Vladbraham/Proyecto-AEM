<?php
/*Son funciones globales las cuales se pueden utilizar en cualquier parte del codigo */
function conseguirMarcas($conexion)
{ //en el paramreo $conexion se recibe la conexión a la base de datos
    $sql = "SELECT * FROM marcas ORDER BY id ASC"; //lo ordena de manera ascendente por id
    $marcas = mysqli_query($conexion, $sql); //se ejecuta la consulta

    $resultado = array(); //creamos un array vacío para almacenar los resultados
    if ($marcas && mysqli_num_rows($marcas) >= 1) { //verificamos si la consulta se ha realizado correctamente y si hay resultados
        $resultado = $marcas;  //si hay resultados, los asignamos al array $resultado
    }
    return $resultado; //devolvemos el array con los resultados
}

function conseguirMarca($conexion, $id)
{ //en el paramreo $conexion se recibe la conexión a la base de datos
    $sql = "SELECT * FROM marcas WHERE   id = $id;"; //lo ordena de manera ascendente por id
    $marcas = mysqli_query($conexion, $sql); //se ejecuta la consulta

    $resultado = array(); //creamos un array vacío para almacenar los resultados
    if ($marcas && mysqli_num_rows($marcas) >= 1) { //verificamos si la consulta se ha realizado correctamente y si hay resultados
        $resultado = mysqli_fetch_assoc($marcas);  //si hay resultados, los asignamos al array $resultado
    }
    return $resultado; //devolvemos el array con los resultados
}
function mostrarError($errores, $campo)
{ //función para mostrar errores
    $alerta = '';
    if (isset($errores[$campo]) && !empty($campo)) { //verificamos si hay errores en el campo especificado
        $alerta = "<div class='alert alert-danger' role='alert'>" . $errores[$campo] . "</div>"; //si hay errores, los mostramos en un div con clase de alerta
    }
    return $alerta; //devolvemos la alerta
}

function borrarErrores(){
	$borrado = false;
    //función para borrar errores de sesión o registro
	if(isset($_SESSION['errores'])){//
		$_SESSION['errores'] = null;
		$borrado = true;
	}
    //si existe la session errores  en entrada la borramos y ponemos el borrado en true
	if(isset($_SESSION['errores_entrada'])){
		$_SESSION['errores_entrada'] = null;
		$borrado = true;
	}
    //si existe la session completado en entrada la borramos y ponemos el borrado en true
	if(isset($_SESSION['completado'])){
		$_SESSION['completado'] = null;
		$borrado = true;
	}

    if(isset($_SESSION['errores_categoria'])){
        $_SESSION['errores_categoria'] = null;
        $borrado = true;
    }

	

	return $borrado;
}


function conseguirEntradas($conexion, $limit = null,$categorias=null, $busqueda=null)
{ //función para conseguir entradas de la base de datos
    $sql = "SELECT e.*, m.nombre AS 'Marca' FROM entradas e".
    " INNER JOIN marcas m ON e.marcas_id = m.id "; //consulta SQL para obtener las entradas y sus marcas 
       
    if(!empty($categorias)){ //si se ha especificado una categoría
        $sql .= " WHERE e.marcas_id = $categorias "; //añadimos una cláusula WHERE para filtrar las entradas por categoría
    }


    if(!empty($busqueda)){ //si se ha especificado una búsqueda
        $sql .= " WHERE e.marcas LIKE '%$busqueda%' "; //añadimos una cláusula WHERE para filtrar las entradas por título
    }

    $sql .= " ORDER BY e.id DESC "; //ordenamos las entradas por id de manera descendente
   
    if ($limit) { //si se especifica un límite
        $sql .= " LIMIT 4"; //limitamos el número de resultados a 4
    }   

    $entradas = mysqli_query($conexion, $sql); //ejecutamos la consulta
    $resultado = array();   //creamos un array vacío para almacenar los resultados
    if ($entradas && mysqli_num_rows($entradas) >= 1) { //verificamos si la consulta se ha realizado correctamente y si hay resultados
        $resultado = $entradas; //si hay resultados, los asignamos al array $resultado
    }
    return $resultado; //devolvemos el array con los resultados
}

function conseguirEntrada($conexion, $id){//traigo el id de la entrada
	$sql = "SELECT e.*, m.nombre AS 'Marcas', CONCAT(u.nombre, ' ', u.apellidos) AS usuario"
		  . " FROM entradas e ".
		   "INNER JOIN marcas m ON e.marcas_id = m.id ".
		   "INNER JOIN usuarios u ON e.usuario_id = u.id ".
		   "WHERE e.id = $id";
	$entrada = mysqli_query($conexion, $sql);

	$resultado = array();
	if($entrada && mysqli_num_rows($entrada) >= 1){//si ay filas
		$resultado = mysqli_fetch_assoc($entrada);//lo hacemos asociativo lo guardo en el array
	}

	return $resultado;
}
