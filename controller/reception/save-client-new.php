<?php
header('Content-Type: application/json');
require_once __DIR__ . '../../../models/model_client.php';
try {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (empty($data['dni']))   throw new Exception("El campo DNI es obligatorio.");
    if (empty($data['first_name']))   throw new Exception("El campo Nombre es obligatorio.");
    //if (empty($data['last_name']))   throw new Exception("El campo Apellido es obligatorio.");
    $adres = isset($data['address']) && !empty($data['address']) ? $data['address'] : "S/A";

    //||||||| ESPECIAL 

    $birthDate = isset($data['birthDate']) && !empty($data['birthDate']) ? $data['birthDate'] : null;
    $nationality = isset($data['nationality']) && !empty($data['nationality']) ? $data['nationality'] : null;


    $client = new Client();

    $result = $client->registerClient('', $data['first_name'], $data['last_name'], $data['dni'], '', $data['phone'], 'REN', '', '', $data['mail'], 1, '', $adres,true, $birthDate, $nationality);

    $id_client = $result['status'] === true ? $result['id'] : throw new Exception($result['msg']);
    $_client = $client->showClient($id_client);
    $result['client'] = $_client['data'];

    echo json_encode($result);
} catch (Exception $e) {
    // Manejo de errores
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}
