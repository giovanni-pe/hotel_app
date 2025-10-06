<?php

function uploadPhotoAll($inputName, $name, $type, $tenant = null) {
    // Validar parámetros de entrada
    if (empty($inputName) || empty($name) || empty($type)) {
        //throw new Exception('Parámetros requeridos están vacíos');
        return array( 'status' => false, 'error' => 'Parámetros requeridos están vacíos');
    }

    // Validar que el archivo fue enviado
    if (!isset($_FILES[$inputName])) {
        throw new Exception('No se encontró el archivo en la petición');
        return array( 'status' => false, 'error' => 'Parámetros requeridos están vacíos');
    }

    // Construir path base con más seguridad
    $basePath = dirname(dirname(__FILE__)) . '/images/';
    $path = empty($tenant) ? $basePath : $basePath . $tenant . '/';
    $path .= $type . '/';

    // Validar y crear directorio si no existe
    if (!is_dir($path)) {
        if (!mkdir($path, 0777, true)) {
            //throw new Exception('No se pudo crear el directorio');
            return array( 'status' => false, 'error' => 'No se pudo crear el directorio');
        }
    }

    // Validar tipo de archivo
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $fileType = $_FILES[$inputName]['type'];
    if (!in_array($fileType, $allowedTypes)) {
        //throw new Exception('Tipo de archivo no permitido');
        return array( 'status' => false, 'error' => 'Tipo de archivo no permitido');
    }

    // Proceso de subida más seguro
    try {
        $tempFileName = $_FILES[$inputName]['tmp_name'];
        if (!is_uploaded_file($tempFileName)) {
            throw new Exception('Archivo inválido o no subido correctamente');
        }

        // Generar nombre de archivo seguro
        $extension = $type == 'user' ?
            pathinfo($_FILES[$inputName]['name'], PATHINFO_EXTENSION) :
            'png';
        $fileName = $type == 'user' ?
            $name . date('is') . '.' . $extension :
            $name . '.' . $extension;

        // Limpiar archivos antiguos
        $patterns = ['png', 'jpg', 'jpeg', 'gif'];
        foreach ($patterns as $ext) {
            array_map('unlink', glob($path . $name . '*.' . $ext));
        }

        $targetPath = $path . $fileName;
        if (!move_uploaded_file($tempFileName, $targetPath)) {
            throw new Exception('Error al mover el archivo');
        }

        return $targetPath;

    } catch (Exception $e) {
        error_log("Error en uploadPhotoAll: " . $e->getMessage());
        return ['status' => false, 'msg' => $e->getMessage()];
    }
}