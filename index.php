<?php
// Incluimos el archivo con la lógica de las funciones
require_once 'funciones.php';

// URL de la API
$urlApi = "https://datos.madrid.es/dataset/208327-0-transporte-bicicletas-bicimad/resource/208327-3-transporte-bicicletas-bicimad/download/208327-3-transporte-bicicletas-bicimad.json";

// Obtenemos los datos llamando a la función
$datos = obtenerDatosBiciMad($urlApi);

// Calculamos el total de estaciones si hay datos
$totalEstaciones = 0;
if ($datos !== false) {
    $totalEstaciones = contarEstaciones($datos);
}

//-------------------------------------------------------------------------
// Comprobamos si el usuario ha hecho clic en Añadir a BD
if (isset($_GET['action']) && $_GET['action'] === 'guardar' && isset($_GET['id'])) {
    $idSeleccionado = $_GET['id'];
    
    // Buscamos los datos de esa estación específica en el JSON
    foreach ($datos->features as $estacion) {
        if ($estacion->id == $idSeleccionado) {
            // Llamamos a la función para insertar en MongoDB
            $resultado = guardarEstacion($estacion);
            
            // Si hemos insertado al menos un documento, devolvemos un mensaje
            if ($resultado->getInsertedCount() > 0) {
                $mensajeConfirmacion = "La estación " . $idSeleccionado . " se ha guardado correctamente.";
            }
            break; 
        }
    }
}
//-------------------------------------------------------------------------

// para insertMany
if (isset($_POST['accion_multiple']) && !empty($_POST['ids'])) {
    $idsSeleccionados = $_POST['ids']; 
    
    $insertados = guardarMultiplesEstaciones($datos, $idsSeleccionados);
    
    if ($insertados > 0) {
        $mensajeConfirmacion = "Se han guardado " . $insertados . " estaciones correctamente (insertMany).";
    }
}

// Cargamos la vista (HTML)
require_once 'vista.php';
?>