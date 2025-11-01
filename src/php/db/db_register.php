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
