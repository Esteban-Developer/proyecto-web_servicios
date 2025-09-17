<?php

// UpdateProduct.php - Servicio SOAP

// Configuración de servidor
require_once "../vendor/econea/nusoap/src/nusoap.php";
require_once "../config/Database.php";

$namespace = "UpdateProductSOAP";
$server = new soap_server();
$server->configureWSDL('SoapService', $namespace);

// =========================================
// Definición de parámetros de entrada
// =========================================
$server->wsdl->addComplexType(
    'UpdateProduct',
    'complexType',
    'struct',
    'all',
    '',
    array(
        'producto_id' => array('name' => 'producto_id', 'type' => 'xsd:int'),
        'nombre'      => array('name' => 'nombre', 'type' => 'xsd:string'),
        'marca'       => array('name' => 'marca', 'type' => 'xsd:string'),
        'categoria_id'=> array('name' => 'categoria_id', 'type' => 'xsd:int'),
        'precio'      => array('name' => 'precio', 'type' => 'xsd:decimal'),
        'cantidad'    => array('name' => 'cantidad', 'type' => 'xsd:int'),
        'descripcion' => array('name' => 'descripcion', 'type' => 'xsd:string')
    )
);

// =========================================
// Registro del método en el servicio
// =========================================
$server->register(
    'UpdateProductService',
    array('data' => 'tns:UpdateProduct'),
    array('return' => 'xsd:string'),
    $namespace,
    false,
    'rpc',
    'encoded',
    'Actualizar un producto en la base de datos'
);


// Implementación de la función

function UpdateProductService($data) {
    global $pdo;

    if (!$pdo) {
        return "Error: Conexión a la base de datos no disponible.";
    }

    // --- Validación de campos requeridos ---
    $required = ['producto_id', 'nombre', 'marca', 'categoria_id', 'precio', 'cantidad', 'descripcion'];
    foreach ($required as $field) {
        if (!isset($data[$field]) || trim((string)$data[$field]) === '') {
            return "Error: El campo '$field' es obligatorio.";
        }
    }

    // --- Sanitización ---
    $data['nombre']      = trim($data['nombre']);
    $data['marca']       = trim($data['marca']);
    $data['descripcion'] = trim($data['descripcion']);

    // --- Validaciones específicas ---
    if (!filter_var($data['producto_id'], FILTER_VALIDATE_INT) || $data['producto_id'] <= 0) {
        return "Error: ID de producto invalido.";
    }

    if (strlen($data['nombre']) < 3 || strlen($data['nombre']) > 100) {
        return "Error: El nombre debe tener entre 3 y 100 caracteres.";
    }

    if (strlen($data['marca']) > 50) {
        return "Error: La marca no puede superar los 50 caracteres.";
    }

    if (strlen($data['descripcion']) > 500) {
        return "Error: La descripcion no puede superar los 500 caracteres.";
    }

    if (!is_numeric($data['precio']) || $data['precio'] <= 0) {
        return "Error: El precio debe ser un numero mayor que 0.";
    }

    if (!filter_var($data['categoria_id'], FILTER_VALIDATE_INT)) {
        return "Error: La categoría debe ser un numero entero.";
    }

    if (!filter_var($data['cantidad'], FILTER_VALIDATE_INT) || $data['cantidad'] < 0) {
        return "Error: La cantidad debe ser un numero entero mayor o igual a 0.";
    }

    // --- Verificar que la categoría exista y esté activa ---
    $stmt = $pdo->prepare("SELECT estado FROM tb_categoria WHERE categoria_id = :id");
    $stmt->bindParam(':id', $data['categoria_id'], PDO::PARAM_INT);
    $stmt->execute();
    $categoria = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$categoria) {
        return "Error: La categoria no existe.";
    }
    if ($categoria['estado'] !== 'Activo') {
        return "Error: La categoria esta inactiva.";
    }

    // --- Actualización en BD ---
    try {
        $stmt = $pdo->prepare("UPDATE tb_producto 
            SET nombre = :nombre, marca = :marca, categoria_id = :categoria_id,
                precio = :precio, cantidad = :cantidad, descripcion = :descripcion
            WHERE producto_id = :producto_id AND deleted = 0");

        $stmt->bindParam(':producto_id', $data['producto_id'], PDO::PARAM_INT);
        $stmt->bindParam(':nombre', $data['nombre']);
        $stmt->bindParam(':marca', $data['marca']);
        $stmt->bindParam(':categoria_id', $data['categoria_id'], PDO::PARAM_INT);
        $stmt->bindParam(':precio', $data['precio']);
        $stmt->bindParam(':cantidad', $data['cantidad'], PDO::PARAM_INT);
        $stmt->bindParam(':descripcion', $data['descripcion']);

        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return "Producto actualizado correctamente.";
        } else {
            return "Error: No se encontro el producto o no hubo cambios.";
        }
    } catch (PDOException $e) {
        // ⚠️ En producción conviene loguear y no mostrar el error real
        return "Error: No se pudo actualizar el producto.";
    }
}

// =========================================
// Procesamiento de la solicitud SOAP
// =========================================
$POST_DATA = file_get_contents("php://input");
$server->service($POST_DATA);
exit;
