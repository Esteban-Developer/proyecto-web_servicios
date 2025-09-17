<?php

// SearchProductsByCategory.php - Servicio SOAP


// Configuración de servidor
require_once "../vendor/econea/nusoap/src/nusoap.php";
require_once "../config/Database.php";

$namespace = "SearchProductsByCategorySOAP";
$server = new soap_server();
$server->configureWSDL('SoapService', $namespace);


// Definir tipo de entrada (categoria_id)

$server->wsdl->addComplexType(
    'SearchCategory',
    'complexType',
    'struct',
    'all',
    '',
    array(
        'categoria_id' => array('name' => 'categoria_id', 'type' => 'xsd:int')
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
    'SearchProductsByCategoryService',
    array('data' => 'tns:SearchCategory'),
    array('return' => 'tns:ProductArray'),
    $namespace,
    false,
    'rpc',
    'encoded',
    'Buscar productos por categoría (solo si está activa)'
);


// Implementación de la función

function SearchProductsByCategoryService($data) {
    global $pdo;

    if (!$pdo) {
        return array();
    }

    if (!isset($data['categoria_id']) || $data['categoria_id'] <= 0) {
        return array(
            array(
                'producto_id' => 0,
                'nombre'      => "Error: categoria invalida",
                'marca'       => "",
                'categoria'   => "",
                'precio'      => 0,
                'cantidad'    => 0,
                'descripcion' => ""
            )
        );
    }

    try {
        // Verificar estado de la categoría
        $stmt = $pdo->prepare("SELECT nombre, estado FROM tb_categoria WHERE categoria_id = :id");
        $stmt->bindParam(':id', $data['categoria_id']);
        $stmt->execute();
        $categoria = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$categoria) {
            return array(
                array(
                    'producto_id' => 0,
                    'nombre'      => "Error: la categoria no existe",
                    'marca'       => "",
                    'categoria'   => "",
                    'precio'      => 0,
                    'cantidad'    => 0,
                    'descripcion' => ""
                )
            );
        }

        if ($categoria['estado'] !== 'Activo') {
            return array(
                array(
                    'producto_id' => 0,
                    'nombre'      => "No hay productos asociados a la categoria (inactiva)",
                    'marca'       => "",
                    'categoria'   => $categoria['nombre'],
                    'precio'      => 0,
                    'cantidad'    => 0,
                    'descripcion' => ""
                )
            );
        }

        // Buscar productos asociados
        $stmt = $pdo->prepare("SELECT p.producto_id, p.nombre, p.marca, c.nombre AS categoria,
                                      p.precio, p.cantidad, p.descripcion
                               FROM tb_producto p
                               INNER JOIN tb_categoria c ON p.categoria_id = c.categoria_id
                               WHERE p.categoria_id = :id AND p.deleted = 0");
        $stmt->bindParam(':id', $data['categoria_id']);
        $stmt->execute();
        $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $productos ?: array();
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
