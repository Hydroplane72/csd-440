<!--
    Author: Matthew Rozendaal
    Date: 2026-08-17
    Assignment: Module 3 - CSD-440
    Purpose: Display a two-dimensional HTML table where each cell is the sum of two random numbers, computed by an external function.
    -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matthew's Random Number Sum Table</title>
</head>

<body>
    <h1>Random Number Sum Table</h1>

    <table border="1" cellpadding="8" cellspacing="0">
        <?php
        require_once 'sumFunction.php';

        // random number of rows and columns for the two-dimensional table
        $rows = rand(2, 8);
        $cols = rand(2, 8);
        ?>
        <?php for ($row = 0; $row < $rows; $row++): ?>
            <tr>
                <?php for ($col = 0; $col < $cols; $col++): ?>
                    <td><?php echo getCellValue(rand(1, 100), rand(1, 100)); ?></td>
                <?php endfor; ?>
            </tr>
        <?php endfor; ?>
    </table>

</body>

</html>