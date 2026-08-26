<!--
    Author: Matthew Rozendaal
    Date: 2026-08-25
    Assignment: Module 7 - CSD-440
    Purpose: Validate the seven submitted fields from MatthewForm.html and display the data or a list of errors.
    -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matthew's Response</title>
</head>

<body>

    <?php
    // allowed values for the favorite color dropdown, mirrors the options in MatthewForm.html
    $allowedColors = array("Red", "Green", "Blue", "Purple", "Orange");

    // pull each field as submitted, defaulting to an empty string so isset() issues don't leak notices
    $fullName = trim($_POST["fullName"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $age = trim($_POST["age"] ?? "");
    $birthDate = trim($_POST["birthDate"] ?? "");
    $favoriteColor = trim($_POST["favoriteColor"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $comments = trim($_POST["comments"] ?? "");

    $errors = array();

    // required check: every field must be populated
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

    if ($comments === "") {
        $errors[] = "Comments is required.";
    }
    ?>

    <?php if (empty($errors)): ?>
        <h1>Thank You, <?php echo htmlspecialchars($fullName); ?>!</h1>
        <p>Your submission was received and validated successfully.</p>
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
    <?php endif; ?>

</body>

</html>