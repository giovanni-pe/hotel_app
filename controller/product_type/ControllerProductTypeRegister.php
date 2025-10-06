<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_SESSION['username'])) {
        setcookie("activo", 1, time() + 3600);
        try {
            $id = htmlspecialchars($_POST['id'], ENT_QUOTES, 'UTF-8');
            $class_id = htmlspecialchars($_POST['id_product_class'], ENT_QUOTES, 'UTF-8');
            $name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
            $description = htmlspecialchars($_POST['description'], ENT_QUOTES, 'UTF-8');
            $satatus = htmlspecialchars($_POST['satatus'], ENT_QUOTES, 'UTF-8');

            require_once __DIR__ . '/../base/Controller_data.php';

            if (trim($name) !== clean_input_characters($name)) {
                $response = array('status' => false, 'auth' => false, 'msg' => 'Bad Request', 'data' => '');
                echo json_encode($response);
                return;
            }

            require_once __DIR__ . '../../../models/model_product_type.php';

            $productType = new ProductType();
            $response = $productType->registerProductType($id, $class_id, $name, $description, $satatus);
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