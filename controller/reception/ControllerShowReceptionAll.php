<?php 
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
 if (isset($_SESSION['username'])) {
   setcookie("activo", 1, time() + 3600);
        
         $status = htmlspecialchars($_GET['status'],ENT_QUOTES,'UTF-8');
           $search = (!empty($_GET['search'])) ? $_GET['search'] : '';
           $page = (!empty($_GET['page'])) ? $_GET['page'] : 1;
           $xpage = (!empty($_GET['xpage'])) ? $_GET['xpage'] : 10;
           $startDate = (!empty($_GET['startDate'])) ? $_GET['startDate'] : '';
           $endDate = (!empty($_GET['endDate'])) ? $_GET['endDate'] : '';
            $state = (!empty($_GET['state'])) ? $_GET['state'] : '';
           $levelId = (isset($_GET['levelId']) && !empty($_GET['levelId'])) ? $_GET['levelId'] : '';

          $start = (!empty($_GET['search']) || !empty($_GET['state'])) ? 0 : (($page - 1) * $xpage);


         try{

         require_once __DIR__.'../../../models/model_receptions.php';
         $recepcion = new Recepcion();
         $response = $recepcion->showRecepcionAll($status,$search,$page,$xpage,$start,$startDate,$endDate,$state,  $levelId);
         $response['total']=$recepcion->getTotalReceptions($status, $search, $startDate,$endDate,$state,  $levelId );



         } catch (Exception $e) {

          echo json_encode(['status' => false, 'auth' => false, 'msg' => 'Error al insertar en la base de datos: ' . $e->getMessage()]);
          exit;

        }
         echo json_encode($response);
       } else {
        $response = array('status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '');
        http_response_code(403);
        echo json_encode($response);
        return;
      }

    }else {
     $response = array('status' => false,'auth' => false,'msg' => 'SOLO SE PUEDE POST.','data'=> '' ,'tipo'=>'alert-danger');
     http_response_code(405);
     echo json_encode($response);
   }
//listo
   ?>