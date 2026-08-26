<!--
    Author: Matthew Rozendaal
    Date: 2026-08-25
    Assignment: Module 8 - CSD-440
    Purpose: Connect to the MySQL server with MySQLi and create the baseball_01 database if it does not already exist.
    -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matthew's Create Database</title>
</head>

<body>
    <h1>Create Database</h1>

    <?php
    $host = "localhost";
    $user = "student1";
    $password = "pass";
    $databaseName = "baseball_01";

    // connect to the server without selecting a database, since the database may not exist yet
    $conn = mysqli_connect($host, $user, $password);
    if (!$conn) {
        die("<p>Connection failed: " . htmlspecialchars(mysqli_connect_error()) . "</p>");
    }

    $sql = "CREATE DATABASE IF NOT EXISTS $databaseName";
    if (mysqli_query($conn, $sql)) {
        echo "<p>Database '" . htmlspecialchars($databaseName) . "' is ready to use.</p>";
    } else {
        echo "<p>Error creating database: " . htmlspecialchars(mysqli_error($conn)) . "</p>";
    }

    mysqli_close($conn);
    ?>

</body>

</html>
