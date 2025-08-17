<?php
// To have a connection in the database
'required_once connection.php';

// Check first if use the post before display on the browser
    try{
        if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])){
            
            $id = trim($_POST('id'));
            $fname = trim($_POST('first_name'));
            $mname = trim($_POST('middle_name'));
            $lname = trim($_POST('last_name'));
            $ename = trim($_POST('extension_name'));
            $sex = trim($_POST('sex'));
            $birthdate = trim($_POST('birthdate'));
            $age = trim($_POST('age'));
            $purok = trim($_POST('purok'));
            $barangay = trim($_POST('barangay'));
            $city = trim($_POST('city'));
            $province = trim($_POST('province'));
            $country = trim($_POST('country'));
            $zipcode = trim($_POST('zipcode'));
            $email = trim($_POST('email'));
            $uname = trim($_POST('username'));
            $password = trim($_POST('password'));
            $repass = trim($_POST('re_password'));

            // Hashed Password
            $hpass=password_hash($password, PASSWORD_DEFAULT);

        }
    }catch(PDOException $e){
        die("Connection Failed!". $e->getMessage());

    }

?>
