<?php
require_once __DIR__.'../../../bd/config/tenants.php';
if (!file_exists(__DIR__ . '/../base/Controller_data.php'))  die('Controller_data.php no encontrado.');
if (!file_exists(__DIR__ . '/../../models/models_usuarios.php'))   die('models_usuarios.php no encontrado.');
try{
require_once __DIR__ . '/../base/Controller_data.php';
require_once __DIR__ . '/../../models/models_usuarios.php';
$json = file_get_contents('php://input');
$data = json_decode($json, true);
if (json_last_error() !== JSON_ERROR_NONE)  throw new Exception("Error al decodificar JSON", 400);
// Acceder a los datos
$username = trim($data['user'] ?? null);
$password = trim($data['password'] ?? null);

$min = 3;
$max = 32;
if (strlen($username) >= $min && strlen($username) <= $max) {

    if (trim($username) !== clean_input_characters($username)) {
        $response = array('status' => false, 'auth' => false, 'msg' => 'Solicitud incorrecta', 'tipo' => 'alert-danger');
        echo json_encode($response);
        return;
    }
    $user = new Usuario();

    if ($user->IsUsernameExists($username)) {
        $result = $user->AuthenticateUser($username, $password);

        if ($result['status']) {
            $user_ = $result['data'];
         
            if ($user_['status'] == 1) {
                session_start();
                $_SESSION["iduser"] = $user_['iduser'];
                $_SESSION["username"] = $username;
                $_SESSION["role_id"] = $user_['role_id'];
                $_SESSION["namerole"] = $user_['namerole'];
                $_SESSION["photo"] = $user_['photo'];
                $_SESSION['access'] = $user->AccesAuthorized($user_['role_id']);
                $cashBD = $user->getCashboxByIdIsOpen($user_['iduser']);
                 $_SESSION['CASHBOX_ID'] =!empty($cashBD['data']) ?   $cashBD['data']['cashboxId'] : null;
                setcookie("activo", 1, time() + 3600);

                $tenantId = $user_['tenant_id'];
                $company = $user->getCompanyById($tenantId);
                $company =  $company['data'] ?? null;

                $response = array('status' => true, 'auth' => true, 'msg' => '¡Bienvenido ' . $user_['name'] . '!', 'tipo' => 'alert-success','company'=>$company);
                echo json_encode($response, JSON_UNESCAPED_UNICODE);
                exit;
            } else {
                $response = array('status' => false, 'auth' => false, 'msg' => 'La cuenta del usuario ' . $user_['username'] . ' está inactiva.', 'data' => '', 'tipo' => 'alert-info');
                echo json_encode($response, JSON_UNESCAPED_UNICODE);
            }
        } else {
            $response = array('status' => false, 'auth' => false, 'msg' => $result['msg'], 'tipo' => 'alert-danger');
            echo json_encode($response, JSON_UNESCAPED_UNICODE);
        }
    } else {
        $response = array('status' => false, 'auth' => false, 'msg' => 'El usuario ingresado no existe.', 'tipo' => 'alert-danger');
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
    }
} else {
    $response = array('status' => false, 'auth' => false, 'msg' => 'El nombre de usuario debe tener entre ' . $min . ' y ' . $max . ' caracteres.', 'tipo' => 'alert-danger');
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
}
} catch (Exception $e) {
    http_response_code($e->getCode() ?: 500);
    echo json_encode(['status' => false, 'auth' => false, 'msg' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
    exit(); 
}
//listo
?>
