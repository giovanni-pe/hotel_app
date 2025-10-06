<?php 
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_SESSION['username'])) {
        setcookie("activo", 1, time() + 3600);

        try {
            $id = htmlspecialchars($_POST['id'], ENT_QUOTES, 'UTF-8');
            $name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
            $description = htmlspecialchars($_POST['description'], ENT_QUOTES, 'UTF-8');
            $price = htmlspecialchars($_POST['price'], ENT_QUOTES, 'UTF-8');
            $category = htmlspecialchars($_POST['category'], ENT_QUOTES, 'UTF-8');
            $features = isset($_POST['features']) ? json_encode(json_decode($_POST['features']), JSON_UNESCAPED_UNICODE) : '[]';
            require_once __DIR__.'../../../models/model_service.php';
            require_once __DIR__.'/../base/ControllerManagementFiles.php';

            // Manejo de imagen si se sube una nueva
            $photo = '';
            if (isset($_FILES["photo"]["name"]) && $_FILES["photo"]["error"] == UPLOAD_ERR_OK) {
                $result = createDirectory('../../images/services/');
                $path = $result['status'] ? $result['path'] : exit(json_encode($result));
                $_fileName = uniqid() . '.png';
                $photo = uploadPhotoAll("photo", $_fileName, 'services');
            }

            // Crear instancia del modelo y actualizar servicio
            $service = new Service();
            $response = $service->updateService($id, $name, $description, $price, $category, $photo, $features, $status = 1);

            echo json_encode($response);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
        }
    } else {
        echo json_encode(['status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '']);
        http_response_code(403);
    }
} else {
    echo json_encode(['status' => false, 'auth' => false, 'msg' => 'SOLO SE PUEDE POST.', 'data' => '', 'tipo' => 'alert-danger']);
    http_response_code(405);
}
?>
