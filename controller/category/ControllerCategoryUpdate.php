<?php
session_start();
require_once __DIR__ . '../../../models/model_category.php';
require_once __DIR__ . '../../../models/model_category_service.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_SESSION['username'])) {
        setcookie("activo", 1, time() + 3600);

        $id = htmlspecialchars($_POST['id'], ENT_QUOTES, 'UTF-8');
        $name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
        $description = htmlspecialchars($_POST['description'], ENT_QUOTES, 'UTF-8');
        $services = htmlspecialchars($_POST['services'], ENT_QUOTES, 'UTF-8');
        $amount = htmlspecialchars($_POST['amount'], ENT_QUOTES, 'UTF-8');
        $isDeletePhoto = filter_var($_POST['isDeletePhoto'], FILTER_VALIDATE_BOOLEAN);

        $category = new Category();
        $photoCurrent = $category->photoCurrentCategory($id);
        if($isDeletePhoto === true){
         if ($photoCurrent && file_exists($photoCurrent)) unlink($photoCurrent);
         $photoCurrent='';
       }
        if (isset($_FILES["photo"]["name"]) && $_FILES["photo"]["error"] == UPLOAD_ERR_OK) {
            require_once __DIR__.'/../base/ControllerManagementFiles.php';
            $result = createDirectory('../../images/category/');
            $path = $result['status'] ? $result['path'] : exit(json_encode($result));
            $_fileName = uniqid() . '.png';
            $fullPat = uploadPhotoAll("photo",  $_fileName,'category');
        }

        $photo = (isset($fullPat) && $fullPat) ? $fullPat : $photoCurrent;

        $response = $category->Update_category($id, $name, $description, $photo,$amount, $status = 1);

       
            $r=   $category->deleteServicesByCategory($id);
             $Y=   $category->registerCategoryService($id, $services) ;
           

        /*$services = ($services == null || $services == '') ?  [] : explode("-",$services);

        if(count($services) > 0) {
            $response2 = $category_service->Register_category_service($id, $services);
        }*/
        echo json_encode($response);
    } else {
        $response = array('status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '');
        http_response_code(403);
        echo json_encode($response);
        return;
    }
} else {
    $response = array('status' => false, 'auth' => false, 'msg' => 'SOLO SE PUEDE POST.', 'data' => '', 'tipo' => 'alert-danger');
    http_response_code(405);
    echo json_encode($response);
}
