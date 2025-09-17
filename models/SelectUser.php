<?php
require_once "../vendor/econea/nusoap/src/nusoap.php";
require_once "../config/Database.php";

$namespace = "SelectUserSOAP";
$server = new soap_server();
$server->configureWSDL('SoapService', $namespace);

// Tipo complejo para retornar usuario
$server->wsdl->addComplexType(
    'User',
    'complexType',
    'struct',
    'all',
    '',
    array(
        'user_id'     => array('name' => 'user_id', 'type' => 'xsd:int'),
        'user_name'   => array('name' => 'user_name', 'type' => 'xsd:string'),
        'lastname'    => array('name' => 'lastname', 'type' => 'xsd:string'),
        'doc_type_id' => array('name' => 'doc_type_id', 'type' => 'xsd:int'),
        'usu_correo'  => array('name' => 'usu_correo', 'type' => 'xsd:string'),
        'num_doc'     => array('name' => 'num_doc', 'type' => 'xsd:string'),
        'address'     => array('name' => 'address', 'type' => 'xsd:string'),
        'phone'       => array('name' => 'phone', 'type' => 'xsd:string'),
        'created_date'=> array('name' => 'created_date', 'type' => 'xsd:string')
    )
);

// Registrar método
$server->register(
    'SelectUserService',
    array('user_id' => 'xsd:int'),
    array('return' => 'tns:User'),
    $namespace,
    false,
    'rpc',
    'encoded',
    'Selecciona un usuario por su ID'
);

function SelectUserService($user_id) {
    global $pdo;

    if (!$pdo) {
        return array("user_id" => 0, "user_name" => "Error: Conexión no disponible");
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = :user_id LIMIT 1");
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            return $user;
        } else {
            return array("user_id" => 0, "user_name" => "Usuario no encontrado");
        }
    } catch (PDOException $e) {
        return array("user_id" => 0, "user_name" => "Error: " . $e->getMessage());
    }
}

$POST_DATA = file_get_contents("php://input");
$server->service($POST_DATA);
exit;
?>
