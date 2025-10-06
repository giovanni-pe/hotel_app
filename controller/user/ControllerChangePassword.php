<?php
session_start();
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_SESSION['username'])){
    setcookie("activo",1,time()+3600);
    $currentPassword = isset($_POST['currentpass']) ? $_POST['currentpass'] : null;
    $newPassword = $_POST['newpass'] ?? null;
    $userId = !empty($_POST['userId']) ? $_POST['userId'] : ($_SESSION['iduser'] ?? null);

    $typeUser = !empty($_POST['typeChange']) ? $_POST['typeChange'] : 1;

    if($userId === null){
        echo json_encode(['status'=>false,'auth'=>true,'msg'=>'Usuario no definido.','data'=>'']);
        return;
    }
    require_once __DIR__.'../../../models/models_usuarios.php';
    $user = new Usuario();

    if($currentPassword !== null){
        if(!$user->VerifyUserPassword($userId, $currentPassword)){
            echo json_encode(['status'=>false,'auth'=>true,'msg'=>'La contraseña actual es incorrecta.','data'=>'']);
            return;
        }
        if(!$user->IsNewPasswordValid($userId, $currentPassword, $newPassword)){
            echo json_encode(['status'=>false,'auth'=>true,'msg'=>'La contraseña ya ha sido utilizada.','data'=>'']);
            return;
        }
    }
    // Si no hay contraseña actual, no se valida si la nueva es igual a la actual
    $response = $user->ChangeUserPassword($userId, $newPassword);
    if( $typeUser==2) session_destroy();

    echo json_encode($response);
}else{
    http_response_code($_SERVER['REQUEST_METHOD']=='POST'?403:405);
    echo json_encode($_SERVER['REQUEST_METHOD']=='POST'?
        ['status'=>false,'auth'=>false,'msg'=>'No Autorizado','data'=>'']:
        ['status'=>false,'auth'=>false,'msg'=>'SOLO SE PUEDE POST.','data'=>'','tipo'=>'alert-danger']);
}
?>
