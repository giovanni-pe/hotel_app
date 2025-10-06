<?php
session_start();
require_once __DIR__.'/../base/ControllerManagementFiles.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_SESSION['username'])) {
        setcookie("activo", 1, time() + 3600);
        try {
            $id = htmlspecialchars($_POST['id'], ENT_QUOTES, 'UTF-8');
            $name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
            $description = htmlspecialchars($_POST['description'], ENT_QUOTES, 'UTF-8');
            $services = htmlspecialchars($_POST['services'],ENT_QUOTES,'UTF-8');
            $amount = htmlspecialchars($_POST['amount'], ENT_QUOTES, 'UTF-8');
            require_once __DIR__ . '/../base/Controller_data.php';

            if (trim($name) !== clean_input_characters($name)) {
                $response = array('status' => false, 'auth' => false, 'msg' => 'Bad Request', 'data' => '');
                echo json_encode($response);
                return;
            }


            if (isset($_FILES["photo"]["name"]) && $_FILES["photo"]["error"] == UPLOAD_ERR_OK) {
                $result = createDirectory('../../images/category/');
                $path = $result['status'] ? $result['path'] : exit(json_encode($result));
                $_fileName = uniqid() . '.png';
                $fullPhat= uploadPhotoAll("photo",  $_fileName ,'category');
            }

            $photo = (isset($fullPhat) && $fullPhat) ? $fullPhat : '';
            require_once __DIR__ . '../../../models/model_category.php';
            require_once __DIR__ . '../../../models/model_category_service.php';

            $category = new Category();
            $category_service = new CategoryService();
            $response = $category->Register_category($id, $name, $description,$amount, $photo, $status = 1);

            $id_category = $response['data'];
            if(!empty($services)) {
             $r=   $category->deleteServicesByCategory($id_category);
              $Y=   $category->registerCategoryService($id_category, $services) ;
            }
            echo json_encode($response);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
        }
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