<?php 
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
 if (isset($_SESSION['username'])) {
   setcookie("activo", 1, time() + 3600);

   require_once __DIR__.'../../../models/models_usuarios.php';
   $user = new Usuario();


   $date_init = isset($_POST['date_init'])? intval($_POST['date_init']) : '';
   $date_end = isset($_POST['date_end'])? intval($_POST['date_end']) : '';
   $draw = isset($_POST['draw']) ? intval($_POST['draw']) : 1;
   $start = isset($_POST['start']) ? intval($_POST['start']) : 0;
   $length = isset($_POST['length']) ? intval($_POST['length']) : 10;
   $search = isset($_POST['search']['value']) ? $_POST['search']['value'] : ''; 

   $users = $user->getUsersWithPagination($start, $length, $search, $date_init, $date_end);
   $totalUsers = $user->getTotalAll('users');

   $response = [
    'draw' => $draw,
    'recordsTotal' => $totalUsers,
    'recordsFiltered' => $totalUsers,
    'data' => $users,
  ];

  echo json_encode($response);

  
} else {
  $response = array('status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '');
  http_response_code(403);
  echo json_encode($response);
  return;
}

}else {
  $response = array('status' => false,'auth' => false,'msg' => 'SOLO SE PUEDE POST.','data'=> '' ,'tipo'=>'alert-danger');
  http_response_code(405);
  echo json_encode($response);
}
//listo
?>


