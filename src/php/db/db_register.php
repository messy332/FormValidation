<?php
header('Content-Type: application/json'); // JSON API connection
try {
    // Check first if use the post before display on the browser
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // To have a connection in the database
        require_once __DIR__ . '/../db/db_connection.php';

        // Validate required fields
        $required_fields = ['id', 'first_name', 'last_name', 'sex', 'birthdate', 'age', 'purok', 'barangay', 'city', 'province', 'country', 'zipcode', 'email', 'username', 'password', 're_password'];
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

        // Checker Conditions
        $NameFormat = '/^(?!.*([a-zA-Z])\1{2})[A-Z][a-z]*$/'; // Starts with capital, followed by lowercase letters
        $IdFormat = '/^\d{4}-\d{4}$/';
        $emailFormat = '/^(?!.*(.)\1{2})[a-zA-Z0-9._%+\-]+@gmail\.com$/';

        $validations = [
            [
                'condition' => !preg_match($IdFormat, $id) && strlen($id) !== 9,
                'message' => "ID \"$id\" must be in format XXXX-XXXX."
            ],

            [
                'condition' => !preg_match($NameFormat, $fname),
                'message' => "FirstName \"$fname\" must start with a capital letter followed by lowercase letters. Does Not Contain Numbers, Special Character and double space."
            ],

            [
                'condition' => strlen($fname) < 3 || strlen($fname) > 12,
                'message' => "FirstName \"$fname\" must be between 3 and 12 characters."
            ],

            [
                'condition' => !preg_match($NameFormat, $mname),
                'message' => "MiddleName \"$mname\" must start with a capital letter followed by lowercase letters. Does Not Contain Numbers, Special Character and double space."
            ],

            [
                'condition' => strlen($mname) < 3 || strlen($mname) > 12,
                'message' => "MiddleName \"$mname\" must be between 3 and 12 characters."
            ], 

            [
                'condition' => !preg_match($NameFormat, $lname),
                'message' => "LastName \"$lname\" must start with a capital letter followed by lowercase letters. Does Not Contain Numbers, Special Character and double space."
            ],

            [
                'condition' => strlen($lname) < 3 || strlen($lname) > 12,
                'message' => "LastName \"$lname\" must be between 3 and 12 characters."
            ],

            [
                'condition' => !preg_match($emailFormat, $email),
                'message' => "Email \"$email\" must be a valid Gmail address."
            ],

            [
                'condition' => !preg_match($NameFormat, $username),
                'message' => "FirstName \"$username\" must start with a capital letter followed by lowercase letters. Does Not Contain Numbers, Special Character and double space."
            ],

            [
                'condition' => strlen($username) < 3 || strlen($username) > 12,
                'message' => "Username \"$username\" must be between 3 and 12 characters."
            ]
        ];

        // Check validations
        foreach ($validations as $validation) {
            if ($validation['condition']) {
                echo json_encode(['status' => 'error', 'message' => $validation['message']]);
                exit;
            }
        }

        // Calculate age from Birthday
        $bdate = new DateTime($birthdate);
        $today = new DateTime();
        $age1 = $today->diff($bdate)->y;

        // ADD THIS to prevent storing under 18
        if ($age1 < 18) {
            echo json_encode(['status' => 'error', 'message' => 'Age "' . $age . '" must be 18 or older.']);
            exit; // This stops the database insertion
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

        // Check Password
        //Get all stored passwords from the database
        $hashes = $pdo_conn->query("SELECT `password` FROM signup")->fetchAll(PDO::FETCH_COLUMN);
        //Loop through each password hash to check if the new password already exists
        foreach ($hashes as $hash) {
            // Skip if the database value is not a string or empty
            if (!is_string($hash) || trim($hash) === '') {
                continue;
            }
            $hash = trim($hash); // remove extra spaces
            // Check if the password in the database looks like a hashed password
            // Hashed passwords usually start with $2y$, $argon2i$, or $argon2id$
            if (preg_match('/^\$(2y|argon2i|argon2id)\$/', $hash)) {
                // Extra check: if the hash is too short, it might be broken
                // if (strlen($hash) < 40) {
                //     echo json_encode([
                //         'status' => 'error',
                //         'message' => 'Password already exists.'
                //     ]);
                //     exit;
                // }
                // Compare the user's new password with the hashed password
                if (password_verify($password, $hash)) {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Password already exists.'
                    ]);
                    exit;
                }
            }
        }

        // Hashed Password
        $hpass = password_hash($password, PASSWORD_DEFAULT);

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
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
$pdo_conn = null;
