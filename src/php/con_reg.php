<?php
'required_once connection.php';

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])){
    try{
        

        
    }catch(PDOException $e){
        die("Connection Failed!". $e->getMessage());

    }
}

?>
