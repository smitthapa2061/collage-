<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register your interest</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <?php
    //including connection variables  
    include 'dbconnect.php';

            try {
                $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password); //building a new connection object
                // set the PDO error mode to exception
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    if (!empty($_POST['firstname']) && !empty($_POST['surname']) && !empty($_POST['email']) && isset($_POST['terms'])) {
                        $terms = ($_POST['terms'] == 'yes') ? 1 : 0;
                        $stmt = $conn->prepare("INSERT INTO merchandise (firstname, surname, email, terms) VALUES (?, ?, ?, ?)");
                        $stmt->execute([$_POST['firstname'], $_POST['surname'], $_POST['email'], $terms]);
                        echo "Registration successful.";
                    } else {
                        echo "Please fill all required fields and accept terms.";
                    }
                } else {
                    echo "Invalid request method.";
                }

                }
            catch(PDOException $e)
                {
                echo $e->getMessage(); //If we are not successful we will see an error

                }


























                //made you look
        
        
        ?>
</div>
</body>
</html>