<?php
header('Content-Type: application/json'); // JSON API connection
try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") { // Check POST
        require_once __DIR__ . '/../db/db_connection.php'; // Connection

        // Required Fields
        $required_fields = ['id', 'first_name', 'last_name', 'sex', 'birthdate', 'age', 'purok', 'barangay', 'city', 'province', 'country', 'zipcode', 'email', 'username', 'password', 're_password','auth1','auth2','auth3'];
        $missing_fields = [];

        // Loop each required field
        foreach ($required_fields as $field) {
            // Check if the field is not set in the POST data OR the field value is empty after trimming spaces
            if (!isset($_POST[$field]) || trim($_POST[$field]) == '') {
                // If the field is missing or empty, add it to the $missing_fields array
                $missing_fields[] = $field;
            }
        }

        // Missing fields
        if (!empty($missing_fields)) {
            // Return a JSON response with an error status and list of missing fields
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
        $re_password = trim($_POST['re_password']);
        $auth1 = trim($_POST['auth1']);
        $auth2 = trim($_POST['auth2']);
        $auth3 = trim($_POST['auth3']);

        // Checker 
        $IdFormat = '/^(?!.*\s{2})(?!.*[^\d-])(?!.*(.)\1{2})\d{4}-\d{4}$/'; // Only Accept XXXX-XXXX
        $NameFormat = '/^(?!.*\s{2})(?!.*([A-Za-z])\1{2})[A-Z][a-z]*$/'; // Starts with capital, followed by lowercase letters
        $EmailFormat = '/^(?!.*(.)\1{2})(?!.*\s{2})[a-zA-Z0-9._%+\-]+@(gmail\.com|csucc\.edu\.ph)$/'; //only with @gmail and @csucc
        $AddressFormat = '/^(?!.*\s{2})(?!.*[^A-Za-z\s])(?!.*([A-Za-z])\1{2})[A-Z][a-z]*(\s[A-Z][a-z]*)*$/'; // Ex; Cabadbaran City
        $NumberFormat = '/^(?!.*\s{2})(?!.*[A-Za-z])[0-9]+$/'; //Only Accept Numbers
        // Calculate age from Birthday
        $bdate = new DateTime($birthdate);
        $today = new DateTime();
        $age1 = $today->diff($bdate)->y;

        if (!preg_match($IdFormat, $id) && strlen($id) !== 9) {
            echo json_encode(['status' => 'error', 'message' => 'ID "' . $id . '" must be in format XXXX-XXXX.']);
            exit;
        } elseif (!preg_match($NameFormat, $fname)) {
            echo json_encode(['status' => 'error', 'message' => 'FirstName "' . $fname . '" must start with a capital letter followed by lowercase letters. Does Not Contain Numbers, Special Character and double space.']);
            exit;
        } elseif (strlen($fname) < 2 || strlen($fname) > 12) {
            echo json_encode(['status' => 'error', 'message' => 'FirstName "' . $fname . '" must be between 2 and 12 characters.']);
            exit;
        } elseif (!empty($mname)) { //validate middlename if not empty
            if (!preg_match($NameFormat, $mname)) {
                echo json_encode(['status' => 'error', 'message' => 'MiddleName "' . $mname . '" must start with a capital letter followed by lowercase letters. Does Not Contain Numbers, Special Character and double space.']);
                exit;
            } elseif (strlen($mname) < 2 || strlen($mname) > 12) {
                echo json_encode(['status' => 'error', 'message' => 'MiddleName "' . $mname . '" must be between 2 and 12 characters.']);
                exit;
            }
        } elseif (!preg_match($NameFormat, $lname)) {
            echo json_encode(['status' => 'error', 'message' => 'LastName "' . $lname . '" must start with a capital letter followed by lowercase letters. Does Not Contain Numbers, Special Character and double space.']);
            exit;
        } elseif (strlen($lname) < 2 || strlen($lname) > 12) {
            echo json_encode(['status' => 'error', 'message' => 'LastName "' . $lname . '" must be between 2 and 12 characters.']);
            exit;
        } elseif ($age1 < 18) {
            echo json_encode(['status' => 'error', 'message' => 'Age "' . $age . '" must be 18 or older.']);
            exit; // This stops the database insertion
        } elseif (!preg_match($EmailFormat, $email)) {
            echo json_encode(['status' => 'error', 'message' => 'Email "' . $email . '" must be a valid Gmail address.']);
            exit;
        } elseif (!preg_match($NameFormat, $uname)) {
            echo json_encode(['status' => 'error', 'message' => 'Username "' . $uname . '" must start with a capital letter followed by lowercase letters. Does Not Contain Numbers, Special Character and double space.']);
            exit;
        } elseif (strlen($uname) < 2 || strlen($uname) > 12) {
            echo json_encode(['status' => 'error', 'message' => 'Username "' . $username . '" must be between 2 and 12 characters.']);
            exit;
        } elseif (!preg_match($NumberFormat, $purok)) {
            echo json_encode(['status' => 'error', 'message' => 'Purok "' . $purok . '" must contain only number. Does Not Contain Numbers, Special Character and double space.']);
            exit;
        } elseif (strlen($purok) < 1 || strlen($purok) > 10) {
            echo json_encode(['status' => 'error', 'message' => 'Purok "' . $purok . '" must be between 2 and 20 characters.']);
            exit;
        } elseif (!preg_match($AddressFormat, $barangay)) {
            echo json_encode(['status' => 'error', 'message' => 'Barangay "' . $barangay . '" must start with a capital letter followed by lowercase letters. Does Not Contain Numbers, Special Character and double space.']);
            exit;
        } elseif (strlen($barangay) < 2 || strlen($barangay) > 20) {
            echo json_encode(['status' => 'error', 'message' => 'Barangay "' . $barangay . '" must be between 2 and 20 characters.']);
            exit;
        } elseif (!preg_match($AddressFormat, $city)) {
            echo json_encode(['status' => 'error', 'message' => 'City "' . $city . '" must start with a capital letter followed by lowercase letters. Does Not Contain Numbers, Special Character and double space.']);
            exit;
        } elseif (strlen($city) < 2 || strlen($city) > 20) {
            echo json_encode(['status' => 'error', 'message' => 'City "' . $city . '" must be between 2 and 20 characters.']);
            exit;
        } elseif (!preg_match($AddressFormat, $province)) {
            echo json_encode(['status' => 'error', 'message' => 'Province "' . $province . '" must start with a capital letter followed by lowercase letters. Does Not Contain Numbers, Special Character and double space.']);
            exit;
        } elseif (strlen($province) < 2 || strlen($province) > 20) {
            echo json_encode(['status' => 'error', 'message' => 'Province "' . $province . '" must be between 2 and 20 characters.']);
            exit;
        } elseif (!preg_match($AddressFormat, $country)) {
            echo json_encode(['status' => 'error', 'message' => 'Country "' . $country . '" must start with a capital letter followed by lowercase letters. Does Not Contain Numbers, Special Character and double space.']);
            exit;
        } elseif (strlen($country) < 2 || strlen($country) > 20) {
            echo json_encode(['status' => 'error', 'message' => 'Country "' . $country . '" must be between 2 and 20 characters.']);
            exit;
        } elseif (!preg_match($NumberFormat, $zipcode)) {
            echo json_encode(['status' => 'error', 'message' => 'Zipcode "' . $zipcode . '" must contain only number. Does Not Contain Numbers, Special Character and double space.']);
            exit;
        } elseif (strlen($zipcode) < 2 || strlen($zipcode) > 10) {
            echo json_encode(['status' => 'error', 'message' => 'Zipcode "' . $zipcode . '" must be between 2 and 10 characters.']);
            exit;
        } elseif (strlen($auth1) < 2 || strlen($auth1) > 20) {
            echo json_encode(['status' => 'error', 'message' => 'Answer1 "' . $auth1 . '" must be between 2 and 20 characters.']);
            exit;
        } elseif (strlen($auth2) < 2 || strlen($auth2) > 20) {
            echo json_encode(['status' => 'error', 'message' => 'Answer2 "' . $auth2 . '" must be between 2 and 20 characters.']);
            exit;
        } elseif (strlen($auth3) < 2 || strlen($auth3) > 20) {
            echo json_encode(['status' => 'error', 'message' => 'Answer3 "' . $auth3 . '" must be between 2 and 20 characters.']);
            exit;
        } else {
            // All validations passed - add your success code here
        }

        // Confirm password match
        if ($password !== $re_password) {
            echo json_encode(['status' => 'error', 'message' => 'Passwords do not match.']);
            exit;
        }

        // Check ID
        $check_id = $pdo_conn->prepare("SELECT COUNT(*) FROM signup WHERE id = :id");
        $check_id->execute([':id' => $id]);
        if ($check_id->fetchColumn() > 0) {
            echo json_encode(['status' => 'error', 'message' => 'ID already exists.']);
            exit;
        }

        // Check Email
        $check_email = $pdo_conn->prepare("SELECT COUNT(*) FROM signup WHERE email_address = :email");
        $check_email->execute([':email' => $email]);
        if ($check_email->fetchColumn() > 0) {
            echo json_encode(['status' => 'error', 'message' => 'Email already exists.']);
            exit;
        }

        // Check Username
        $check_username = $pdo_conn->prepare("SELECT COUNT(*) FROM signup WHERE username = :username LIMIT 1");
        $check_username->execute([':username' => $uname]);
        if ($check_username->fetchColumn() > 0) {
            echo json_encode(['status' => 'error', 'message' => 'Username already exists.']);
            exit;
        }

        // Check password
        $stmt = $pdo_conn->prepare("SELECT password FROM signup WHERE id = ?");
        $stmt->execute([$user_id]);
        $userHashes = $stmt->fetchAll(PDO::FETCH_COLUMN);

        foreach ($userHashes as $hash) {
            if (password_verify($password, $hash)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'You have used this password before. Please choose a new one.'
                ]);
                exit;
            }
        }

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

        $values = [
            // placeholder, variable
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
            ':password' => $hpass,
            ':auth1' => $hauth1,
            ':auth2' => $hauth2,
            ':auth3' => $hauth3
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
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
$pdo_conn = null;
