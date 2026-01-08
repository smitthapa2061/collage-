<?php

//ensure users are logged in to access this page

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Search results</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
<div class="container">
<a href="." class="back-link">Back to index</a>
    <?php
        
            
            include 'dbconnect.php';
        
        try {
            $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password); //building a new connection object
            // set the PDO error mode to exception
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            //checking which form has been posted. If $_POST['participant'] exists and is equal to 1 then the user must be searching for individual participants. Otherwise they're searching for a team
            if (isset($_POST['participant']) && $_POST['participant'] == "1") {

                if (!empty($_POST['firstname_surname'])) {
                    $search = '%' . $_POST['firstname_surname'] . '%';
                    $stmt = $conn->prepare("SELECT * FROM participant WHERE firstname LIKE ? OR surname LIKE ?");
                    $stmt->execute([$search, $search]);
                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    if ($results) {
                        echo "<h2>Search Results for Participants:</h2>";
                        echo "<table border='1'>";
                        echo "<tr><th>ID</th><th>First Name</th><th>Surname</th><th>Email</th><th>Kills</th><th>Deaths</th><th>Team ID</th></tr>";
                        foreach ($results as $p) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($p['id']) . "</td>";
                            echo "<td>" . htmlspecialchars($p['firstname']) . "</td>";
                            echo "<td>" . htmlspecialchars($p['surname']) . "</td>";
                            echo "<td>" . htmlspecialchars($p['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($p['kills']) . "</td>";
                            echo "<td>" . htmlspecialchars($p['deaths']) . "</td>";
                            echo "<td>" . htmlspecialchars($p['team_id']) . "</td>";
                            echo "</tr>";
                        }
                        echo "</table>";
                    } else {
                        echo "No participants found.";
                    }
                } else {
                    echo "Please enter a name to search.";
                }
            }
            else{

                if (!empty($_POST['team'])) {
                    $search = '%' . $_POST['team'] . '%';
                    $stmt = $conn->prepare("SELECT * FROM team WHERE name LIKE ?");
                    $stmt->execute([$search]);
                    $team = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($team) {
                        echo "<h2>Team: " . htmlspecialchars($team['name']) . " (Location: " . htmlspecialchars($team['location']) . ")</h2>";
                        $stmt2 = $conn->prepare("SELECT * FROM participant WHERE team_id = ?");
                        $stmt2->execute([$team['id']]);
                        $members = $stmt2->fetchAll(PDO::FETCH_ASSOC);
                        if ($members) {
                            echo "<h3>Members:</h3>";
                            echo "<table border='1'>";
                            echo "<tr><th>ID</th><th>First Name</th><th>Surname</th><th>Email</th><th>Kills</th><th>Deaths</th></tr>";
                            $total_kills = 0;
                            $total_deaths = 0;
                            foreach ($members as $m) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($m['id']) . "</td>";
                                echo "<td>" . htmlspecialchars($m['firstname']) . "</td>";
                                echo "<td>" . htmlspecialchars($m['surname']) . "</td>";
                                echo "<td>" . htmlspecialchars($m['email']) . "</td>";
                                echo "<td>" . htmlspecialchars($m['kills']) . "</td>";
                                echo "<td>" . htmlspecialchars($m['deaths']) . "</td>";
                                echo "</tr>";
                                $total_kills += $m['kills'];
                                $total_deaths += $m['deaths'];
                            }
                            echo "</table>";
                            echo "<p>Total Kills: $total_kills</p>";
                            echo "<p>Total Deaths: $total_deaths</p>";
                        } else {
                            echo "No members found.";
                        }
                    } else {
                        echo "Team not found.";
                    }
                } else {
                    echo "Please enter a team name to search.";
                }
            }
            
               
            }
        catch(PDOException $e)
            {
                echo $e->getMessage(); //If we are not successful in connecting or running the query we will see an error
            }
        ?>
</div>
</body>
</html>