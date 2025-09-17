<?php


// Configuración de servidor
require_once "../vendor/econea/nusoap/src/nusoap.php";
require_once "../config/Database.php";

$namespace = "DeleteProductSOAP";
$server = new soap_server();
$server->configureWSDL('SoapService', $namespace);


// Definición de parámetros de entrada

$server->wsdl->addComplexType(
    'DeleteProduct',
    'complexType',
    'struct',
    'all',
    '',
    array(
        'producto_id' => array('name' => 'producto_id', 'type' => 'xsd:int')
    )
);


// Registro del método en el servicio

$server->register(
    'DeleteProductService',
    array('data' => 'tns:DeleteProduct'),
    array('return' => 'xsd:string'),
    $namespace,
    false,
    'rpc',
    'encoded',
    'Eliminar (soft delete) un producto en la base de datos'
);


// Implementación de la función

function DeleteProductService($data) {
    global $pdo;

    if (!$pdo) {
        return "Error: Conexión a la base de datos no disponible.";
    }

    if (!isset($data['producto_id']) || $data['producto_id'] <= 0) {
        return "Error: ID de producto inválido.";
    }

    try {
        // Verificar si el producto existe y no está eliminado
        $stmt = $pdo->prepare("SELECT producto_id FROM tb_producto WHERE producto_id = :id AND deleted = 0");
        $stmt->bindParam(':id', $data['producto_id']);
        $stmt->execute();

        if (!$stmt->fetch()) {
            return "Error: El producto no existe o ya esta eliminado.";
        }

        // Soft delete
        $stmt = $pdo->prepare("UPDATE tb_producto SET deleted = 1 WHERE producto_id = :id");
        $stmt->bindParam(':id', $data['producto_id']);
        $stmt->execute();

        return "Producto eliminado correctamente.";
    } catch (PDOException $e) {
        return "Error en BD: " . $e->getMessage();
    }
}


// Procesamiento de la solicitud SOAP

$POST_DATA = file_get_contents("php://input");
$server->service($POST_DATA);
exit;
