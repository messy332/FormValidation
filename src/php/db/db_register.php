<?php
header('Content-Type: application/json'); // JSON API connection
try {
    // Check first if use the post before display on the browser
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // To have a connection in the database
        require_once __DIR__ . '/../db/db_connection.php';

        // Define the list of fields that must be provided by the user
        $required_fields = ['id', 'first_name', 'last_name', 'sex', 'birthdate', 'age', 'purok', 'barangay', 'city', 'province', 'country', 'zipcode', 'email', 'username', 'password', 're_password'];

        // Create an empty array to collect fields that are missing or empty
        $missing_fields = [];

        // Loop through each required field
        foreach ($required_fields as $field) {
            // Check if the field is not set in the POST data OR the field value is empty after trimming spaces
            if (!isset($_POST[$field]) || trim($_POST[$field]) == '') {
                // If the field is missing or empty, add it to the $missing_fields array
                $missing_fields[] = $field;
            }
        }

        // If there are any missing fields
        if (!empty($missing_fields)) {
            // Return a JSON response with an error status and list of missing fields
            echo json_encode(['status' => 'error', 'message' => 'Missing required fields: ' . implode(', ', $missing_fields)]);
            exit; // Stop script execution
        }

        $id = trim($_POST['id']);
        $fname = trim($_POST['first_name']);
        $mname = isset($_POST['middle_initial']) ? trim($_POST['middle_initial']) : '';
        $lname = trim($_POST['last_name']);
        $ename = isset($_POST['extension_name']) ? trim($_POST['extension_name']) : '';
        $sex = trim($_POST['sex']);
        $birthdate = trim($_POST['birthdate']); // Birthdate is calculated
        $age = trim($_POST['age']); // This is calculated from the birthdate
        $purok = trim($_POST['purok']);
        $barangay = trim($_POST['barangay']);
        $city = trim($_POST['city']);
        $province = trim($_POST['province']);
        $country = trim($_POST['country']);
        $zipcode = trim($_POST['zipcode']);
        $email = trim($_POST['email']);
        $uname = trim($_POST['username']);
        $password = trim($_POST['password']);
        $re_password = trim($_POST['re_password']);

        // Confirm password match
        if ($password !== $re_password) {
            echo json_encode(['status' => 'error', 'field' => 're_password', 'message' => 'Passwords do not match.']);
            exit;
        }

        // Hashed Password
        $hpass = password_hash($password, PASSWORD_DEFAULT);

        // Check ID
        $check_id = $pdo_conn->prepare("SELECT COUNT(*) FROM signup WHERE id = :id");
        $check_id->execute([':id' => $id]);
        if ($check_id->fetchColumn() > 0) {
            echo json_encode(['status' => 'error', 'field' => 'id', 'message' => 'ID already exists.']);
            exit;
        }

        // Check Email
        $check_email = $pdo_conn->prepare("SELECT COUNT(*) FROM signup WHERE email_address = :email");
        $check_email->execute([':email' => $email]);
        if ($check_email->fetchColumn() > 0) {
            echo json_encode(['status' => 'error', 'field' => 'email', 'message' => 'Email already exists.']);
            exit;
        }

        // Check Username
        $check_username = $pdo_conn->prepare("SELECT COUNT(*) FROM signup WHERE username = :username");
        $check_username->execute([':username' => $uname]);
        if ($check_username->fetchColumn() > 0) {
            echo json_encode(['status' => 'error', 'field' => 'username', 'message' => 'Username already exists.']);
            exit;
        }

        // Check Password (prevent duplicate plaintext passwords across users)
        // Note: we must fetch all hashes and use password_verify because hashes are salted
        $check_password = $pdo_conn->prepare("SELECT `password` FROM signup");
        $check_password->execute();
        $existingPasswordHashes = $check_password->fetchAll(PDO::FETCH_COLUMN, 0);
        foreach ($existingPasswordHashes as $existingHash) {
            if (is_string($existingHash) && $existingHash !== '' && password_verify($password, $existingHash)) {
                echo json_encode(['status' => 'error', 'field' => 'password', 'message' => 'Password already exists.']);
                exit;
            }
        }

        // Insert the data into database
        $sql = "INSERT INTO `signup`(`id`, `first_name`, `middle_initial`, `last_name`, `ex_name`, `sex`, 
        `birthdate`, `age`, `purok`, `barangay`, `city`, `province`, `country`, `zip_code`, `email_address`,
        `username`, `password`) VALUES (:id,:first_name,:middle_initial,:last_name,:ex_name,:sex,
        :birthdate,:age,:purok,:barangay,:city,:province,:country,:zip_code,:email_address,
        :username,:password)";
        $stmt = $pdo_conn->prepare($sql);

        $values = [
            // placeholder and the variable
            ':id' => $id,
            ':first_name' => $fname,
            ':middle_initial' => $mname,
            ':last_name' => $lname,
            ':ex_name' => $ename,
            ':sex' => $sex,
            ':birthdate' => $birthdate,
            ':age' => $age,
            ':purok' => $purok,
            ':barangay' => $barangay,
            ':city' => $city,
            ':province' => $province,
            ':country' => $country,
            ':zip_code' => $zipcode,
            ':email_address' => $email,
            ':username' => $uname,
            ':password' => $hpass
        ];

        // Indexing for iteration looping
        foreach ($values as $k => &$v) {
            $stmt->bindParam($k, $v); // connect them so SQL knows which value belongs in which placeholder.
        }
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'User registered successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Query execution failed.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request method or missing data.' . implode(',', $stmt->errorInfo())]);
    }
} catch (PDOException $e) {
    // Handle duplicate key errors gracefully (e.g., due to DB unique constraints)
    $sqlState = $e->getCode(); // '23000' for integrity constraint violation
    $driverCode = isset($e->errorInfo[1]) ? (int)$e->errorInfo[1] : 0; // 1062 for duplicate entry

    if ($sqlState === '23000' && $driverCode === 1062) {
        $message = strtolower($e->getMessage());
        if (strpos($message, 'email_address') !== false) {
            echo json_encode(['status' => 'error', 'field' => 'email', 'message' => 'Email already exists.']);
            exit;
        }
        if (strpos($message, "for key 'username'") !== false || strpos($message, 'username') !== false) {
            echo json_encode(['status' => 'error', 'field' => 'username', 'message' => 'Username already exists.']);
            exit;
        }
        if (strpos($message, "for key 'id'") !== false || strpos($message, 'id') !== false) {
            echo json_encode(['status' => 'error', 'field' => 'id', 'message' => 'ID already exists.']);
            exit;
        }
        // Fallback duplicate message
        echo json_encode(['status' => 'error', 'message' => 'Duplicate entry.']);
        exit;
    }

    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
$pdo_conn = null;
?>