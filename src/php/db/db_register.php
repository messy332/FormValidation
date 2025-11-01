<?php
header('Content-Type: application/json'); // JSON API connection
try {
    // CHECK EMAIL EXISTENCE (AJAX REQUEST)
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['check_email'])) {
        require_once __DIR__ . '/../db/db_connection.php';
        $response = ['valid' => false, 'exists' => false];
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $response['error'] = 'Invalid email format.';
            echo json_encode($response);
            exit;
        }
        $check_email = $pdo_conn->prepare("SELECT COUNT(*) FROM signup WHERE email_address = :email");
        $check_email->execute([':email' => $email]);
        $response['exists'] = $check_email->fetchColumn() > 0;
        $response['valid'] = true;
        echo json_encode($response);
        exit; // Stop execution after email check
    }

    // CHECK USERNAME EXISTENCE (AJAX REQUEST)
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['check_username'])) {
        require_once __DIR__ . '/../db/db_connection.php';
        $response = ['valid' => true, 'exists' => false];
        $username = isset($_POST['username']) ? trim($_POST['username']) : '';
        $check_username = $pdo_conn->prepare("SELECT COUNT(*) FROM signup WHERE username = :username");
        $check_username->execute([':username' => $username]);
        $response['exists'] = $check_username->fetchColumn() > 0;
        echo json_encode($response);
        exit; // Stop execution after username check
    }

    // CHECK PASSWORD EXISTENCE (AJAX REQUEST)
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['check_password'])) {
        require_once __DIR__ . '/../db/db_connection.php';
        $response = ['valid' => true, 'exists' => false];
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';
        $check_password = $pdo_conn->prepare("SELECT password FROM signup");
        $check_password->execute();
        foreach ($check_password->fetchAll(PDO::FETCH_COLUMN) as $existingHash) {
            if (password_verify($password, $existingHash)) {
                $response['exists'] = true;
                break;
            }
        }
        echo json_encode($response);
        exit; // Stop execution after username check
    }

    // Check POST for full registration
    if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['check_email']) && !isset($_POST['check_username']) && !isset($_POST['check_password'])) {
        session_start();
        require_once __DIR__ . '/../db/db_connection.php'; // Connection db

        // Initialize errors array and explicitly validate required fields (no loop)
        // $errors = [];
        // if (!isset($_POST['id']) || trim($_POST['id']) === '') {
        //     $errors[] = 'ID is required.';
        // }
        // if (!isset($_POST['first_name']) || trim($_POST['first_name']) === '') {
        //     $errors[] = 'FirstName is required.';
        // }
        // if (!isset($_POST['last_name']) || trim($_POST['last_name']) === '') {
        //     $errors[] = 'LastName is required.';
        // }
        // if (!isset($_POST['sex']) || trim($_POST['sex']) === '') {
        //     $errors[] = 'Sex is required.';
        // }
        // if (!isset($_POST['birthdate']) || trim($_POST['birthdate']) === '') {
        //     $errors[] = 'Birthdate is required.';
        // }
        // if (!isset($_POST['age']) || trim($_POST['age']) === '') {
        //     $errors[] = 'Age is required.';
        // }
        // if (!isset($_POST['purok']) || trim($_POST['purok']) === '') {
        //     $errors[] = 'Purok is required.';
        // }
        // if (!isset($_POST['barangay']) || trim($_POST['barangay']) === '') {
        //     $errors[] = 'Barangay is required.';
        // }
        // if (!isset($_POST['city']) || trim($_POST['city']) === '') {
        //     $errors[] = 'City is required.';
        // }
        // if (!isset($_POST['province']) || trim($_POST['province']) === '') {
        //     $errors[] = 'Province is required.';
        // }
        // if (!isset($_POST['country']) || trim($_POST['country']) === '') {
        //     $errors[] = 'Country is required.';
        // }
        // if (!isset($_POST['zipcode']) || trim($_POST['zipcode']) === '') {
        //     $errors[] = 'Zipcode is required.';
        // }
        // if (!isset($_POST['email']) || trim($_POST['email']) === '') {
        //     $errors[] = 'Email is required.';
        // }
        // if (!isset($_POST['username']) || trim($_POST['username']) === '') {
        //     $errors[] = 'Username is required.';
        // }
        // if (!isset($_POST['password']) || trim($_POST['password']) === '') {
        //     $errors[] = 'Password is required.';
        // }
        // if (!isset($_POST['re_password']) || trim($_POST['re_password']) === '') {
        //     $errors[] = 're-password is required.';
        // }
        // if (!isset($_POST['auth1']) || trim($_POST['auth1']) === '') {
        //     $errors[] = 'Answer1 is required.';
        // }
        // if (!isset($_POST['auth2']) || trim($_POST['auth2']) === '') {
        //     $errors[] = 'Answer2 is required.';
        // }
        // if (!isset($_POST['auth3']) || trim($_POST['auth3']) === '') {
        //     $errors[] = 'Answer3 is required.';
        // }
        // if (!empty($errors)) {
        //     echo json_encode(['status' => 'error', 'messages' => $errors]);
        //     exit;
        // }

        // Get data from session (first page) and POST (second page)
        $session_data = $_SESSION['registration_data'] ?? [];

        // Sanitize Input - combine session data with current POST data
        $id = htmlspecialchars(trim($session_data['id'] ?? $_POST['id'] ?? ''));
        $fname = htmlspecialchars(trim($session_data['first_name'] ?? $_POST['first_name'] ?? ''));
        $mname = htmlspecialchars(trim($session_data['middle_initial'] ?? $_POST['middle_initial'] ?? ''));
        $lname = htmlspecialchars(trim($session_data['last_name'] ?? $_POST['last_name'] ?? ''));
        $ename = htmlspecialchars(trim($session_data['extension_name'] ?? $_POST['extension_name'] ?? ''));
        $sex = htmlspecialchars(trim($session_data['sex'] ?? $_POST['sex'] ?? ''));
        $birthdate = htmlspecialchars(trim($session_data['birthdate'] ?? $_POST['birthdate'] ?? ''));
        $age = htmlspecialchars(trim($session_data['age'] ?? $_POST['age'] ?? ''));
        $purok = htmlspecialchars(trim($_POST['purok'] ?? ''));
        $barangay = htmlspecialchars(trim($_POST['barangay'] ?? ''));
        $city = htmlspecialchars(trim($_POST['city'] ?? ''));
        $province = htmlspecialchars(trim($_POST['province'] ?? ''));
        $country = htmlspecialchars(trim($_POST['country'] ?? ''));
        $zipcode = htmlspecialchars(trim($_POST['zipcode'] ?? ''));
        $email = htmlspecialchars(trim($session_data['email'] ?? $_POST['email'] ?? ''));
        $uname = htmlspecialchars(trim($session_data['username'] ?? $_POST['username'] ?? ''));
        $password = trim($session_data['password'] ?? $_POST['password'] ?? '');
        $re_password = trim($session_data['re_password'] ?? $_POST['re_password'] ?? '');
        $auth1 = htmlspecialchars(trim($_POST['auth1'] ?? ''));
        $auth2 = htmlspecialchars(trim($_POST['auth2'] ?? ''));
        $auth3 = htmlspecialchars(trim($_POST['auth3'] ?? ''));

        // // Checker 
        // $IdFormat = '/^(?!.*\s{2})(?!.*[^\d-])(?!.*(.)\1{2})\d{4}-\d{4}$/'; // Only Accept XXXX-XXXX
        // $NameFormat = '/^(?!.*\s{2})(?!.*([A-Za-z])\1{2})[A-Z][a-z]*$/'; // Starts with capital, followed by lowercase letters
        // $EmailFormat = '/^(?!.*(.)\1{2})(?!.*\s{2})[a-zA-Z0-9._%+\-]+@(gmail\.com|csucc\.edu\.ph)$/'; //only with @gmail and @csucc
        // $AddressFormat = '/^(?!.*\s{2})(?!.*[^A-Za-z\s])(?!.*([A-Za-z])\1{2})[A-Z][a-z]*(\s[A-Z][a-z]*)*$/'; // Ex; Cabadbaran City
        // $NumberFormat = '/^(?!.*\s{2})(?!.*[A-Za-z])[0-9]+$/'; //Only Accept Numbers
        // $PassWord = '/^(?!.*\s)(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*(),.?":{}|<>]).{8,}$/';
        // // Calculate age from Birthday
        // $bdate = new DateTime($birthdate);
        // $today = new DateTime();
        // $age1 = $today->diff($bdate)->y;

        // // Continue accumulating validation errors
        // // ID validation
        // if (!preg_match($IdFormat, $id) || strlen($id) !== 9) {
        //     $errors[] = 'ID "' . $id . '" must be in format XXXX-XXXX.';
        // }
        // // Check exist ID
        // $check_id = $pdo_conn->prepare("SELECT COUNT(*) FROM signup WHERE id = :id");
        // $check_id->execute([':id' => $id]);
        // if ($check_id->fetchColumn() > 0) {
        //     $errors[] = 'ID already exists.';
        // }
        // // First Name
        // if (!preg_match($NameFormat, $fname)) {
        //     $errors[] = 'FirstName "' . $fname . '" must start with a capital letter followed by lowercase letters. Does Not Contain Numbers, Special Character and double space.';
        // } elseif (strlen($fname) < 2 || strlen($fname) > 12) {
        //     $errors[] = 'FirstName "' . $fname . '" must be between 2 and 12 characters.';
        // }
        // // Middle Name (optional - validate only if not empty)
        // if (!empty($mname)) {
        //     if (!preg_match($NameFormat, $mname)) {
        //         $errors[] = 'MiddleName "' . $mname . '" must start with a capital letter followed by lowercase letters. Does Not Contain Numbers, Special Character and double space.';
        //     } elseif (strlen($mname) < 2 || strlen($mname) > 12) {
        //         $errors[] = 'MiddleName "' . $mname . '" must be between 2 and 12 characters.';
        //     }
        // }
        // // Last Name
        // if (!preg_match($NameFormat, $lname)) {
        //     $errors[] = 'LastName "' . $lname . '" must start with a capital letter followed by lowercase letters. Does Not Contain Numbers, Special Character and double space.';
        // } elseif (strlen($lname) < 2 || strlen($lname) > 12) {
        //     $errors[] = 'LastName "' . $lname . '" must be between 2 and 12 characters.';
        // }
        // // Age
        // if ($age1 < 18) {
        //     $errors[] = 'Age "' . $age . '" must be 18 or older.';
        // }
        // // Email
        // if (!preg_match($EmailFormat, $email)) {
        //     $errors[] = 'Email "' . $email . '" must be a valid Gmail address.';
        // }
        // // Check exist Email
        // $check_email = $pdo_conn->prepare("SELECT COUNT(*) FROM signup WHERE email_address = :email");
        // $check_email->execute([':email' => $email]);
        // if ($check_email->fetchColumn() > 0) {
        //     $errors[] = 'Email already taken.';
        // }
        // // Username
        // if (!preg_match($NameFormat, $uname)) {
        //     $errors[] = 'Username "' . $uname . '" must start with a capital letter followed by lowercase letters. Does Not Contain Numbers, Special Character and double space.';
        // } elseif (strlen($uname) < 2 || strlen($uname) > 12) {
        //     $errors[] = 'Username "' . $uname . '" must be between 2 and 12 characters.';
        // }
        // // Check exist Username
        // $check_username = $pdo_conn->prepare("SELECT COUNT(*) FROM signup WHERE username = :username");
        // $check_username->execute([':username' => $uname]);
        // if ($check_username->fetchColumn() > 0) {
        //     $errors[] = 'Username already taken.';
        // }
        // // Valid Password
        // if (!preg_match($PassWord, $password)) {
        //     $errors[] = 'Password "must contain letters, number and special character and greater than 8 character."';
        // }
        // // Confirm password match
        // if ($password !== $re_password) {
        //     $errors[] = 're-password "' . $re_password . '" Passwords do not match.';
        // }
        // // Check existing passwords
        // $check_password = $pdo_conn->prepare("SELECT password FROM signup");
        // $check_password->execute();
        // foreach ($check_password->fetchAll(PDO::FETCH_COLUMN) as $existingHash) {
        //     if (password_verify($password, $existingHash)) {
        //         $errors[] = 'Password already taken.';
        //     }
        // }
        // // Purok
        // if (!preg_match($NumberFormat, $purok)) {
        //     $errors[] = 'Purok "' . $purok . '" must contain only number. Does Not Contain Numbers, Special Character and double space.';
        // } elseif (strlen($purok) < 1 || strlen($purok) > 10) {
        //     $errors[] = 'Purok "' . $purok . '" must be between 1 and 10 characters.'; // Fixed: was showing 2-20, should be 1-10
        // }
        // // Barangay
        // if (!preg_match($AddressFormat, $barangay)) {
        //     $errors[] = 'Barangay "' . $barangay . '" must start with a capital letter followed by lowercase letters. Does Not Contain Numbers, Special Character and double space.';
        // } elseif (strlen($barangay) < 2 || strlen($barangay) > 20) {
        //     $errors[] = 'Barangay "' . $barangay . '" must be between 2 and 20 characters.';
        // }
        // // City
        // if (!preg_match($AddressFormat, $city)) {
        //     $errors[] = 'City "' . $city . '" must start with a capital letter followed by lowercase letters. Does Not Contain Numbers, Special Character and double space.';
        // } elseif (strlen($city) < 2 || strlen($city) > 20) {
        //     $errors[] = 'City "' . $city . '" must be between 2 and 20 characters.';
        // }
        // // Province
        // if (!preg_match($AddressFormat, $province)) {
        //     $errors[] = 'Province "' . $province . '" must start with a capital letter followed by lowercase letters. Does Not Contain Numbers, Special Character and double space.';
        // } elseif (strlen($province) < 2 || strlen($province) > 20) {
        //     $errors[] = 'Province "' . $province . '" must be between 2 and 20 characters.';
        // }
        // // Country
        // if (!preg_match($AddressFormat, $country)) {
        //     $errors[] = 'Country "' . $country . '" must start with a capital letter followed by lowercase letters. Does Not Contain Numbers, Special Character and double space.';
        // } elseif (strlen($country) < 2 || strlen($country) > 20) {
        //     $errors[] = 'Country "' . $country . '" must be between 2 and 20 characters.';
        // }
        // // Zipcode
        // if (!preg_match($NumberFormat, $zipcode)) {
        //     $errors[] = 'Zipcode "' . $zipcode . '" must contain only number. Does Not Contain Numbers, Special Character and double space.';
        // } elseif (strlen($zipcode) < 2 || strlen($zipcode) > 10) {
        //     $errors[] = 'Zipcode "' . $zipcode . '" must be between 2 and 10 characters.';
        // }
        // // Security answers
        // if (strlen($auth1) < 2 || strlen($auth1) > 20) {
        //     $errors[] = 'Answer1 "' . $auth1 . '" must be between 2 and 20 characters.';
        // }
        // if (strlen($auth2) < 2 || strlen($auth2) > 20) {
        //     $errors[] = 'Answer2 "' . $auth2 . '" must be between 2 and 20 characters.';
        // }
        // if (strlen($auth3) < 2 || strlen($auth3) > 20) {
        //     $errors[] = 'Answer3 "' . $auth3 . '" must be between 2 and 20 characters.';
        // }
        // Check if there are any errors
        // if (!empty($errors)) {
        //     echo json_encode(['status' => 'error', 'messages' => $errors]);
        //     exit;
        // }

        // Hashed Password
        $hpass = password_hash($password, PASSWORD_DEFAULT);
        $hauth1 = password_hash($auth1, PASSWORD_DEFAULT);
        $hauth2 = password_hash($auth2, PASSWORD_DEFAULT);
        $hauth3 = password_hash($auth3, PASSWORD_DEFAULT);

        // Insert db
        $sql = "INSERT INTO `signup`(`id`, `first_name`, `middle_initial`, `last_name`, `ex_name`, `sex`, 
                `birthdate`, `age`, `purok`, `barangay`, `city`, `province`, `country`, `zip_code`, `email_address`,
                `username`, `password`, `auth1`,`auth2`,`auth3`) VALUES (:id,:first_name,:middle_initial,:last_name,:ex_name,:sex,
                :birthdate,:age,:purok,:barangay,:city,:province,:country,:zip_code,:email_address,:username,:password,:auth1,:auth2,:auth3)";
        $stmt = $pdo_conn->prepare($sql);


        // placeholder, variable
        $stmt->bindValue(':id', $id);
        $stmt->bindValue(':first_name', $fname);
        $stmt->bindValue(':middle_initial', $mname);
        $stmt->bindValue(':last_name', $lname);
        $stmt->bindValue(':ex_name', $ename);
        $stmt->bindValue(':sex', $sex);
        $stmt->bindValue(':birthdate', $birthdate);
        $stmt->bindValue(':age', $age);
        $stmt->bindValue(':purok', $purok);
        $stmt->bindValue(':barangay', $barangay);
        $stmt->bindValue(':city', $city);
        $stmt->bindValue(':province', $province);
        $stmt->bindValue(':country', $country);
        $stmt->bindValue(':zip_code', $zipcode);
        $stmt->bindValue(':email_address', $email);
        $stmt->bindValue(':username', $uname);
        $stmt->bindValue(':password', $hpass);
        $stmt->bindValue(':auth1', $hauth1);
        $stmt->bindValue(':auth2', $hauth2);
        $stmt->bindValue(':auth3', $hauth3);


        if ($stmt->execute()) {
            // Clear session data after successful registration
            if (isset($_SESSION['registration_data'])) {
                unset($_SESSION['registration_data']);
            }
            echo json_encode(['status' => 'success', 'message' => 'User registered successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database insert failed.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request method or missing data.']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    $pdo_conn = null;
}
