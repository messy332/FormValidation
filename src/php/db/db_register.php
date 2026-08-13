<?php
session_start();                           // Start session for multi-step registration
header('Content-Type: application/json'); // Set JSON response format
try {
    // GET get_session — retrieve stored first-page data from session
    if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['get_session'])) {
        if (isset($_SESSION['registration_data'])) {
            echo json_encode(['status' => 'success', 'data' => $_SESSION['registration_data']]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No session data found']);
        }
        exit;
    }

    // POST store_session — store first page data in session
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['store_session'])) {
        $_SESSION['registration_data'] = [
            'id'             => htmlspecialchars(trim($_POST['id']             ?? '')),
            'first_name'     => htmlspecialchars(trim($_POST['first_name']     ?? '')),
            'middle_initial' => htmlspecialchars(trim($_POST['middle_initial'] ?? '')),
            'last_name'      => htmlspecialchars(trim($_POST['last_name']      ?? '')),
            'extension_name' => htmlspecialchars(trim($_POST['extension_name'] ?? '')),
            'sex'            => htmlspecialchars(trim($_POST['sex']            ?? '')),
            'birthdate'      => htmlspecialchars(trim($_POST['birthdate']      ?? '')),
            'age'            => htmlspecialchars(trim($_POST['age']            ?? '')),
            'email'          => htmlspecialchars(trim($_POST['email']          ?? '')),
            'username'       => htmlspecialchars(trim($_POST['username']       ?? '')),
            'password'       => trim($_POST['password']    ?? ''),
            're_password'    => trim($_POST['re_password'] ?? '')
        ];
        echo json_encode(['status' => 'success', 'message' => 'Data stored successfully']);
        exit;
    }

    // POST clear_session — remove stored registration data
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['clear_session'])) {
        if (isset($_SESSION['registration_data'])) {
            unset($_SESSION['registration_data']);
        }
        echo json_encode(['status' => 'success', 'message' => 'Session cleared']);
        exit;
    }

    // POST check_email — check across both signup and pending_registrations
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['check_email'])) {
        require_once __DIR__ . '/../db/db_connection.php';
        $response = ['valid' => false, 'exists' => false];
        $email = trim($_POST['email'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $response['error'] = 'Invalid email format.';
            echo json_encode($response);
            exit;
        }
        $check = $pdo_conn->prepare(
            "SELECT 1 FROM signup WHERE email_address = :email
             UNION ALL
             SELECT 1 FROM pending_registrations WHERE email_address = :email2
             LIMIT 1"
        );
        $check->execute([':email' => $email, ':email2' => $email]);
        $response['exists'] = (bool)$check->fetchColumn();
        $response['valid']  = true;
        echo json_encode($response);
        exit;
    }

    // POST check_username — check across both tables
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['check_username'])) {
        require_once __DIR__ . '/../db/db_connection.php';
        $response = ['valid' => true, 'exists' => false];
        $username = trim($_POST['username'] ?? '');
        $check = $pdo_conn->prepare(
            "SELECT 1 FROM signup WHERE BINARY username = :uname
             UNION ALL
             SELECT 1 FROM pending_registrations WHERE BINARY username = :uname2
             LIMIT 1"
        );
        $check->execute([':uname' => $username, ':uname2' => $username]);
        $response['exists'] = (bool)$check->fetchColumn();
        echo json_encode($response);
        exit;
    }

    // POST check_password — check against hashed passwords in signup only
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['check_password'])) {
        require_once __DIR__ . '/../db/db_connection.php';
        $response = ['valid' => true, 'exists' => false];
        $password = trim($_POST['password'] ?? '');
        $check = $pdo_conn->prepare("SELECT password FROM signup");
        $check->execute();
        foreach ($check->fetchAll(PDO::FETCH_COLUMN) as $existingHash) {
            if (password_verify($password, $existingHash)) {
                $response['exists'] = true;
                break;
            }
        }
        echo json_encode($response);
        exit;
    }

    // POST (main) — save registration data into pending_registrations (NOT signup)
    if ($_SERVER["REQUEST_METHOD"] == "POST"
        && !isset($_POST['check_email'])
        && !isset($_POST['check_username'])
        && !isset($_POST['check_password'])
        && !isset($_POST['store_session'])
        && !isset($_POST['clear_session'])
    ) {
        require_once __DIR__ . '/../db/db_connection.php';

        $session_data = $_SESSION['registration_data'] ?? [];

        $id       = htmlspecialchars(trim($session_data['id']             ?? $_POST['id']             ?? ''));
        $fname    = htmlspecialchars(trim($session_data['first_name']     ?? $_POST['first_name']     ?? ''));
        $mname    = htmlspecialchars(trim($session_data['middle_initial'] ?? $_POST['middle_initial'] ?? ''));
        $lname    = htmlspecialchars(trim($session_data['last_name']      ?? $_POST['last_name']      ?? ''));
        $ename    = htmlspecialchars(trim($session_data['extension_name'] ?? $_POST['extension_name'] ?? ''));
        $sex      = htmlspecialchars(trim($session_data['sex']            ?? $_POST['sex']            ?? ''));
        $birthdate= htmlspecialchars(trim($session_data['birthdate']      ?? $_POST['birthdate']      ?? ''));
        $age      = htmlspecialchars(trim($session_data['age']            ?? $_POST['age']            ?? ''));
        $purok    = htmlspecialchars(trim($_POST['purok']    ?? ''));
        $barangay = htmlspecialchars(trim($_POST['barangay'] ?? ''));
        $city     = htmlspecialchars(trim($_POST['city']     ?? ''));
        $province = htmlspecialchars(trim($_POST['province'] ?? ''));
        $country  = htmlspecialchars(trim($_POST['country']  ?? ''));
        $zipcode  = htmlspecialchars(trim($_POST['zipcode']  ?? ''));
        $email    = htmlspecialchars(trim($session_data['email']    ?? $_POST['email']    ?? ''));
        $uname    = htmlspecialchars(trim($session_data['username'] ?? $_POST['username'] ?? ''));
        $password = trim($session_data['password']    ?? $_POST['password']    ?? '');
        $auth1    = htmlspecialchars(trim($_POST['auth1'] ?? ''));
        $auth2    = htmlspecialchars(trim($_POST['auth2'] ?? ''));
        $auth3    = htmlspecialchars(trim($_POST['auth3'] ?? ''));

        // Hash credentials
        $hpass  = password_hash($password, PASSWORD_DEFAULT);
        $hauth1 = password_hash($auth1, PASSWORD_DEFAULT);
        $hauth2 = password_hash($auth2, PASSWORD_DEFAULT);
        $hauth3 = password_hash($auth3, PASSWORD_DEFAULT);

        // Create pending_registrations table if it doesn't exist yet
        $pdo_conn->exec("CREATE TABLE IF NOT EXISTS `pending_registrations` (
            `id` varchar(10) NOT NULL,
            `first_name` varchar(10) NOT NULL,
            `middle_initial` varchar(2) NOT NULL,
            `last_name` varchar(10) NOT NULL,
            `ex_name` varchar(10) NOT NULL,
            `sex` varchar(8) NOT NULL,
            `birthdate` date NOT NULL,
            `age` int(5) NOT NULL,
            `purok` varchar(10) NOT NULL,
            `barangay` varchar(10) NOT NULL,
            `city` varchar(10) NOT NULL,
            `province` varchar(15) NOT NULL,
            `country` varchar(15) NOT NULL,
            `zip_code` varchar(10) NOT NULL,
            `email_address` varchar(45) NOT NULL,
            `username` varchar(10) NOT NULL,
            `password` varchar(255) NOT NULL,
            `auth1` varchar(255) NOT NULL,
            `auth2` varchar(255) NOT NULL,
            `auth3` varchar(255) NOT NULL,
            `submitted_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

        $sql = "INSERT INTO `pending_registrations`
                    (`id`,`first_name`,`middle_initial`,`last_name`,`ex_name`,`sex`,
                     `birthdate`,`age`,`purok`,`barangay`,`city`,`province`,`country`,`zip_code`,
                     `email_address`,`username`,`password`,`auth1`,`auth2`,`auth3`)
                VALUES
                    (:id,:first_name,:middle_initial,:last_name,:ex_name,:sex,
                     :birthdate,:age,:purok,:barangay,:city,:province,:country,:zip_code,
                     :email_address,:username,:password,:auth1,:auth2,:auth3)";

        $stmt = $pdo_conn->prepare($sql);
        $stmt->bindValue(':id',             $id);
        $stmt->bindValue(':first_name',     $fname);
        $stmt->bindValue(':middle_initial', $mname);
        $stmt->bindValue(':last_name',      $lname);
        $stmt->bindValue(':ex_name',        $ename);
        $stmt->bindValue(':sex',            $sex);
        $stmt->bindValue(':birthdate',      $birthdate);
        $stmt->bindValue(':age',            $age);
        $stmt->bindValue(':purok',          $purok);
        $stmt->bindValue(':barangay',       $barangay);
        $stmt->bindValue(':city',           $city);
        $stmt->bindValue(':province',       $province);
        $stmt->bindValue(':country',        $country);
        $stmt->bindValue(':zip_code',       $zipcode);
        $stmt->bindValue(':email_address',  $email);
        $stmt->bindValue(':username',       $uname);
        $stmt->bindValue(':password',       $hpass);
        $stmt->bindValue(':auth1',          $hauth1);
        $stmt->bindValue(':auth2',          $hauth2);
        $stmt->bindValue(':auth3',          $hauth3);

        if ($stmt->execute()) {
            if (isset($_SESSION['registration_data'])) {
                unset($_SESSION['registration_data']);
            }
            echo json_encode(['status' => 'success', 'message' => 'Registration submitted. Awaiting admin approval.']);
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
?>
