<!--
    Author: Matthew Rozendaal
    Date: 2026-08-25
    Assignment: Module 8 - CSD-440
    Purpose: Connect to baseball_01 with MySQLi and populate the pc_games table with sample PC game records.
    -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matthew's Populate Table</title>
</head>

<body>
    <h1>Populate Table</h1>

    <?php
    $host = "localhost";
    $user = "student1";
    $password = "pass";
    $database = "baseball_01";

    $conn = mysqli_connect($host, $user, $password, $database);
    if (!$conn) {
        die("<p>Connection failed: " . htmlspecialchars(mysqli_connect_error()) . "</p>");
    }

    // eight sample PC games: DateReleased, Name, Genre, Description, CostToBuy, HoursPlayed
    $games = array(
        array("2015-05-19", "The Witcher 3: Wild Hunt", "RPG", "Open-world fantasy RPG following monster hunter Geralt of Rivia.", 39.99, 120),
        array("2020-12-10", "Cyberpunk 2077", "RPG", "Open-world action RPG set in the dystopian Night City.", 29.99, 65),
        array("2018-10-26", "Red Dead Redemption 2", "Action-Adventure", "Open-world western following outlaw Arthur Morgan.", 59.99, 90),
        array("2011-11-11", "The Elder Scrolls V: Skyrim", "RPG", "Open-world fantasy RPG set in the province of Skyrim.", 19.99, 200),
        array("2016-08-09", "Stardew Valley", "Simulation", "Farming simulation game where players build a farm from scratch.", 14.99, 150),
        array("2013-09-17", "Grand Theft Auto V", "Action", "Open-world crime game following three protagonists in Los Santos.", 29.99, 80),
        array("2019-04-26", "Mortal Kombat 11", "Fighting", "Tournament-style fighting game with a cast of iconic characters.", 24.99, 30),
        array("2017-03-03", "Legend of Zelda: Breath of the Wild", "Adventure", "Open-world adventure game exploring the kingdom of Hyrule.", 59.99, 100),
    );

    $sql = "INSERT INTO pc_games (DateReleased, Name, Genre, Description, CostToBuy, HoursPlayed)
            VALUES (?, ?, ?, ?, ?, ?)";
    $statement = mysqli_prepare($conn, $sql);

    $rowsInserted = 0;
    foreach ($games as $game) {
        mysqli_stmt_bind_param($statement, "ssssdi", $game[0], $game[1], $game[2], $game[3], $game[4], $game[5]);
        if (mysqli_stmt_execute($statement)) {
            $rowsInserted++;
        }
    }

    mysqli_stmt_close($statement);

    echo "<p>" . $rowsInserted . " of " . count($games) . " rows inserted into 'pc_games'.</p>";

    mysqli_close($conn);
    ?>

</body>

</html>
