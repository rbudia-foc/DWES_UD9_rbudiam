<?php
// Autocargamos las librerías de Composer para MongoDB
require_once 'vendor/autoload.php';

/**
 * Establece la conexión con MongoDB.
 * @return MongoDB\Collection La colección de estaciones.
 */
function conectarMongoDB() {
    // Conectamos al servidor local
    $cliente = new MongoDB\Client("mongodb://localhost:27017");
    // Seleccionamos la base de datos y la colección
    return $cliente->bicimad_db->estaciones;
}

// ----------------------------------------------------------------
/**
 * Obtiene y decodifica los datos de las estaciones de BiciMAD.
 *
 * @param string $url La dirección del recurso JSON.
 * @return mixed Objeto con los datos o false en caso de error.
 */
function obtenerDatosBiciMad($url) {
    $contenido = file_get_contents($url);
    if ($contenido === false) {
        return false;
    }
    return json_decode($contenido);
}

/**
 * Cuenta el número total de estaciones en el conjunto de datos.
 *
 * @param object $datos El objeto completo devuelto por la API.
 * @return int El número total de estaciones.
 */
function contarEstaciones($datos) {
    if (isset($datos->features)) {
        return count($datos->features);
    }
    return 0;
}

//----------------------------------------------------------------

/**
 * Inserta una estación específica en MongoDB.
 * @param object $estacion Objeto de la estación.
 */
function guardarEstacion($estacion) {
    $coleccion = conectarMongoDB();
    
    // Preparamos los datos para MongoDB
    $documento = [
        'id_estacion' => $estacion->id,
        'nombre' => $estacion->properties->Name,
        'direccion' => $estacion->properties->Address,
        'bases' => $estacion->properties->TotalBases,
        'estado' => $estacion->properties->State,
        'ubicacion' => [
            'type' => 'Point',
            'coordinates' => $estacion->geometry->coordinates
        ]
    ];
    
    // Ejecutamos insertOne
    return $coleccion->insertOne($documento);
}


// Para los insertMany()

/**
 * Inserta múltiples estaciones en MongoDB a la vez.
 * @param object $datos Objeto completo devuelto por la API.
 * @param array $ids Array con los IDs seleccionados en los checkboxes.
 * @return int Número de documentos insertados correctamente.
 */
function guardarMultiplesEstaciones($datos, $ids) {
    $coleccion = conectarMongoDB();
    $documentos = []; // Array vacío para ir guardando los datos formateados

    // Buscamos las estaciones que coincidan con los ids que hemos marcado
    foreach ($datos->features as $estacion) {
        // in_array comprueba si el id actual está dentro de la lista de seleccionados
        if (in_array($estacion->id, $ids)) {
            $documentos[] = [
                'id_estacion' => $estacion->id,
                'nombre' => $estacion->properties->Name,
                'direccion' => $estacion->properties->Address,
                'bases' => $estacion->properties->TotalBases,
                'estado' => $estacion->properties->State,
                'ubicacion' => [
                    'type' => 'Point',
                    'coordinates' => $estacion->geometry->coordinates
                ]
            ];
        }
    }

    // Si hemos encontrado y preparado los documentos, usamos insertMany
    if (count($documentos) > 0) {
        $resultado = $coleccion->insertMany($documentos);
        return $resultado->getInsertedCount();
    }
    
    return 0;
}

?>