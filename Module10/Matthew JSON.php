<!--
    Author: Matthew Rozendaal
    Date: 2026-08-26
    Assignment: Module 10 - CSD-440
    Purpose: Validate the eight submitted fields from Matthew JSON Form.html, JSON-encode them, and display the result.
    -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matthew's JSON Output</title>
</head>

<body>

    <?php
    // allowed values for the favorite color dropdown, mirrors the options in Matthew JSON Form.html
    $allowedColors = array("Red", "Green", "Blue", "Purple", "Orange");

    // pull each field as submitted, defaulting to an empty string so isset() issues don't leak notices
    $fullName = trim($_POST["fullName"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $age = trim($_POST["age"] ?? "");
    $birthDate = trim($_POST["birthDate"] ?? "");
    $favoriteColor = trim($_POST["favoriteColor"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $city = trim($_POST["city"] ?? "");
    $comments = trim($_POST["comments"] ?? "");

    $errors = array();

    // required check: every field must be populated and correctly formatted
    if ($fullName === "") {
        $errors[] = "Full Name is required.";
    } elseif (!preg_match("/^[A-Za-z \-']+$/", $fullName)) {
        $errors[] = "Full Name may only contain letters, spaces, hyphens, and apostrophes.";
    }

    if ($email === "") {
        $errors[] = "Email Address is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email Address is not a valid email format.";
    }

    if ($age === "") {
        $errors[] = "Age is required.";
    } elseif (!ctype_digit($age) || (int) $age < 1 || (int) $age > 120) {
        $errors[] = "Age must be a whole number between 1 and 120.";
    }

    if ($birthDate === "") {
        $errors[] = "Birth Date is required.";
    } else {
        $parsedDate = DateTime::createFromFormat("Y-m-d", $birthDate);
        if (!$parsedDate || $parsedDate->format("Y-m-d") !== $birthDate) {
            $errors[] = "Birth Date must be a valid date (YYYY-MM-DD).";
        }
    }

    if ($favoriteColor === "") {
        $errors[] = "Favorite Color is required.";
    } elseif (!in_array($favoriteColor, $allowedColors, true)) {
        $errors[] = "Favorite Color must be one of the listed options.";
    }

    if ($phone === "") {
        $errors[] = "Phone Number is required.";
    } elseif (!preg_match("/^\d{3}-\d{3}-\d{4}$/", $phone)) {
        $errors[] = "Phone Number must be in the format xxx-xxx-xxxx.";
    }

    if ($city === "") {
        $errors[] = "City is required.";
    }

    if ($comments === "") {
        $errors[] = "Comments is required.";
    }

    // only encode to JSON once every field has passed validation
    $jsonOutput = null;
    if (empty($errors)) {
        $data = array(
            "fullName" => $fullName,
            "email" => $email,
            "age" => (int) $age,
            "birthDate" => $birthDate,
            "favoriteColor" => $favoriteColor,
            "phone" => $phone,
            "city" => $city,
            "comments" => $comments,
        );
        $jsonOutput = json_encode($data, JSON_PRETTY_PRINT);
        if ($jsonOutput === false) {
            $errors[] = "Failed to encode the submitted data as JSON: " . json_last_error_msg();
        }
    }
    ?>

    <?php if (empty($errors)): ?>
        <h1>Submission Encoded Successfully</h1>
        <p>Here is your data in JSON format:</p>
        <pre
            style="background:#f4f4f4; border:1px solid #ccc; padding:12px; max-width:600px;"><?php echo htmlspecialchars($jsonOutput); ?></pre>

        <h2>Field Summary</h2>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>Field</th>
                <th>Value</th>
            </tr>
            <tr>
                <td>Full Name</td>
                <td><?php echo htmlspecialchars($fullName); ?></td>
            </tr>
            <tr>
                <td>Email Address</td>
                <td><?php echo htmlspecialchars($email); ?></td>
            </tr>
            <tr>
                <td>Age</td>
                <td><?php echo htmlspecialchars($age); ?></td>
            </tr>
            <tr>
                <td>Birth Date</td>
                <td><?php echo htmlspecialchars($birthDate); ?></td>
            </tr>
            <tr>
                <td>Favorite Color</td>
                <td><?php echo htmlspecialchars($favoriteColor); ?></td>
            </tr>
            <tr>
                <td>Phone Number</td>
                <td><?php echo htmlspecialchars($phone); ?></td>
            </tr>
            <tr>
                <td>City</td>
                <td><?php echo htmlspecialchars($city); ?></td>
            </tr>
            <tr>
                <td>Comments</td>
                <td><?php echo nl2br(htmlspecialchars($comments)); ?></td>
            </tr>
        </table>
    <?php else: ?>
        <h1>There Was a Problem With Your Submission</h1>
        <p>Please go back and correct the following:</p>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
        <p><a href="Matthew JSON Form.html">Back to Form</a></p>
    <?php endif; ?>

</body>

</html>