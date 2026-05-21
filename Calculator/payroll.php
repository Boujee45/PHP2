<?php
// Task 2: PHP Basic Operations

// Array of employees (Name => Basic Salary)
$employees = [
    ["name" => "Alice", "basic" => 32000],
    ["name" => "Brian", "basic" => 54000],
    ["name" => "Carol", "basic" => 28000],
];

// Table Header
echo "<table border='1' cellpadding='8'>";
echo "<tr>
        <th>Name</th>
        <th>Basic Salary</th>
        <th>Gross Salary</th>
        <th>Tax</th>
        <th>Net Salary</th>
      </tr>";

// Loop for 3 employees
foreach ($employees as $emp) {
    $name = $emp['name'];
    $basic = $emp['basic'];

    // Calculate allowances
    $house = 0.15 * $basic;
    $transport = 0.10 * $basic;
    $gross = $basic + $house + $transport;

    // Calculate tax
    if ($gross > 50000) {
        $tax = 0.10 * $gross;
    } elseif ($gross > 30000) {
        $tax = 0.05 * $gross;
    } else {
        $tax = 0;
    }

    // Calculate net salary
    $net = $gross - $tax;

    // Display in table row
    echo "<tr>
            <td>$name</td>
            <td>$basic</td>
            <td>$gross</td>
            <td>$tax</td>
            <td>$net</td>
          </tr>";
}

echo "</table>";
?>