<!--
    Author: Matthew Rozendaal
    Date: 2026-08-18
    Assignment: Module 4 - CSD-440
    Purpose: Test six strings to determine whether each is a palindrome and display the results.
    -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matthew's Palindrome Tester</title>
</head>

<body>
    <h1>Palindrome Tester</h1>

    <?php
    // Checks whether a string reads the same forwards and backwards, ignoring case
    function isPalindrome($string)
    {
        $reversed = strrev($string);
        return strcasecmp($string, $reversed) === 0;
    }

    // three palindromes and three non-palindromes to test
    $testStrings = array("racecar", "level", "madam", "hello", "world", "palindrome");
    ?>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Original String</th>
            <th>Reversed String</th>
            <th>Result</th>
        </tr>
        <?php foreach ($testStrings as $testString): ?>
            <?php $reversedString = strrev($testString); ?>
            <tr>
                <td><?php echo $testString; ?></td>
                <td><?php echo $reversedString; ?></td>
                <td><?php echo isPalindrome($testString) ? "Palindrome" : "Not a Palindrome"; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>Test Your Own String</h2>
    <form method="post" action="">
        <label for="userInput">Enter a string:</label>
        <input type="text" id="userInput" name="userInput"
            value="<?php echo isset($_POST['userInput']) ? htmlspecialchars($_POST['userInput']) : ''; ?>">
        <button type="submit" name="checkButton">Check Palindrome</button>
    </form>

    <?php if (isset($_POST['checkButton']) && trim($_POST['userInput']) !== ''): ?>
        <?php $userString = $_POST['userInput']; ?>
        <?php $userReversed = strrev($userString); ?>
        <p>
            Original: <?php echo htmlspecialchars($userString); ?><br>
            Reversed: <?php echo htmlspecialchars($userReversed); ?><br>
            Result: <?php echo isPalindrome($userString) ? "Palindrome" : "Not a Palindrome"; ?>
        </p>
    <?php endif; ?>

</body>

</html>