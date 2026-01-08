<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Delete participant</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <?php
       
    include 'dbconnect.php';

            try {
                $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password); //building a new connection object
                // set the PDO error mode to exception
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                if (isset($_GET['id'])) {
                    $stmt = $conn->prepare("DELETE FROM participant WHERE id = ?");
                    $stmt->execute([$_GET['id']]);
                    echo "Deleted successfully.";
                    // Redirect back
                    header("Location: view_participants_edit_delete.php");
                    exit();
                } else {
                    echo "No ID provided.";
                }

                }
            catch(PDOException $e)
                {
                // put the error stuff here
                }

        
        
        ?>
</div>
</body>
</html>