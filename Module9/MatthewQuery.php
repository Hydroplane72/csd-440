<!--
    Author: Matthew Rozendaal
    Date: 2026-08-25
    Assignment: Module 9 - CSD-440
    Purpose: Connect to baseball_01 with MySQLi and let the user search the pc_games table using a form.
    -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matthew's Query Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        form {
            max-width: 500px;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 6px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            width: auto;
            margin-top: 15px;
            padding: 8px 16px;
        }

        table {
            border-collapse: collapse;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>
    <h1>Search PC Games</h1>
    <p><a href="MatthewIndex.php">Back to Index</a></p>

    <?php
    $host = "localhost";
    $user = "student1";
    $password = "pass";
    $database = "baseball_01";

    // read whatever filters the user filled in; every field is optional
    $name = trim($_GET["Name"] ?? "");
    $genre = trim($_GET["Genre"] ?? "");
    $minCost = trim($_GET["MinCost"] ?? "");
    $maxCost = trim($_GET["MaxCost"] ?? "");
    $minHours = trim($_GET["MinHours"] ?? "");
    $maxHours = trim($_GET["MaxHours"] ?? "");
    $submitted = isset($_GET["submitted"]);
    ?>

    <form method="get" action="MatthewQuery.php">
        <input type="hidden" name="submitted" value="1">

        <label for="Name">Name contains:</label>
        <input type="text" id="Name" name="Name" value="<?php echo htmlspecialchars($name); ?>">

        <label for="Genre">Genre contains:</label>
        <input type="text" id="Genre" name="Genre" value="<?php echo htmlspecialchars($genre); ?>">

        <label for="MinCost">Min Cost To Buy:</label>
        <input type="number" id="MinCost" name="MinCost" step="0.01" min="0"
            value="<?php echo htmlspecialchars($minCost); ?>">

        <label for="MaxCost">Max Cost To Buy:</label>
        <input type="number" id="MaxCost" name="MaxCost" step="0.01" min="0"
            value="<?php echo htmlspecialchars($maxCost); ?>">

        <label for="MinHours">Min Hours Played:</label>
        <input type="number" id="MinHours" name="MinHours" step="1" min="0"
            value="<?php echo htmlspecialchars($minHours); ?>">

        <label for="MaxHours">Max Hours Played:</label>
        <input type="number" id="MaxHours" name="MaxHours" step="1" min="0"
            value="<?php echo htmlspecialchars($maxHours); ?>">

        <input type="submit" value="Search">
    </form>

    <?php if ($submitted):
        $conn = mysqli_connect($host, $user, $password, $database);
        if (!$conn) {
            die("<p class=\"error\">Connection failed: " . htmlspecialchars(mysqli_connect_error()) . "</p>");
        }

        // build the WHERE clause only from the filters the user actually provided
        $conditions = array();
        $types = "";
        $params = array();

        if ($name !== "") {
            $conditions[] = "Name LIKE ?";
            $types .= "s";
            $params[] = "%" . $name . "%";
        }
        if ($genre !== "") {
            $conditions[] = "Genre LIKE ?";
            $types .= "s";
            $params[] = "%" . $genre . "%";
        }
        if ($minCost !== "") {
            $conditions[] = "CostToBuy >= ?";
            $types .= "d";
            $params[] = (float) $minCost;
        }
        if ($maxCost !== "") {
            $conditions[] = "CostToBuy <= ?";
            $types .= "d";
            $params[] = (float) $maxCost;
        }
        if ($minHours !== "") {
            $conditions[] = "HoursPlayed >= ?";
            $types .= "i";
            $params[] = (int) $minHours;
        }
        if ($maxHours !== "") {
            $conditions[] = "HoursPlayed <= ?";
            $types .= "i";
            $params[] = (int) $maxHours;
        }

        $sql = "SELECT DateReleased, Name, Genre, Description, CostToBuy, HoursPlayed FROM pc_games";
        if (count($conditions) > 0) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        $sql .= " ORDER BY id";

        $statement = mysqli_prepare($conn, $sql);
        if (count($params) > 0) {
            mysqli_stmt_bind_param($statement, $types, ...$params);
        }
        mysqli_stmt_execute($statement);
        $result = mysqli_stmt_get_result($statement);

        if (!$result) {
            echo "<p class=\"error\">Error querying table: " . htmlspecialchars(mysqli_error($conn)) . "</p>";
        } elseif (mysqli_num_rows($result) === 0) {
            echo "<p>No matching rows found in 'pc_games'.</p>";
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

        mysqli_stmt_close($statement);
        mysqli_close($conn);
    endif;
    ?>

</body>

</html>