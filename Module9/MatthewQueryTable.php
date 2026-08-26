<!--
    Author: Matthew Rozendaal
    Date: 2026-08-25
    Assignment: Module 8 - CSD-440
    Purpose: Connect to baseball_01 with MySQLi and query the pc_games table to display all records.
    -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matthew's Query Table</title>
</head>

<body>
    <h1>PC Games</h1>

    <?php
    $host = "localhost";
    $user = "student1";
    $password = "pass";
    $database = "baseball_01";

    $conn = mysqli_connect($host, $user, $password, $database);
    if (!$conn) {
        die("<p>Connection failed: " . htmlspecialchars(mysqli_connect_error()) . "</p>");
    }

    $sql = "SELECT DateReleased, Name, Genre, Description, CostToBuy, HoursPlayed FROM pc_games ORDER BY id";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        echo "<p>Error querying table: " . htmlspecialchars(mysqli_error($conn)) . "</p>";
    } elseif (mysqli_num_rows($result) === 0) {
        echo "<p>No rows found in 'pc_games'. Run MatthewPopulateTable.php first.</p>";
    } else {
        ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>Date Released</th>
                <th>Name</th>
                <th>Genre</th>
                <th>Description</th>
                <th>Cost To Buy</th>
                <th>Hours Played</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["DateReleased"]); ?></td>
                    <td><?php echo htmlspecialchars($row["Name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["Genre"]); ?></td>
                    <td><?php echo htmlspecialchars($row["Description"]); ?></td>
                    <td>$<?php echo htmlspecialchars(number_format((float) $row["CostToBuy"], 2)); ?></td>
                    <td><?php echo htmlspecialchars($row["HoursPlayed"]); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
        <?php
    }

    mysqli_close($conn);
    ?>

</body>

</html>