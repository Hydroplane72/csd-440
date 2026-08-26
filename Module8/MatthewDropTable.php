<!--
    Author: Matthew Rozendaal
    Date: 2026-08-25
    Assignment: Module 8 - CSD-440
    Purpose: Connect to baseball_01 with MySQLi and drop the pc_games table.
    -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matthew's Drop Table</title>
</head>

<body>
    <h1>Drop Table</h1>

    <?php
    $host = "localhost";
    $user = "student1";
    $password = "pass";
    $database = "baseball_01";

    $conn = mysqli_connect($host, $user, $password, $database);
    if (!$conn) {
        die("<p>Connection failed: " . htmlspecialchars(mysqli_connect_error()) . "</p>");
    }

    $sql = "DROP TABLE IF EXISTS pc_games";
    if (mysqli_query($conn, $sql)) {
        echo "<p>Table 'pc_games' was dropped successfully (or did not exist).</p>";
    } else {
        echo "<p>Error dropping table: " . htmlspecialchars(mysqli_error($conn)) . "</p>";
    }

    mysqli_close($conn);
    ?>

</body>

</html>
