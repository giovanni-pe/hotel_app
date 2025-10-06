<?php 
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
	if (isset($_SESSION['username'])) {
		setcookie("activo", 1, time() + 3600);
		$document_type_id = isset($_GET['params']['document_type_id']) ? (int)$_GET['params']['document_type_id'] : null;

		if ($document_type_id === null) {
			$response = array('status' => false, 'auth' => true, 'msg' => 'El parámetro document_type_id es requerido', 'data' => '');
			http_response_code(400); 
			echo json_encode($response);
			return;
		}
		require_once __DIR__ . '../../../models/model_serie.php';
		$series = new Series();


		$response = $series->getSeriesAndNextCorrelativeByDocumentType($document_type_id);

		if ($response) {
			echo json_encode($response);
		} else {
			echo json_encode(array(
				"status" => false,
				"auth" => true,
				"msg" => "No se encontraron resultados",
				"data" => []
			));
		}
	} else {
		$response = array('status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '');
		http_response_code(403);
		echo json_encode($response);
		return;
	}
} else {
	$response = array('status' => false, 'auth' => false, 'msg' => 'SOLO SE PERMITE EL MÉTODO GET.', 'data' => '', 'tipo' => 'alert-danger');
	http_response_code(405); 
	echo json_encode($response);
}
?>
