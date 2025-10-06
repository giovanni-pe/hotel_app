<?php
header("Cache-Control: no-cache, must-revalidate");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = isset($_GET['id']) ? trim($_GET['id']) : '';
    $startDate = isset($_GET['startDate']) ? trim($_GET['startDate']) : '';
    $endDate = isset($_GET['endDate']) ? trim($_GET['endDate']) : '';
    $roleId = isset($_GET['roleId']) ? trim($_GET['roleId']) : '';

    try {
        require_once __DIR__.'../../../models/model_alert.php';
        $alert = new Notification();
        $response = $alert->get_notifications($id, $startDate, $endDate, $roleId);

        echo json_encode($response);
        
    } catch (Exception $e) {
        echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
    }

} else {
    // Handle non-GET requests
    echo json_encode(['status' => false, 'msg' => 'Invalid request method.']);
}
?>
