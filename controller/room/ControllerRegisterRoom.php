<?php
header("Content-Type: application/json");
$uploadedImages = [];
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_SESSION['username'])) {
        setcookie("activo", 1, time() + 3600);
        try {
         
          if (isset($_POST['rooms'])) {
              $data = json_decode($_POST['rooms'], true); // Decodificar el JSON
              if (is_array($data)) {
                $id = !empty($data['id']) ? $data['id'] : '';
                $name = !empty($data['name']) ? $data['name'] : '';
                $number = !empty($data['number']) ? $data['number'] : '';
                $price = !empty($data['price']) ? $data['price'] : '';
                $detail = !empty($data['detail']) ? $data['detail'] : '';
                $state = !empty($data['state']) ? $data['state'] : '';
                $floor = !empty($data['floor']) ? $data['floor'] : '';
                $status = !empty($data['status']) ? $data['status'] : '';
                $id_level = !empty($data['id_level']) ? $data['id_level'] : '';
                $id_category = !empty($data['id_category']) ? $data['id_category'] : '';


                  if (empty($data['name'])) throw new Exception("El nombre es obligatorio.");
                  if (empty($data['number'])) throw new Exception("El Número es obligatorio.");
                  if (empty($data['price'])) throw new Exception("La Precio es obligatoria.");
                  if (empty($data['id_category'])) throw new Exception("La categoria es obligatoria.");
              }
          }

        if (isset($_POST['data'])) {
            $data = json_decode($_POST['data'], true);
            $path = "../../images/rooms/"; 

            foreach ($data as $item) {
                $name_ = !empty($item['name']) ? $item['name'] : '';
                $select = !empty($item['select']) ? $item['select'] : false;
                $base64Image = !empty($item['image']) ? $item['image'] : '';
                $remove = !empty($item['remove']) ? $item['remove'] : false;
                $id_ = isset($item['id']) && is_numeric($item['id']) ? (int)$item['id'] : null;
                if (empty($name_)) throw new Exception("El nombre del imagen no debe ser nulo.");
                // Eliminar imagen si es necesario
                  if ($remove && $id_ !== null) {
                    $filePath =  $name_;
                
                    try {
                        // Verificar si el archivo existe antes de intentar eliminarlo
                        if (file_exists($filePath)) {
                            // Intentar eliminar el archivo
                            if (!unlink($filePath)) {
                                throw new Exception("No se pudo eliminar el archivo: $filePath");
                            }
                        } else {
                           // throw new Exception("El archivo no existe: $filePath");
                        }
                    } catch (Exception $e) {
                        throw new Exception($e->getMessage());
                    }
                    continue; 
                }
              
                $imageEntry = ['path' =>'', 'select' => $select, 'remove' => $remove];
                if (!empty($base64Image)) {
                    list(, $base64Data) = explode(',', $base64Image);
                    $imageData = base64_decode($base64Data);
                    $fileName = uniqid() . '.png';
                    file_put_contents($path . $fileName, $imageData);
                    // Actualizar la ruta con el nuevo archivo
                    $imageEntry['path'] = $path . $fileName;
                }else{
                  
                    $imageEntry['path'] = $item['name'];
            
                }
                $uploadedImages[] = $imageEntry;
            }

            // Verificar si hay algún elemento con 'select' => true
              if (!array_filter($uploadedImages, fn($image) => !empty($image['select']) && $image['select'] === true)) {
                // Si no hay ninguno, establecer 'select' => true en la primera posición
                if (!empty($uploadedImages)) {
                    $uploadedImages[0]['select'] = true;
                }
              }
              ////

            $phots = json_encode($uploadedImages);
            try {
                require_once __DIR__ . '../../../models/model_room.php';
                $room = new Room();
                if(empty($id)){
                  $response = $room->Register_room($id, $name, $number, $price, $detail, $state, $phots, $floor, $status, $id_level, $id_category);
                }else{
                  $response =$room->Update_room($id, $name, $number, $price, $detail, $state, $phots, $floor, $status, $id_level, $id_category);
                }
               
                echo json_encode($response);
            } catch (Exception $e) {
                $response = ['status' => false, 'auth' => false, 'msg' => 'Excepción: ' . $e->getMessage(), 'data' => ''];
                echo json_encode($response);
            }
        } else {
            $response = ['status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => ''];
            http_response_code(403);
            echo json_encode($response);
            return;
        }
        } catch (Exception $e) {
         http_response_code($e->getCode() ?: 500);
            echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
      }
    } else {
        $response = ['status' => false, 'auth' => false, 'msg' => 'SOLO SE PUEDE POST.', 'data' => '', 'tipo' => 'alert-danger'];
        http_response_code(405);
        echo json_encode($response);
    }
}
?>
       

