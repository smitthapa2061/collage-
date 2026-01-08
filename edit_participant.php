<?php

//ensure users are logged in to access this page

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Update participants score</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<a href="." class="back-link">Back to index</a>
    <?php
        
        //including connection variables   
        include 'dbconnect.php';

        try {
            if($_SERVER['REQUEST_METHOD'] == 'POST') //has the user submitted the form and edited the participant
            {
                //TODO - UPDATE section

                $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password); //building a new connection object
                // set the PDO error mode to exception
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                if (isset($_POST['id'], $_POST['kills'], $_POST['deaths'])) {
                    $stmt = $conn->prepare("UPDATE participant SET kills = ?, deaths = ? WHERE id = ?");
                    $stmt->execute([$_POST['kills'], $_POST['deaths'], $_POST['id']]);
                    echo "Updated successfully.";
                    // Redirect back to view
                    header("Location: view_participants_edit_delete.php");
                    exit();
                } else {
                    echo "Missing data.";
                }

            }
            else{
                //TODO - SELECT section

                $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password); //building a new connection object
                // set the PDO error mode to exception
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                if (isset($_GET['id'])) {
                    $stmt = $conn->prepare("SELECT * FROM participant WHERE id = ?");
                    $stmt->execute([$_GET['id']]);
                    $participant = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($participant) {
                        $firstname = $participant['firstname'];
                        $surname = $participant['surname'];
                        $kills = $participant['kills'];
                        $deaths = $participant['deaths'];
                        $id = $participant['id'];
                        include "edit_participant_form.php";
                    } else {
                        echo "Participant not found.";
                    }
                } else {
                    echo "No ID provided.";
                }
            }
        }
        catch(PDOException $e)
            {
                echo $e->getMessage(); //If we are not successful in connecting or running the query we will see an error
            }





























            /**
            * For the brave souls who get this far: You are the chosen ones,
            * the valiant knights of programming who toil away, without rest,
            * fixing our most awful code. To you, true saviors, kings of men,
            * I say this: never gonna give you up, never gonna let you down,
            * never gonna run around and desert you. Never gonna make you cry,
            * never gonna say goodbye. Never gonna tell a lie and hurt you.
            https://www.youtube.com/watch?v=dQw4w9WgXcQ
            


            */
        ?>
</div>
</body>
</html>