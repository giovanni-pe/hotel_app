<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_SESSION['username'])) {
        setcookie("activo", 1, time() + 3600);

        try {
            $input = $_POST;

            $requiredFields = ['iddoc', 'dni_ruc', 'names', 'address', 'country_code', 'ubigeo'];
            $missingFields = [];

            foreach ($requiredFields as $field) {
                if (empty($input[$field])) {
                    $missingFields[] = $field;
                }
            }

            if (!empty($missingFields)) {
                http_response_code(400);
                echo json_encode([
                    'status' => false,
                    'message' => 'Datos incompletos. Faltan los siguientes campos: ' . implode(', ', $missingFields)
                ]);
                exit;
            }

            if (!preg_match('/^[0-9]{8,15}$/', $input['dni_ruc'])) {
                http_response_code(400);
                echo json_encode(['status' => false, 'message' => 'El número de documento (DNI/RUC) no es válido.']);
                exit;
            }

            /*if (!preg_match('/^[A-Z]{2}$/', $input['country_code'])) {
                http_response_code(400);
                echo json_encode(['status' => false, 'message' => 'El código de país no es válido. Debe tener 2 letras mayúsculas.']);
                exit;
            }*/

           /* if (!preg_match('/^[0-9]{6}$/', $input['ubigeo'])) {
                http_response_code(400);
                echo json_encode(['status' => false, 'message' => 'El código de ubigeo no es válido. Debe contener 6 dígitos.']);
                exit;
            }*/

            require_once __DIR__ . '../../../models/model_provider.php';

            $provider = new Provider();
            if(!empty($input['id'])){
                $response=   $provider->updateProvider($input['id'],$input);
            }else{
                $response = $provider->saveProvider($input);
            }

           

            if ($response['status']) {
                http_response_code(200);
            } else {
                http_response_code(500);
            }

            echo json_encode($response);

        } catch (PDOException $pdoEx) {
            http_response_code(500);
            echo json_encode(['status' => false, 'message' => 'Error de base de datos: ' . $pdoEx->getMessage()]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['status' => false, 'message' => 'Error del servidor: ' . $e->getMessage()]);
        }
    } else {
        http_response_code(403);
        echo json_encode(['status' => false, 'message' => 'No autorizado. Por favor inicie sesión.']);
    }
} else {
    http_response_code(405);
    echo json_encode(['status' => false, 'message' => 'Método no permitido. Use una solicitud POST.']);
}
