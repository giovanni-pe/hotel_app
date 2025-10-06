<?php
header("Cache-Control: no-cache, must-revalidate");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    

    $id = isset($_GET['id']) ? trim($_GET['id']) : '';

    try {
        require_once __DIR__.'../../../models/model_alert.php';
        $alert = new Notification();
        $response = $alert->delete_notifications($id);

        echo json_encode($response);
        
    } catch (Exception $e) {
        echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
    }

} else {
    echo json_encode(['status' => false, 'msg' => 'Invalid request method.']);
}
?>