<?php
session_start();
ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    
</head>
<body>
    <?php
        
        include 'dbconnect.php';
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST'){
            echo "<script>console.log('Request method is POST');</script>";
            try {
                $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password); //building a new connection object
                // set the PDO error mode to exception
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                echo "<script>console.log('DB connection successful');</script>";

                if (isset($_POST['username']) && isset($_POST['password'])) {
                    echo "<script>console.log('Username: " . addslashes($_POST['username']) . "');</script>";
                    if ($_POST['username'] == 'admin' && $_POST['password'] == 'password123') {
                        echo "<script>console.log('Login successful, redirecting');</script>";
                        $_SESSION['loggedin'] = true;
                        header('Location: admin_menu.php');
                        exit();
                    } else {
                        echo "<script>console.log('Invalid credentials');</script>";
                        echo "Invalid credentials";
                    }
                } else {
                    echo "<script>console.log('Username or password not set');</script>";
                    echo "Username or password not provided";
                }

                }
            catch(PDOException $e)
                {
                echo "<script>console.log('DB Error: " . addslashes($e->getMessage()) . "');</script>";
                echo $e->getMessage(); //If we are not successful in connecting or running the query we will see an error
                }
        }
        else{
            echo "<script>console.log('Request method is not POST');</script>";
            echo "You're here by mistake" ;
        }
        echo "<script>console.log('End of PHP execution');</script>";
        ?>


</body>
</html>