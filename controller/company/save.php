<?php
header("Cache-Control: no-cache, must-revalidate");
header('Content-Type: application/json');

// Registrar funciones de manejo de errores
register_shutdown_function(function () {
    $last_error = error_get_last();
    if ($last_error && in_array($last_error['type'], [E_ERROR, E_PARSE, E_COMPILE_ERROR, E_CORE_ERROR])) {
        echo json_encode(['status' => false, 'msg' => 'Error interno del servidor']);
        exit;
    }
});

set_exception_handler(function ($exception) {
    echo json_encode(['status' => false, 'msg' => $exception->getMessage()]);
    exit;
});

require_once __DIR__.'/../base/ControllerManagementFiles.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {  
    // Recoger todos los parámetros POST
    $id = $_POST['id'] ?? null;
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $currencyId = trim($_POST['currencyId'] ?? '');
    $domain = trim($_POST['domain'] ?? '');
    $businessName = trim($_POST['businessName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $status = trim($_POST['status'] ?? 1);
    $isSelva = $_POST['isSelva'] ?? null;
    $isServices = $_POST['isServices'] ?? null;
    $isProd = $_POST['isProd'] ?? null;
    $description = trim($_POST['description'] ?? '');
    $province = trim($_POST['province'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $district = trim($_POST['district'] ?? '');
    $document_typeId = trim($_POST['document_typeId'] ?? '');
    $ruc = trim($_POST['ruc'] ?? '');
    $legal_name = trim($_POST['legal_name'] ?? '');
    $currencySymbol = trim($_POST['currencySymbol'] ?? '');
    $security = trim($_POST['security'] ?? '');
    $igvFactor = trim($_POST['igvFactor'] ?? '1.18');
    $igvRate = trim($_POST['igvRate'] ?? '0.18');
    $ubigeocode = trim($_POST['ubigeocode'] ?? '');
    $certificate_key = trim($_POST['certificate_key'] ?? '');
    $sol_user = trim($_POST['sol_user'] ?? '');
    $sol_password = trim($_POST['sol_password'] ?? '');
    $schema = trim($_POST['schema'] ?? '');
    $user_schema = trim($_POST['user_schema'] ?? '');
    $password_schema = trim($_POST['password_schema'] ?? '');
    $port = trim($_POST['port'] ?? '');
    $tenant = trim($_POST['tenant'] ?? '');
    $printer = trim($_POST['prints'] ?? '');
  

    // Manejo de eliminación de imágenes
    $isDelet_logo = filter_var($_POST['isDeletLogo'] ?? false, FILTER_VALIDATE_BOOLEAN);
    $isDeletBanner = filter_var($_POST['isDeletBanner'] ?? false, FILTER_VALIDATE_BOOLEAN);
    $isDelet_marck = filter_var($_POST['isDeletMarck'] ?? false, FILTER_VALIDATE_BOOLEAN);

    try {
        // Validaciones básicas
        if (empty($tenant)) throw new Exception('El cliente es requerido.');
        if (empty($name)) throw new Exception('El nombre es requerido.');
        if (empty($address)) throw new Exception('La dirección es requerida.');
        if (empty($phone)) throw new Exception('El teléfono es requerido.');
        if (empty($domain)) throw new Exception('El dominio es requerido.');
        if (empty($ubigeocode)) throw new Exception('El Código ubigeo es requerido.');

        // Manejo de imágenes
        $logo_path = isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK 
            ? uploadPhotoAll("logo", 'logo_type', 'company') 
            : '';

        $banner_path = isset($_FILES['banner']) && $_FILES['banner']['error'] === UPLOAD_ERR_OK 
            ? uploadPhotoAll("banner", 'banner_page', 'company') 
            : '';

        $flag_path = isset($_FILES['marck']) && $_FILES['marck']['error'] === UPLOAD_ERR_OK 
            ? uploadPhotoAll("marck", 'marck_flag', 'company') 
            : '';

        // Manejo del certificado digital (solo PFX)
        $certificate_pfx_path = '';

        if (isset($_FILES['certificate']) && $_FILES['certificate']['error'] === UPLOAD_ERR_OK) {
            // Crear directorio para certificados
            $base_path = createOrGetCompanyDirectory('certificates', '../../storage/');
            if (!$base_path['status']) {
                throw new Exception('No se pudo crear el directorio para certificados');
            }
            $directory = $base_path['path'];

            // Subir archivo PFX
            $pfx_result = uploadFilePFX($_FILES['certificate'], $directory);
            if (!$pfx_result['status']) {
                throw new Exception('Error al subir el certificado: '.$pfx_result['error']);
            }
            $certificate_pfx_path = $pfx_result['path'];

            // Generar PEM si se proporcionó contraseña (no se guarda en BD)
            if (!empty($certificate_key)) {
                try {
                    require_once __DIR__ . '/../../vendor/autoload.php';
                    $pfxContent = file_get_contents($certificate_pfx_path);
                    $x509 = new Greenter\XMLSecLibs\Certificate\X509Certificate($pfxContent, $certificate_key);
                    $pem = $x509->export(Greenter\XMLSecLibs\Certificate\X509ContentType::PEM);
                    
                    // Guardar PEM en el mismo directorio (sobrescribe siempre)
                    $pemPath = $directory.'/current.pem';
                    if (!file_put_contents($pemPath, $pem)) {
                        throw new Exception('No se pudo guardar el certificado PEM');
                    }
                    
                } catch (Exception $e) {
                    // Limpiar archivos si hay error
                    if (file_exists($certificate_pfx_path)) {
                        unlink($certificate_pfx_path);
                    }
                    throw new Exception('Error al procesar certificado: '.$e->getMessage());
                }
            }
        }

        // Cargar modelo y procesar
        require __DIR__.'/../../models/model_company.php';
        $company = new Company();
        
        if (empty($id)) {
            // Nuevo registro - Solo guardamos path del PFX en BD
            $response = $company->save_company(
                $name, $address, $phone, $currencyId, $domain, $businessName, $email, $status,
                $isSelva, $isServices, $isProd, $description, $province, $country, $state, $district,
                $document_typeId, $ruc, $legal_name, $currencySymbol, $security, $igvFactor, $igvRate, $ubigeocode,
                $certificate_key, $sol_user, $sol_password, $schema, $user_schema, $password_schema, $port, $tenant, $printer,
                $logo_path, $banner_path, $flag_path, $certificate_pfx_path
            );
        } else {
            // Actualización de registro
            $request = $company->getCompanyById($id);
            $companyBD = $request['status'] ? $request['data'] : null;
            
            if (empty($companyBD)) throw new Exception('Empresa no encontrada');

            // Manejar eliminación de imágenes si se solicita
            $logo = !empty($logo_path) ? $logo_path : ($isDelet_logo ? '' : $companyBD['logo']);
            $banner = !empty($banner_path) ? $banner_path : ($isDeletBanner ? '' : $companyBD['banner']);
            $front = !empty($flag_path) ? $flag_path : ($isDelet_marck ? '' : $companyBD['front']);

            // Eliminar archivos antiguos si se reemplazan o eliminan
            if ($isDelet_logo && empty($logo_path)) deleteFile($companyBD['logo']);
            if ($isDeletBanner && empty($banner_path)) deleteFile($companyBD['banner']);
            if ($isDelet_marck && empty($flag_path)) deleteFile($companyBD['front']);

            // Si se sube nuevo certificado, eliminar el antiguo
            if (!empty($certificate_pfx_path) && !empty($companyBD['digital_certificate'])) {
                deleteFile($companyBD['digital_certificate']);
            }

            // Actualización - Solo guardamos path del PFX en BD
            $response = $company->update_company(
                $id, $name, $address, $phone, $currencyId, $domain, $businessName, $email, $status,
                $isSelva, $isServices, $isProd, $description, $province, $country, $state, $district,
                $document_typeId, $ruc, $legal_name, $currencySymbol, $security, $igvFactor, $igvRate, $ubigeocode,
                $certificate_key, $sol_user, $sol_password, $schema, $user_schema, $password_schema, $port, $tenant, $printer,
                $logo, $banner, $front, $certificate_pfx_path
            );
        }

        echo json_encode($response);

    } catch (Exception $e) {
        echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => false, 'msg' => 'Método de solicitud no válido.']);
}