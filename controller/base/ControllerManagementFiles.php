<?php
function uploadPhotoAll($inputName, $name, $type, $tenant = null) {
    // Build the path based on whether $tenant has content
    if (!empty($tenant))  $path = '../../images/' . $tenant . '/'. (isset($type) ? $type . '/' : '');
     else  $path = '../../images/' . (isset($type) ? $type . '/' : '');

        $tempFileName = $_FILES[$inputName]['tmp_name'];

    try {
        if (!empty($tempFileName) && is_uploaded_file($tempFileName)) {
            $fileName = basename($_FILES[$inputName]['name']);
            
            // Generate new file name based on type without using underscore
            if ($type == 'user') {
                $fileName = $name . date('is') . '.' . pathinfo($fileName, PATHINFO_EXTENSION);
            } else {
                $fileName = $name . '.png' ;
            }
            
            $targetPath = $path . $fileName;

            // Delete all files with the same name prefix and specified extensions
            $extensions = ['png', 'jpg', 'jpeg', 'gif']; // Add more extensions as needed
            foreach ($extensions as $extension) {
                // Create a search pattern for files with the same prefix
                $filesWithSamePrefix = glob($path . $name . '*.' . $extension); // Removed underscore
                foreach ($filesWithSamePrefix as $file) {
                    unlink($file); // Delete the file
                }
                
                // Also check for the main file without an underscore
                if ($type !== 'user') {
                    $specificFile = glob($path . $name . '.' . $extension);
                    foreach ($specificFile as $file) {
                        unlink($file); // Delete the file
                    }
                }
            }

            // If the target file already exists, delete it
            if (file_exists($targetPath)) {
                unlink($targetPath);
            }

            // Move the uploaded file to the target path
            if (move_uploaded_file($tempFileName, $targetPath)) {
                return $targetPath; // Return the path of the uploaded file
            } else {
                throw new Exception('Could not move the file to the destination path.');
            }
        } else {
            throw new Exception('No file was uploaded or the file is invalid.');
        }
    } catch (Exception $e) {
        // Exception handling
        error_log($e->getMessage()); // Log the error message
        return null; // Return null if there was an error
    }
}



function createDirectory($path){
    if(is_dir($path))  return ['status'=>true,'path'=>$path,'msg'=>'Directory created successfully!'];

    try{
        if(mkdir($path,0777,true)){
            return ['status'=>true,'path'=>$path,'msg'=>'Directory created successfully!'];
        }else{
            throw new Exception('Failed to create directory.');
        }
    }catch(Exception $e){
        return ['status'=>false,'path'=>$path,'msg'=>'Error: '.$e->getMessage()];
    }
}


function uploadFilePFX($file, $path_base) {
    try {
        if (isset($file) && $file['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $file['tmp_name'];
            $fileName = $file['name'];
            $fileSize = $file['size'];
            $fileType = $file['type'];
            $fileNameCmps = pathinfo($fileName);
            $fileExtension = strtolower($fileNameCmps['extension']);
            $allowedfileExtensions = array('pfx');
            if (in_array($fileExtension, $allowedfileExtensions)) {

                $dest_path = $path_base.'/' . $fileName;
               
                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    return array( 'status' => true, 'message' => 'Archivo subido con éxito.', 'path' => $dest_path );
                } else {
                    throw new Exception('Error al mover el archivo a la carpeta de destino.');
                }
            } else {
                throw new Exception('Tipo de archivo no permitido. Solo se permiten archivos .pfx.');
            }
        } else {
            throw new Exception('No se ha enviado ningún archivo o hubo un error durante la subida.');
        }
    } catch (Exception $e) {
        return array( 'status' => false, 'error' => $e->getMessage());
    }
}


  function createOrGetCompanyDirectory($companyName, $base_path) {
        if (empty($companyName) || empty($base_path)) {
            throw new Exception("El nombre de la compañía y la ruta base no deben estar vacíos.");
        }
        $modified_name = strtolower(preg_replace('/[ .]+/', '_', trim($companyName)));
        $directory_path = rtrim($base_path, '/') . '/' . $modified_name;
        try {
            if (!file_exists($directory_path)) {
                if (!mkdir($directory_path, 0777, true)) {
                    throw new Exception("Error al crear el directorio: " . $directory_path);
                }
            }
            return ['status' => true, 'path' => $directory_path]; 
        } catch (Exception $e) {
            return ['status' => false, 'error' => "No se pudo crear el directorio: " . $e->getMessage()];
        }

    }


function deleteFile($path) {
    try {
        // Check if the file exists
        if (file_exists($path)) {
            // Attempt to delete the file
            if (unlink($path)) {
                return ['status' => true, 'message' => "File deleted successfully."];
            } else {
                throw new Exception("Unable to delete the file.");
            }
        } else {
            throw new Exception("The file does not exist.");
        }
    } catch (Exception $e) {
        // Return error message in the specified format
        return ['status' => false, 'error' => "Could not delete: " . $e->getMessage()];
    }
}




?>

