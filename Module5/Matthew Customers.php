<!--
    Author: Matthew Rozendaal
    Date: 2026-08-25
    Assignment: Module 5 - CSD-440
    Purpose: Build an array of customers and use array functions to look up records by different fields.
    -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matthew's Customer Array</title>
</head>

<body>
    <h1>Customer List</h1>

    <?php
    // ten customers, each an associative array with the required fields
    $customers = array(
        array("firstName" => "James", "lastName" => "Anderson", "age" => 34, "phone" => "360-555-0101"),
        array("firstName" => "Maria", "lastName" => "Garcia", "age" => 27, "phone" => "360-555-0102"),
        array("firstName" => "David", "lastName" => "Smith", "age" => 45, "phone" => "360-555-0103"),
        array("firstName" => "Linda", "lastName" => "Nguyen", "age" => 52, "phone" => "360-555-0104"),
        array("firstName" => "Robert", "lastName" => "Johnson", "age" => 29, "phone" => "360-555-0105"),
        array("firstName" => "Susan", "lastName" => "Miller", "age" => 34, "phone" => "360-555-0106"),
        array("firstName" => "Michael", "lastName" => "Brown", "age" => 61, "phone" => "360-555-0107"),
        array("firstName" => "Karen", "lastName" => "Davis", "age" => 22, "phone" => "360-555-0108"),
        array("firstName" => "William", "lastName" => "Wilson", "age" => 38, "phone" => "360-555-0109"),
        array("firstName" => "Patricia", "lastName" => "Moore", "age" => 47, "phone" => "360-555-0110"),
    );
    ?>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Age</th>
            <th>Phone</th>
        </tr>
        <?php foreach ($customers as $customer): ?>
            <tr>
                <td><?php echo htmlspecialchars($customer["firstName"]); ?></td>
                <td><?php echo htmlspecialchars($customer["lastName"]); ?></td>
                <td><?php echo htmlspecialchars($customer["age"]); ?></td>
                <td><?php echo htmlspecialchars($customer["phone"]); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>Find Customer Records</h2>

    <?php
    // look up a customer by last name using array_column() + array_search()
    $lastNameToFind = "Nguyen";
    $lastNames = array_column($customers, "lastName");
    $foundIndex = array_search($lastNameToFind, $lastNames);
    $foundByLastName = $foundIndex !== false ? $customers[$foundIndex] : null;
    ?>
    <p>Search by last name "<?php echo htmlspecialchars($lastNameToFind); ?>":</p>
    <?php if ($foundByLastName): ?>
        <p><?php echo htmlspecialchars($foundByLastName["firstName"] . " " . $foundByLastName["lastName"]
            . ", age " . $foundByLastName["age"] . ", phone " . $foundByLastName["phone"]); ?></p>
    <?php else: ?>
        <p>No customer found with that last name.</p>
    <?php endif; ?>

    <?php
    // find every customer over a given age using array_filter()
    $ageThreshold = 40;
    $olderCustomers = array_filter($customers, function ($customer) use ($ageThreshold) {
        return $customer["age"] > $ageThreshold;
    });
    ?>
    <p>Customers older than <?php echo $ageThreshold; ?>:</p>
    <ul>
        <?php foreach ($olderCustomers as $customer): ?>
            <li><?php echo htmlspecialchars($customer["firstName"] . " " . $customer["lastName"]
                . " (age " . $customer["age"] . ")"); ?></li>
        <?php endforeach; ?>
    </ul>

    <?php
    // sort a copy of the customers by age using usort(), and get the extremes with min()/max()
    $sortedByAge = $customers;
    usort($sortedByAge, function ($firstCustomer, $secondCustomer) {
        return $firstCustomer["age"] <=> $secondCustomer["age"];
    });
    $ages = array_column($customers, "age");
    ?>
    <p>Customers sorted by age (youngest to oldest):</p>
    <ul>
        <?php foreach ($sortedByAge as $customer): ?>
            <li><?php echo htmlspecialchars($customer["firstName"] . " " . $customer["lastName"]
                . " (age " . $customer["age"] . ")"); ?></li>
        <?php endforeach; ?>
    </ul>
    <p>Youngest age: <?php echo min($ages); ?> | Oldest age: <?php echo max($ages); ?></p>

    <?php
    // look up a customer by phone number using array_search() on the phone column
    $phoneToFind = "360-555-0107";
    $phones = array_column($customers, "phone");
    $phoneIndex = array_search($phoneToFind, $phones);
    $foundByPhone = $phoneIndex !== false ? $customers[$phoneIndex] : null;
    ?>
    <p>Search by phone number "<?php echo htmlspecialchars($phoneToFind); ?>":</p>
    <?php if ($foundByPhone): ?>
        <p><?php echo htmlspecialchars($foundByPhone["firstName"] . " " . $foundByPhone["lastName"]
            . ", age " . $foundByPhone["age"]); ?></p>
    <?php else: ?>
        <p>No customer found with that phone number.</p>
    <?php endif; ?>

</body>

</html>