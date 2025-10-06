<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
	if (isset($_SESSION['username'])) {
		setcookie("activo", 1, time() + 3600);

		$params = isset($_GET['params']) ? $_GET['params'] : null;

		$params = json_decode($params, true);



		$date_init = isset($params['date_init']) ? $params['date_init'] : null;
		$date_end = isset($params['date_end']) ? $params['date_end'] : null;
		$search = isset($params['search']) ? $params['search'] : null;
		require_once __DIR__ . '../../../models/model_sales.php';
		$sales = new Sales();
		$response = $sales->getSales($date_init, $date_end, $search);

		if ($response) {
			echo json_encode($response);
		} else {
			echo '{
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
