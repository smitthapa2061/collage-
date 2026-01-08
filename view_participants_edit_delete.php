<?php

//ensure users are logged in to access this page

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>View participants</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="." class="back-link">Back to index</a>
        <h1>View all of the participants for edit or delete</h1>
    <?php
        
    //including connection variables   
    include 'dbconnect.php';
        
        try {
            $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password); //building a new connection object
            // set the PDO error mode to exception
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $conn->prepare("SELECT * FROM participant");
            $stmt->execute();
            $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);

            }
        catch(PDOException $e)
            {
            echo $e->getMessage(); //If we are not successful we will see an error
            }

        if (isset($participants) && !empty($participants)) {
            echo "<table border='1'>";
            echo "<tr><th>ID</th><th>First Name</th><th>Surname</th><th>Email</th><th>Kills</th><th>Deaths</th><th>Team ID</th><th>Actions</th></tr>";
            foreach ($participants as $p) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($p['id']) . "</td>";
                echo "<td>" . htmlspecialchars($p['firstname']) . "</td>";
                echo "<td>" . htmlspecialchars($p['surname']) . "</td>";
                echo "<td>" . htmlspecialchars($p['email']) . "</td>";
                echo "<td>" . htmlspecialchars($p['kills']) . "</td>";
                echo "<td>" . htmlspecialchars($p['deaths']) . "</td>";
                echo "<td>" . htmlspecialchars($p['team_id']) . "</td>";
                echo "<td><a href='edit_participant.php?id=" . $p['id'] . "'>Edit</a> | <a href='delete.php?id=" . $p['id'] . "'>Delete</a></td>";
                echo "</tr>";
            }
            echo "</table>";
        } elseif (isset($participants)) {
            echo "No participants found.";
        }
        ?>
    </div>
</body>
</html>