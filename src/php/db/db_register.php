<?php
session_start();                           // Start session for multi-step registration
header('Content-Type: application/json'); // Set JSON response format
try {
    //Retrieve stored registration data from session    
    if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['get_session'])) {
        if (isset($_SESSION['registration_data'])) {
            echo json_encode([
                'status' => 'success',
                'data' => $_SESSION['registration_data']
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'No session data found'
            ]);
        }
        exit;
    }

    // POST store_session=1 Store first page registration data in session
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['store_session'])) {
        // Store first page data in session
        $_SESSION['registration_data'] = [
            'id' => htmlspecialchars(trim($_POST['id'] ?? '')),
            'first_name' => htmlspecialchars(trim($_POST['first_name'] ?? '')),
            'middle_initial' => htmlspecialchars(trim($_POST['middle_initial'] ?? '')),
            'last_name' => htmlspecialchars(trim($_POST['last_name'] ?? '')),
            'extension_name' => htmlspecialchars(trim($_POST['extension_name'] ?? '')),
            'sex' => htmlspecialchars(trim($_POST['sex'] ?? '')),
            'birthdate' => htmlspecialchars(trim($_POST['birthdate'] ?? '')),
            'age' => htmlspecialchars(trim($_POST['age'] ?? '')),
            'email' => htmlspecialchars(trim($_POST['email'] ?? '')),
            'username' => htmlspecialchars(trim($_POST['username'] ?? '')),
            'password' => trim($_POST['password'] ?? ''), // Don't htmlspecialchars password as it will be hashed
            're_password' => trim($_POST['re_password'] ?? '')
        ];
        echo json_encode(['status' => 'success', 'message' => 'Data stored successfully']);
        exit;
    }
   
    // POST clear_session=1     - Clear registration session data Remove stored registration data 
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['clear_session'])) {
        // Clear registration session data
        if (isset($_SESSION['registration_data'])) {
            unset($_SESSION['registration_data']);
        }
        echo json_encode(['status' => 'success', 'message' => 'Session cleared']);
        exit;
    }

    // Check Email Exist
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['check_email'])) {
        require_once __DIR__ . '/../db/db_connection.php';
        $response = ['valid' => false, 'exists' => false];
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        // This validate the email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $response['error'] = 'Invalid email format.';
            echo json_encode($response);
            exit;
        }
        // check in the query if the email that user type has exist in the column
        $check_email = $pdo_conn->prepare("SELECT COUNT(*) FROM signup WHERE email_address = :email");
        $check_email->execute([':email' => $email]);
        $response['exists'] = $check_email->fetchColumn() > 0;
        $response['valid'] = true;
        echo json_encode($response);
        exit; // Stop execution after email check
    }

    // Check Username Exist
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['check_username'])) {
        require_once __DIR__ . '/../db/db_connection.php';
        $response = ['valid' => true, 'exists' => false];
        $username = isset($_POST['username']) ? trim($_POST['username']) : '';
        $check_username = $pdo_conn->prepare("SELECT COUNT(*) FROM signup WHERE BINARY username = :username");
        $check_username->execute([':username' => $username]);
        $response['exists'] = $check_username->fetchColumn() > 0;
        echo json_encode($response);
        exit; // Stop execution after username check
    }

    // Check Password Exist
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['check_password'])) {
        require_once __DIR__ . '/../db/db_connection.php';
        $response = ['valid' => true, 'exists' => false];
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';
        $check_password = $pdo_conn->prepare("SELECT password FROM signup");
        $check_password->execute();
        foreach ($check_password->fetchAll(PDO::FETCH_COLUMN) as $existingHash) {
                // Compares against all existing hashed passwords using password_verify
            if (password_verify($password, $existingHash)) {
                $response['exists'] = true;
                break;
            }
        }
        echo json_encode($response);
        exit; // Stop execution after username check
    }

    // Registration Process combine the register.php and the con_registration.php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['check_email']) && !isset($_POST['check_username']) && !isset($_POST['check_password']) && !isset($_POST['store_session']) && !isset($_POST['clear_session'])) {
        require_once __DIR__ . '/../db/db_connection.php';
        // Retrieve data from both sources (session + current POST)
        $session_data = $_SESSION['registration_data'] ?? [];
        // Sanitize and combine data from both registration pages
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
        // Hash all sensitive data for security
        $hpass = password_hash($password, PASSWORD_DEFAULT);    // Main login password
        $hauth1 = password_hash($auth1, PASSWORD_DEFAULT);      // Security question 1 answer
        $hauth2 = password_hash($auth2, PASSWORD_DEFAULT);      // Security question 2 answer
        $hauth3 = password_hash($auth3, PASSWORD_DEFAULT);      // Security question 3 answer
        // Prepare database insertion with all user data
        $sql = "INSERT INTO `signup`(`id`, `first_name`, `middle_initial`, `last_name`, `ex_name`, `sex`, 
                `birthdate`, `age`, `purok`, `barangay`, `city`, `province`, `country`, `zip_code`, `email_address`,
                `username`, `password`, `auth1`,`auth2`,`auth3`) VALUES (:id,:first_name,:middle_initial,:last_name,:ex_name,:sex,
                :birthdate,:age,:purok,:barangay,:city,:province,:country,:zip_code,:email_address,:username,:password,:auth1,:auth2,:auth3)";
        $stmt = $pdo_conn->prepare($sql);
        // Bind all parameters securely 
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
        // Execute registration and handle results
        if ($stmt->execute()) {
            // Clear ALL session data after successful registration (cleanup)
            $_SESSION = []; // Clear entire session array
            session_destroy(); // Destroy the session completely
            echo json_encode(['status' => 'success', 'message' => 'User registered successfully.']);
        } else {
            // Database insertion failed
            echo json_encode(['status' => 'error', 'message' => 'Database insert failed.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request method or missing data.']);
    }
    // Catch the error
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    // End the condition
    $pdo_conn = null;
}
?>
