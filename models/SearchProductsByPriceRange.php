<?php

// SearchProductsByPriceRange.php - Servicio SOAP


// Configuración de servidor
require_once "../vendor/econea/nusoap/src/nusoap.php";
require_once "../config/Database.php";

$namespace = "SearchProductsByPriceRangeSOAP";
$server = new soap_server();
$server->configureWSDL('SoapService', $namespace);


// Definir tipo de entrada (precio_min, precio_max)

$server->wsdl->addComplexType(
    'PriceRange',
    'complexType',
    'struct',
    'all',
    '',
    array(
        'precio_min' => array('name' => 'precio_min', 'type' => 'xsd:decimal'),
        'precio_max' => array('name' => 'precio_max', 'type' => 'xsd:decimal')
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
    'SearchProductsByPriceRangeService',
    array('data' => 'tns:PriceRange'),
    array('return' => 'tns:ProductArray'),
    $namespace,
    false,
    'rpc',
    'encoded',
    'Buscar productos dentro de un rango de precios'
);

// Implementación de la función

function SearchProductsByPriceRangeService($data) {
    global $pdo;

    if (!$pdo) {
        return array();
    }

    $min = floatval($data['precio_min'] ?? 0);
    $max = floatval($data['precio_max'] ?? 0);

    // Validaciones
    if ($min <= 0 || $max <= 0 || $min > $max) {
        return array(
            array(
                'producto_id' => 0,
                'nombre'      => "Error: rango de precios inválido",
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
                                 AND c.estado = 'Activo'
                                 AND p.precio BETWEEN :min AND :max");
        $stmt->bindParam(':min', $min);
        $stmt->bindParam(':max', $max);
        $stmt->execute();
        $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$productos) {
            return array(
                array(
                    'producto_id' => 0,
                    'nombre'      => "No se encontraron productos en el rango de precios",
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
