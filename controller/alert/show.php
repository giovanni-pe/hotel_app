<?php
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_SESSION['username'])) {
        setcookie("activo", 1, time() + 3600);
        try {
          
            require_once '../../models/model/model_TimeZoneConfig.php';
            TimeZoneConfig::setTimeZone();
            $currentDate = date("Y-m-d H:i:s");
            $_isShow = isset($_GET['isShow']) ? filter_var(trim($_GET['isShow']), FILTER_VALIDATE_BOOLEAN) : false;
            $exit = isset($_GET['exit']) ? filter_var(trim($_GET['exit']), FILTER_VALIDATE_BOOLEAN) : false;

            $id_user = $_SESSION['iduser'];
            $role_id = $_SESSION["role_id"] ;
            $isShow =0;
            require_once __DIR__.'../../../models/models_usuarios.php';
            $user = new Usuario();

            if(!$_isShow){
                $result = $user->chnageIshowNotification($id_user ,$isShow);
                echo json_encode(['status' => true, 'isShow' =>0 ,'data' =>null,'msg' => $result['msg']]);
                return;
            }

            require_once __DIR__.'../../../models/model_alert.php';
            $alert = new Notification();
            $result = $alert->getNotificationByRangeDateAndRolId($currentDate, $role_id);
           
            $notification = $result['status'] ==true ? $result['data']: null;
            if (!empty($notification)){
                
                if (intval($notification[0]['isShow']) == 1){

                    if($exit){
                        $result = $user->chnageIshowNotification($id_user ,1);
                       echo json_encode(['status' => true, 'isShow' =>0 ,'data' =>null,'msg' => $result['msg']]);
                      return; 
                    }
                   
                   $resultado = $user->ShowUser($id_user);
                   $usuario = $resultado['status'] ==true ? $resultado['data']: null;

                   if(!empty($usuario)){
                        if(intval($usuario['isShow'])==1){
                            $hhhh= intval($usuario['isShow']);

                            $isShow  = intval($usuario['isShow']);

                        } 
                        
                   }

                }
            }

            echo json_encode(['status' => true,'msg'=>$result['msg'], 'isShow' =>$isShow ,'data' => !empty($notification) ? $notification[0] : null] );
        } catch (Exception $e) {
            echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
        }
    } else {
        echo json_encode(['status' => false, 'msg' => 'No Autorizado']);
    }
} else {
    echo json_encode(['status' => false, 'msg' => 'Invalid request method.']);
}
?>
