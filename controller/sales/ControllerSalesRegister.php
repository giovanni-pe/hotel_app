<?php 
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
   if (isset($_SESSION['username'])) {
     setcookie("activo", 1, time() + 3600);

     $json_data = json_decode($_POST["data"], true);

     $id_client  = isset($json_data["id_client"]) ? $json_data["id_client"] : null;
     $dni        = isset($json_data["dni"]) ? $json_data["dni"] : null;
     $first_name = isset($json_data["first_name"]) ? $json_data["first_name"] : null;
     $last_name  = isset($json_data["last_name"]) ? $json_data["last_name"] : null;
     $phone      = isset($json_data["phone"]) ? $json_data["phone"] : null;
     $sales = isset($json_data["sale"]) ? $json_data["sale"] : [];

    //valores predetenminados 
     $id_user= $_SESSION["iduser"];
     $description='Venta directo';
     $isPaid = 0; //INDICAR QUE LOS PRODUCTOS ESTAN PAGADOS
     $id_room=null;
      $status=1;
     date_default_timezone_set('America/Lima');
     $dateCurrent = new DateTime('now');
     $time=$dateCurrent->format('H:i:s');
      try {
       
        require_once __DIR__.'../../base/Controller_data.php';
           if (trim($dni) !== clean_input_characters($dni)) {
            $response = array('status' => false, 'auth' => false, 'msg' => 'Bad Request', 'data' => '');
           echo json_encode($response);
           return;
           }

                  //VERIFICAR CAJA IS oPEN
                  require_once __DIR__.'../../../models/model_cash.php';
          $cashbox = new Cash();
          $isOpenChash= $cashbox->checkCashboxState($id_user);
           if(is_null($isOpenChash) || $isOpenChash!= 'open') throw new Exception('Caja no esta aperturado.');

           //registrar cliente segun el caso require_once __DIR__.'../../../models  
           //SE REGISTRA SI EL CLIENTE ES NUEVO
           require_once __DIR__.'../../../models/model_client.php';
           $client = new Client();
          ///VERIFICAR ID PERTENECE AL UN CLIENTE EN LA BD CON ESE DNI
          if (!empty($id_client)) {
              $foundClienDni = $client->isClientIdForDNI($id_client);
              $id_client = is_null($foundClienDni) || $dni != $foundClienDni ? null : $id_client;
          }

        //SE REGISTRA SI EL CLIENTE ES NUEVO
         if (empty($id_client)) {
           $result =$client->registerClient($id, $name, $lastName, $dni, '', $phone, '', '', '', '', 1, '', '');
            $id_client = $result['status'] === true ? $result['id'] : exit(json_encode($result));

         }


          require_once __DIR__.'../../../models/model_sales.php';
          $sale = new Sales();
             $totalAmount = 0;
            if (empty($sales)) return;
           foreach ($sales as $item) {
            if($item['pendingP']==1) $isPaid=1;

           
            if(empty($item['id_sales'])){

            $response = $sale->registerSale($id_client, $id_room, $id_user, $item["id_product"] ?? null, null, $item["id_service"] ?? null, $item["amount"], $item["quantity"], $description,$item["pendingP"], $time, $photo='', $isPaid);
            }else{
            $response = $sale->updateSale($item['id_sales'], $id_client, $id_room, $id_user, $item["id_product"] ?? null, null, $item["id_service"] ?? null,$item["amount"], $item["quantity"], $description,$item["pendingP"], $time, $photo='', $item["isPaid"]);
            }
              $totalAmount += $item["amount"];
            
            }
            //actualizar taba ventas
            if($response['status']){
             $response =  $cashbox->updateSalesAmountRoom($id_user, $totalAmount);
              }

           echo json_encode($response);
        } catch (Exception $e) {

          echo json_encode(['status' => false, 'auth' => false, 'msg' => ' ' . $e->getMessage()]);

        }

} else {
    $response = array('status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '');
    echo json_encode($response);
    return;
}

}else {
   $response = array('status' => false,'auth' => false,'msg' => 'SOLO SE PUEDE POST.','data'=> '' ,'tipo'=>'alert-danger');
   echo json_encode($response);
}
//listo
?>