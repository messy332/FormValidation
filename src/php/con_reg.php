<?php
// To have a connection in the database
'required_once connection.php';

// Check first if use the post before display on the browser
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])){
    try{
        


        
    }catch(PDOException $e){
        die("Connection Failed!". $e->getMessage());

    }
}

?>
