<?php
// Configuración de servidor
require_once "../vendor/econea/nusoap/src/nusoap.php";
require_once "../config/Database.php";
$namespace = "DeleteUserSOAP";
$server = new soap_server();
$server->configureWSDL('SoapService', $namespace);

// Definición de parámetros de entrada
$server->wsdl->addComplexType(
    'DeleteUser',
    'complexType',
    'struct',
    'all',
    '',
    array(
        'user_id' => array('name' => 'user_id', 'type' => 'xsd:int')
    )
);

// Registrar el método
$server->register(
    'DeleteUserService',
    array('data' => 'tns:DeleteUser'),
    array('return' => 'xsd:string'),
    $namespace,
    false,
    'rpc',
    'encoded',
    'Eliminar un usuario'
);

// Función del servicio
function DeleteUserService($data) {
    global $pdo;

    if (!$pdo) {
        return "Error: Conexión a la BD no disponible.";
    }

    if (!isset($data['user_id'])) {
        return "Error: user_id es obligatorio para eliminar.";
    }

    try {
        $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = :user_id");
        $stmt->bindParam(':user_id', $data['user_id']);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return "Usuario eliminado correctamente.";
        } else {
            return "No se encontró el usuario con ese ID.";
        }
    } catch (PDOException $e) {
        return "Error en eliminación: " . $e->getMessage();
    }
}

// Procesar la solicitud SOAP
$POST_DATA = file_get_contents("php://input");
$server->service($POST_DATA);
exit();
?>
