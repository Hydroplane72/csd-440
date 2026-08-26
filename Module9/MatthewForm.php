<!--
    Author: Matthew Rozendaal
    Date: 2026-08-25
    Assignment: Module 9 - CSD-440
    Purpose: Connect to baseball_01 with MySQLi and provide a form to add a new record to the pc_games table.
    -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matthew's Add Game Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        form {
            max-width: 500px;
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 6px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            width: auto;
            margin-top: 15px;
            padding: 8px 16px;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>
    <h1>Add a PC Game</h1>
    <p><a href="MatthewIndex.php">Back to Index</a></p>

    <?php
    $host = "localhost";
    $user = "student1";
    $password = "pass";
    $database = "baseball_01";

    // only insert when the form has actually been submitted
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $dateReleased = trim($_POST["DateReleased"] ?? "");
        $name = trim($_POST["Name"] ?? "");
        $genre = trim($_POST["Genre"] ?? "");
        $description = trim($_POST["Description"] ?? "");
        $costToBuy = trim($_POST["CostToBuy"] ?? "");
        $hoursPlayed = trim($_POST["HoursPlayed"] ?? "");

        if ($dateReleased === "" || $name === "" || $genre === "" || $description === "" || $costToBuy === "" || $hoursPlayed === "") {
            echo "<p class=\"error\">All fields are required. Please fill out the entire form.</p>";
        } else {
            $conn = mysqli_connect($host, $user, $password, $database);
            if (!$conn) {
                die("<p class=\"error\">Connection failed: " . htmlspecialchars(mysqli_connect_error()) . "</p>");
            }

            $sql = "INSERT INTO pc_games (DateReleased, Name, Genre, Description, CostToBuy, HoursPlayed)
                    VALUES (?, ?, ?, ?, ?, ?)";
            $statement = mysqli_prepare($conn, $sql);
            $costToBuyValue = (float) $costToBuy;
            $hoursPlayedValue = (int) $hoursPlayed;
            mysqli_stmt_bind_param($statement, "ssssdi", $dateReleased, $name, $genre, $description, $costToBuyValue, $hoursPlayedValue);

            if (mysqli_stmt_execute($statement)) {
                echo "<p class=\"success\">'" . htmlspecialchars($name) . "' was added to the pc_games table.</p>";
            } else {
                echo "<p class=\"error\">Error inserting record: " . htmlspecialchars(mysqli_error($conn)) . "</p>";
            }

            mysqli_stmt_close($statement);
            mysqli_close($conn);
        }
    }
    ?>

    <form method="post" action="MatthewForm.php">
        <label for="DateReleased">Date Released:</label>
        <input type="date" id="DateReleased" name="DateReleased" required>

        <label for="Name">Name:</label>
        <input type="text" id="Name" name="Name" maxlength="100" required>

        <label for="Genre">Genre:</label>
        <input type="text" id="Genre" name="Genre" maxlength="50" required>

        <label for="Description">Description:</label>
        <textarea id="Description" name="Description" rows="4" required></textarea>

        <label for="CostToBuy">Cost To Buy:</label>
        <input type="number" id="CostToBuy" name="CostToBuy" step="0.01" min="0" required>

        <label for="HoursPlayed">Hours Played:</label>
        <input type="number" id="HoursPlayed" name="HoursPlayed" step="1" min="0" required>

        <input type="submit" value="Add Game">
    </form>

</body>

</html>
