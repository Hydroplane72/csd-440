<!--
    Author: Matthew Rozendaal
    Date: 2026-08-25
    Assignment: Module 6 - CSD-440
    Purpose: Define a MyInteger class with even/odd/prime checks plus a getter and setter, and test it with two instances and user input.
    -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matthew's MyInteger</title>
</head>

<body>
    <h1>MyInteger Demo</h1>

    <?php
    class MatthewMyInteger
    {
        private $value;

        public function __construct($value)
        {
            $this->value = $value;
        }

        public function getValue()
        {
            return $this->value;
        }

        public function setValue($value)
        {
            $this->value = $value;
        }

        public function isEven()
        {
            return $this->value % 2 === 0;
        }

        public function isOdd()
        {
            return !$this->isEven();
        }

        public function isPrime()
        {
            // primality only applies to whole numbers 2 and above
            if ($this->value < 2) {
                return false;
            }
            for ($i = 2; $i <= sqrt($this->value); $i++) {
                if ($this->value % $i === 0) {
                    return false;
                }
            }
            return true;
        }
    }

    // prints value, isEven, isOdd, and isPrime results for a MatthewMyInteger instance
    function printMyIntegerResults($myInteger)
    {
        echo "<ul>";
        echo "<li>Value: " . htmlspecialchars($myInteger->getValue()) . "</li>";
        echo "<li>isEven(): " . ($myInteger->isEven() ? "true" : "false") . "</li>";
        echo "<li>isOdd(): " . ($myInteger->isOdd() ? "true" : "false") . "</li>";
        echo "<li>isPrime(): " . ($myInteger->isPrime() ? "true" : "false") . "</li>";
        echo "</ul>";
    }
    ?>

    <h2>Test Examples</h2>

    <?php
    $firstInteger = new MatthewMyInteger(8);
    $secondInteger = new MatthewMyInteger(7);
    ?>
    <p>First instance (constructed with 8):</p>
    <?php printMyIntegerResults($firstInteger); ?>

    <p>Second instance (constructed with 7):</p>
    <?php printMyIntegerResults($secondInteger); ?>

    <?php
    // demonstrate the setter by changing the first instance's value
    $firstInteger->setValue(13);
    ?>
    <p>First instance after setValue(13):</p>
    <?php printMyIntegerResults($firstInteger); ?>

    <h2>Try Your Own Number</h2>

    <form method="post" action="">
        <label for="number">Enter an integer:</label>
        <input type="number" id="number" name="number" step="1"
            value="<?php echo htmlspecialchars($_POST["number"] ?? ""); ?>">
        <button type="submit">Check Number</button>
    </form>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <?php
        $userInput = $_POST["number"] ?? "";
        if ($userInput !== "" && filter_var($userInput, FILTER_VALIDATE_INT) !== false):
            $userInteger = new MatthewMyInteger((int) $userInput);
            ?>
            <p>Results for <?php echo htmlspecialchars($userInput); ?>:</p>
            <?php printMyIntegerResults($userInteger); ?>
        <?php else: ?>
            <p>Please enter a valid whole number.</p>
        <?php endif; ?>
    <?php endif; ?>

</body>

</html>