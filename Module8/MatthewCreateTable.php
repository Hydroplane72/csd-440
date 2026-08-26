<!--
    Author: Matthew Rozendaal
    Date: 2026-08-25
    Assignment: Module 8 - CSD-440
    Purpose: Connect to baseball_01 with MySQLi and create the pc_games table used to store PC game records.
    -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matthew's Create Table</title>
</head>

<body>
    <h1>Create Table</h1>

    <?php
    $host = "localhost";
    $user = "student1";
    $password = "pass";
    $database = "baseball_01";

    $conn = mysqli_connect($host, $user, $password, $database);
    if (!$conn) {
        die("<p>Connection failed: " . htmlspecialchars(mysqli_connect_error()) . "</p>");
    }

    // five columns beyond the primary key, mixing date, string, text, decimal, and integer types
    $sql = "CREATE TABLE IF NOT EXISTS pc_games (
        id INT AUTO_INCREMENT PRIMARY KEY,
        DateReleased DATE NOT NULL,
        Name VARCHAR(100) NOT NULL,
        Genre VARCHAR(50) NOT NULL,
        Description TEXT NOT NULL,
        CostToBuy DECIMAL(6,2) NOT NULL,
        HoursPlayed INT NOT NULL
    )";

    if (mysqli_query($conn, $sql)) {
        echo "<p>Table 'pc_games' was created successfully (or already existed).</p>";
    } else {
        echo "<p>Error creating table: " . htmlspecialchars(mysqli_error($conn)) . "</p>";
    }

    mysqli_close($conn);
    ?>

</body>

</html>
