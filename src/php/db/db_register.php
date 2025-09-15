<?php
// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors to avoid breaking JSON

header('Content-Type: application/json'); // JSON API connection
try {
    // Check first if use the post before display on the browser
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // To have a connection in the database
        require_once __DIR__ . '/../db/db_connection.php';

        // Validate required fields
        $required_fields = ['id', 'first_name', 'last_name', 'sex', 'birthdate', 'age', 'purok', 'barangay', 'city', 'province', 'country', 'zipcode', 'email', 'username', 'password'];
        $missing_fields = [];
        
        foreach ($required_fields as $field) {
            if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
                $missing_fields[] = $field;
            }
        }
        
        if (!empty($missing_fields)) {
            echo json_encode(['status' => 'error', 'message' => 'Missing required fields: ' . implode(', ', $missing_fields)]);
            exit;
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

        // Hashed Password
        $hpass = password_hash($password, PASSWORD_DEFAULT);

        // Insert the data into database
        $sql = "INSERT INTO `signup`(`id`, `first_name`, `middle_initial`, `last_name`, `ex_name`, `sex`, 
        `birthdate`, `age`, `purok`, `barangay`, `city`, `province`, `country`, `zip_code`, `email_address`,
        `username`, `password`) VALUES (:id,:first_name,:middle_initial,:last_name,:ex_name,:sex,
        :birthdate,:age,:purok,:barangay,:city,:province,:country,:zip_code,:email_address,
        :username,:password)";
        $stm = $pdo_conn->prepare($sql);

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
            $stm->bindParam($k, $v); // connect them so SQL knows which value belongs in which placeholder.
        }
        if ($stm->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'User registered successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Query execution failed.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request method or missing data.']);
    } 
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
$pdo_conn = null;
