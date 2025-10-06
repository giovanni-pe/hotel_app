
<?php
    require_once __DIR__.'../../base/Controller_data.php';
    require_once __DIR__.'../../../models/models_usuarios.php';
try {
  
        $id = htmlspecialchars($_POST['id'], ENT_QUOTES, 'UTF-8');
        $name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
        $lastname = htmlspecialchars($_POST['lastname'], ENT_QUOTES, 'UTF-8');
        $username = htmlspecialchars($_POST['username'], ENT_QUOTES, 'UTF-8');
        $role_id = htmlspecialchars($_POST['role_id'], ENT_QUOTES, 'UTF-8');
        $company_id = htmlspecialchars($_POST['company_id'], ENT_QUOTES, 'UTF-8');
        $branchId = htmlspecialchars($_POST['branchId'], ENT_QUOTES, 'UTF-8');
        $whatsapp = htmlspecialchars($_POST['whatsapp'], ENT_QUOTES, 'UTF-8');
        $password = htmlspecialchars($_POST['passwordfirst'], ENT_QUOTES, 'UTF-8');
        $isDeletPhoto = filter_var($_POST['isDeletPhoto'], FILTER_VALIDATE_BOOLEAN);
     
        if (empty($name)) throw new Exception('El nombre es obligatorio.');
        if (empty($lastname)) throw new Exception('El apellido es obligatorio.');
        if (empty($username)) throw new Exception('El nombre de usuario es obligatorio.');
        if (empty($role_id)) throw new Exception('El ID de rol es obligatorio.');
        if (empty($company_id)) throw new Exception('El ID de la empresa es obligatorio.');
        if (empty($branchId)) throw new Exception('El ID de la sucursal es obligatorio.');
        if(empty($id)){
           if (empty($password)) throw new Exception('La Contraseña es obligatorio.'); $password = password_hash($_POST['passwordfirst'],PASSWORD_ARGON2I,['cost'=>10]);
            }
         
     

        if (isset($_FILES["photo"]["name"]) && $_FILES["photo"]["error"] == UPLOAD_ERR_OK) {
            $result = uploadImage('user', $_FILES['photo'],"../../images/");
            $ullPhat = $result['status']===true ? $result['fullPath'] :throw new Exception($result['msg']);
            // $fileName= uploadPhotoAll("photo", $username,'user');
           }

       
        if (trim( $username ) !== clean_input_characters( $username )) throw new Exception('El usuario tiene caracteres no aceptados.');
       
        $user = new Usuario();

        if (empty($id)) {
            $photo = (isset($ullPhat) && $ullPhat) ? $ullPhat : '';
            $response =$user->RegisterUser( $name,$lastname,$username,$role_id,$photo,$company_id,$branchId,$password,$whatsapp);
         
        }else{
            $photoCurrent = $user->photoCurrentUser($id);
            $photo = (isset($fileName) && $fileName) ? $fileName : $photoCurrent; 
                 if ($isDeletPhoto == true && !(isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK)) {
                    deleteFile($photo);
                    $photo = ''; 
                }
             $response =$user->UpdateUser($id,$name,$lastname,$username,$role_id,$photo,$company_id,$branchId,$password,$whatsapp);
        }

       
        echo json_encode($response);
   
} catch (Exception $e) {
    http_response_code(500); 
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}

function uploadImage($directName, $image,$phatBase) {
    try {
        // Verificar que se haya recibido una imagen
        if (!isset($image["name"]) || $image["error"] !== UPLOAD_ERR_OK)   throw new Exception("Error al cargar la imagen.");
        
        $uploadDirectory =  $phatBase . $directName; // La URL proporcionada (ajustar según sea necesario)
        if (!is_dir($uploadDirectory)) {
            if (!mkdir($uploadDirectory, 0777, true))  throw new Exception("Error al crear el directorio: $uploadDirectory");
            
        }
        // Verificar si el archivo cargado es una imagen válida
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif']; // Tipos de archivo permitidos
        $fileMimeType = mime_content_type($image["tmp_name"]);
        if (!in_array($fileMimeType, $allowedMimeTypes))  throw new Exception("El archivo no es una imagen válida.");
        // Generar un nombre único para el archivo
        $_fileName = uniqid() . '.' . pathinfo($image["name"], PATHINFO_EXTENSION);
        // Establecer la ruta completa del archivo
        $fullPath = $uploadDirectory . '/' . $_fileName;
        // Mover el archivo cargado al directorio de destino
        if (!move_uploaded_file($image["tmp_name"], $fullPath))   throw new Exception("Error al mover el archivo cargado.");
        // Retornar la ruta completa del archivo subido
       
        return ['status' => true,'fullPath'=>$fullPath, 'msg' =>'El archio se a subido corectamente'];
    } catch (Exception $e) {
        // Capturar cualquier error y devolver el mensaje
        return ['status' => false,'fullPath'=>'', 'msg' => $e->getMessage()];
    }
  }
?>



