<?php

// SelectProduct.php - Servicio SOAP


// Configuración de servidor
require_once "../vendor/econea/nusoap/src/nusoap.php";
require_once "../config/Database.php";

$namespace = "SelectProductSOAP";
$server = new soap_server();
$server->configureWSDL('SoapService', $namespace);


// Definición del tipo de salida (array de productos)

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
    'SelectProductService',
    array(),
    array('return' => 'tns:ProductArray'),
    $namespace,
    false,
    'rpc',
    'encoded',
    'Listar todos los productos no eliminados y de categorias activas'
);


// Implementación de la función

function SelectProductService() {
    global $pdo;

    if (!$pdo) {
        return array();
    }

    try {
        $sql = "SELECT p.producto_id, p.nombre, p.marca, c.nombre AS categoria,
                       p.precio, p.cantidad, p.descripcion
                FROM tb_producto p
                INNER JOIN tb_categoria c ON p.categoria_id = c.categoria_id
                WHERE p.deleted = 0 AND c.estado = 'Activo'";

        $stmt = $pdo->query($sql);
        $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $productos ?: array(); // Si no hay productos, retorna array vacío
    } catch (PDOException $e) {
        return array(); // En caso de error, devuelve array vacío
    }
}


// Procesamiento de la solicitud SOAP

$POST_DATA = file_get_contents("php://input");
$server->service($POST_DATA);
exit;
