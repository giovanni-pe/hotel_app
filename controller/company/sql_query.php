<?php 
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_SESSION['username'])) {
        setcookie("activo", 1, time() + 3600);
        require_once __DIR__.'../../../models/model_company.php';
        $companny = new Company();
        $query = !empty($_POST['query']) ? trim($_POST['query']) : null;
        if ($query === null) {
            $response = array('status' => false, 'auth' => true, 'msg' => 'Consulta no válida: el query está vacío.', 'data' => '');
            echo json_encode($response);
            return;
        }
        try {
            $result = $companny->executeSqlQuery($query);
            echo json_encode($result);
        } catch (Exception $e) {
            $response = array('status' => false, 'auth' => true, 'msg' => 'Error al ejecutar la consulta: ' . $e->getMessage(), 'data' => '');
            echo json_encode($response);
        }

    } else {
        $response = array('status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '');
        echo json_encode($response);
        return;
    }
} else {
    $response = array('status' => false, 'auth' => false, 'msg' => 'SOLO SE PUEDE POST.', 'data' => '', 'tipo' => 'alert-danger');
    echo json_encode($response);
}
?>

