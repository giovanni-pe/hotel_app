<?php
require_once __DIR__.'/../../models/model_branch.php';
 $branch = new Branch();
try {
     $consulta =$branch->get_branch(1);
         http_response_code(200);

        if($consulta){
        echo json_encode($consulta);
          }else{
        echo '{
            "sEcho": 1,
            "iTotalRecords": "0",
            "iTotalDisplayRecords": "0",
            "aaData": []
           }';
         };
    
} catch (Exception $e) {
    http_response_code(500); 
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}
?>