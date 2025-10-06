<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' || $_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_SESSION['username'])) {
        setcookie("activo", 1, time() + 3600);
        //echo $_POST['start'];
         // Parámetros de DataTables
        $start = isset($_POST['start']) ? intval($_POST['start']) : 0;
        $length = isset($_POST['length']) ? intval($_POST['length']) : 1000;
        $draw = isset($_POST['draw']) ? intval($_POST['draw']) : 1;

         // Parámetros de búsqueda
        $search = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';

         // Parámetros de ordenamiento
        $orderColumn = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0;
        $orderDir = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'ASC';

        require_once __DIR__ . '../../../models/model_service.php';

        $service = new Service();
        $consulta = $service->getAllServices($start, $length, $draw, $search);

        if ($consulta) {
            echo json_encode($consulta);
        } else {
            echo
            '{
                "sEcho": 1,
                "iTotalRecords": "0",
                "iTotalDisplayRecords": "0",
                "aaData": []
            }';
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
