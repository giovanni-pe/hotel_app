<?php
header("Cache-Control: no-cache, must-revalidate");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $id = isset($_POST['id']) ? trim($_POST['id']) : null;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $telephone = isset($_POST['telephone']) ? trim($_POST['telephone']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $departmentId = isset($_POST['departmentId']) ? trim($_POST['departmentId']) : '';
    $provinceId = isset($_POST['provinceId']) ? trim($_POST['provinceId']) : '';
    $districtId = isset($_POST['districtId']) ? trim($_POST['districtId']) : '';
    $codeUbigeo = isset($_POST['codeUbigeo']) ? str_replace(' ', '', $_POST['codeUbigeo']) : '';
    $facebook = isset($_POST['facebook']) ? trim($_POST['facebook']) : '';
    $whatsapp = isset($_POST['whatsapp']) ? trim($_POST['whatsapp']) : '';
    $youtube = isset($_POST['youtube']) ? trim($_POST['youtube']) : '';
    $description = '';
    $company_id=1;


    try {
        if (empty($name)) throw new Exception('Name is required.');
        if (empty($telephone)) throw new Exception('Telephone is required.');
        if (empty($address)) throw new Exception('Address is required.');
        if (empty($email)) throw new Exception('Email is required.');
        if (empty($codeUbigeo)) throw new Exception('Email is code.');
        //if (!filter_var($email, FILTER_VALIDATE_EMAIL)) throw new Exception('Invalid email format.');

        require_once __DIR__.'../../../models/model_branch.php';
        $branch = new Branch();

        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            require_once __DIR__.'../../base/controllerManagementFiles.php';
              $result = createDirectory('../../images/branch');
              $path = $result['status'] ? $result['path'] : exit(json_encode($result));
              $fullPath= uploadPhotoAll("photo", $codeUbigeo,'branch');
        }
        
        if (empty($id)) {
            $photo = isset($fullPath) ? $fullPath : '';

            $response = $branch->registerBranch($name, $telephone, $email, $address, $description, $departmentId, $provinceId, $districtId, $codeUbigeo, $facebook, $whatsapp, $youtube,$photo,$company_id);
        } else {
             $request = $branch->getBranchById($id);
             $branchBD = $request['status'] == true ? $request['data'] : null;
            if(empty($branchBD))  throw new Exception('Notification not found');
             $photo = isset($fullPath) ? $fullPath : $branchBD['photo']; 
            
            $response = $branch->updateBranch($id, $name, $telephone, $email, $address, $description, $departmentId, $provinceId, $districtId, $codeUbigeo, $facebook, $whatsapp, $youtube,$photo,$company_id);
        }

        echo json_encode($response);
        
    } catch (Exception $e) {
        // Handle validation errors
        echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
    }

} else {
    // Handle non-POST requests
    echo json_encode(['status' => false, 'msg' => 'Invalid request method.']);
}
?>