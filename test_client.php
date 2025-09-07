<?php
require __DIR__ . '/swagger/client-php/vendor/autoload.php';

$config = OpenAPI\Client\Configuration::getDefaultConfiguration()
    ->setHost('http://localhost:8081/backend');

// Ejemplo: Consumir InsumosApi
$insumosApi = new OpenAPI\Client\Api\InsumosApi(
    new GuzzleHttp\Client(),
    $config
);

try {
    // Obtener todos los insumos
    $insumos = $insumosApi->insumosGet();
    print_r($insumos);

    // Crear un insumo
    $nuevo = new \OpenAPI\Client\Model\InsumoCreate([
        'nombre' => 'Insumo generado por cliente',
        'descripcion' => 'Prueba desde cliente PHP',
        'precio' => 123.45,
        'stock' => 10
    ]);
    // Busca el método correcto para crear insumo, por lo general será insumosPost()
    $creado = $insumosApi->insumosPost($nuevo);
    print_r($creado);

    // Obtener insumo por ID
    $id = $creado['insumo']['id'] ?? null;
    if ($id) {
    $insumo = $insumosApi->insumosIdGet($id);
        print_r($insumo);
    }
} catch (Exception $e) {
    echo "Error al llamar a la API de Insumos: ", $e->getMessage(), PHP_EOL;
}

// Ejemplo: Consumir TalleresApi
$talleresApi = new OpenAPI\Client\Api\TalleresApi(
    new GuzzleHttp\Client(),
    $config
);

try {
    // Obtener todos los talleres
    $talleres = $talleresApi->talleresGet();
    print_r($talleres);

    // Crear un taller
    $nuevoTaller = new \OpenAPI\Client\Model\TallerCreate([
        'nombre' => 'Taller generado por cliente',
        'descripcion' => 'Prueba desde cliente PHP',
        'fecha' => '2025-12-01',
        'duracion' => '2 horas',
        'capacidad' => 20,
        'instructor' => 'Instructor Cliente'
    ]);
    // Busca el método correcto para crear taller, por lo general será talleresPost()
    $creadoTaller = $talleresApi->talleresPost($nuevoTaller);
    print_r($creadoTaller);

    // Obtener taller por ID
    $idTaller = $creadoTaller['taller']['id'] ?? null;
    if ($idTaller) {
    $taller = $talleresApi->talleresIdGet($idTaller);
        print_r($taller);
    }
} catch (Exception $e) {
    echo "Error al llamar a la API de Talleres: ", $e->getMessage(), PHP_EOL;
}