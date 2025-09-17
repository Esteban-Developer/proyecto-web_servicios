<?php

// SearchProductByName.php - Servicio SOAP


// Configuración de servidor
require_once "../vendor/econea/nusoap/src/nusoap.php";
require_once "../config/Database.php";

$namespace = "SearchProductByNameSOAP";
$server = new soap_server();
$server->configureWSDL('SoapService', $namespace);


// Definir tipo de entrada (nombre)

$server->wsdl->addComplexType(
    'SearchByName',
    'complexType',
    'struct',
    'all',
    '',
    array(
        'nombre' => array('name' => 'nombre', 'type' => 'xsd:string')
    )
);


// Definir tipo de salida (producto y array)

$server->wsdl->addComplexType(
    'Product',
    'complexType',
    'struct',
    'all',
    '',
    array(
        'producto_id' => array('name' => 'producto_id', 'type' => 'xsd:int'),
        'nombre'      => array('name' => 'nombre', 'type' => 'xsd:string'),
        'marca'       => array('name' => 'marca', 'type' => 'xsd:string'),
        'categoria'   => array('name' => 'categoria', 'type' => 'xsd:string'),
        'precio'      => array('name' => 'precio', 'type' => 'xsd:decimal'),
        'cantidad'    => array('name' => 'cantidad', 'type' => 'xsd:int'),
        'descripcion' => array('name' => 'descripcion', 'type' => 'xsd:string')
    )
);

$server->wsdl->addComplexType(
    'ProductArray',
    'complexType',
    'array',
    '',
    'SOAP-ENC:Array',
    array(),
    array(
        array('ref'=>'SOAP-ENC:arrayType','wsdl:arrayType'=>'tns:Product[]')
    ),
    'tns:Product'
);


// Registro del método en el servicio

$server->register(
    'SearchProductByNameService',
    array('data' => 'tns:SearchByName'),
    array('return' => 'tns:ProductArray'),
    $namespace,
    false,
    'rpc',
    'encoded',
    'Buscar productos por nombre (mínimo 3 caracteres, stock > 0, no eliminados)'
);


// Implementación de la función

function SearchProductByNameService($data) {
    global $pdo;

    if (!$pdo) {
        return array();
    }

    $nombre = trim($data['nombre'] ?? "");

    // Validación: al menos 3 caracteres
    if (strlen($nombre) < 3) {
        return array(
            array(
                'producto_id' => 0,
                'nombre'      => "Error: el nombre debe tener al menos 3 caracteres",
                'marca'       => "",
                'categoria'   => "",
                'precio'      => 0,
                'cantidad'    => 0,
                'descripcion' => ""
            )
        );
    }

    try {
        $stmt = $pdo->prepare("SELECT p.producto_id, p.nombre, p.marca, c.nombre AS categoria,
                                      p.precio, p.cantidad, p.descripcion
                               FROM tb_producto p
                               INNER JOIN tb_categoria c ON p.categoria_id = c.categoria_id
                               WHERE p.deleted = 0 
                                 AND p.cantidad > 0
                                 AND p.nombre LIKE :nombre
                                 AND c.estado = 'Activo'");
        $like = "%" . $nombre . "%";
        $stmt->bindParam(':nombre', $like);
        $stmt->execute();
        $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$productos) {
            return array(
                array(
                    'producto_id' => 0,
                    'nombre'      => "No se encontraron productos con ese nombre",
                    'marca'       => "",
                    'categoria'   => "",
                    'precio'      => 0,
                    'cantidad'    => 0,
                    'descripcion' => ""
                )
            );
        }

        return $productos;
    } catch (PDOException $e) {
        return array(
            array(
                'producto_id' => 0,
                'nombre'      => "Error en BD: " . $e->getMessage(),
                'marca'       => "",
                'categoria'   => "",
                'precio'      => 0,
                'cantidad'    => 0,
                'descripcion' => ""
            )
        );
    }
}


// Procesamiento de la solicitud SOAP

$POST_DATA = file_get_contents("php://input");
$server->service($POST_DATA);
exit;
