<?php
// Define the file to store records
$filename = "students.txt";

// Function to save a record
function saveRecord($regNo, $name, $course) {
    global $filename;
    $records = getRecords();

    // Check if record already exists with the same Registration Number
    foreach ($records as $record) {
        if ($record['regNo'] === $regNo) {
            return "Error: Registration Number already exists!";
        }
    }

    // Append to the file
    $records[] = ['regNo' => $regNo, 'name' => $name, 'course' => $course];
    writeRecordsToFile($records);

    return "Record created successfully!";
}

// Function to fetch all records
function getRecords() {
    global $filename;
    $records = [];

    // Read file and parse data
    if (file_exists($filename)) {
        $fileData = file_get_contents($filename);
        $lines = explode("\n", trim($fileData));
        foreach ($lines as $line) {
            $parts = explode(",", $line);
            if (count($parts) === 3) {
                $records[] = ['regNo' => $parts[0], 'name' => $parts[1], 'course' => $parts[2]];
            }
        }
    }
    return $records;
}

// Function to update a record
function updateRecord($regNo, $name, $course) {
    global $filename;
    $records = getRecords();
    $recordFound = false;

    // Update the record
    foreach ($records as &$record) {
        if ($record['regNo'] === $regNo) {
            $record['name'] = $name;
            $record['course'] = $course;
            $recordFound = true;
            break;
        }
    }

    // Write updated records back to the file
    if ($recordFound) {
        writeRecordsToFile($records);
        return "Record updated successfully!";
    } else {
        return "Error: Record not found!";
    }
}

// Function to delete a record
function deleteRecord($regNo) {
    global $filename;
    $records = getRecords();
    $newRecords = [];

    // Filter records excluding the one to delete
    $recordFound = false;
    foreach ($records as $record) {
        if ($record['regNo'] === $regNo) {
            $recordFound = true;
        } else {
            $newRecords[] = $record;
        }
    }

    // Write updated records back to the file
    if ($recordFound) {
        writeRecordsToFile($newRecords);
        return "Record deleted successfully!";
    } else {
        return "Error: Record not found!";
    }
}

// Function to write data to the file
function writeRecordsToFile($records) {
    global $filename;
    $file = fopen($filename, "w");
    foreach ($records as $record) {
        fwrite($file, implode(",", $record) . "\n");
    }
    fclose($file);
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $regNo = trim($_POST['regNo']);
    $name = trim($_POST['name']);
    $course = trim($_POST['course']);
    $message = "";

    if ($action === 'Create') {
        $message = saveRecord($regNo, $name, $course);
    } elseif ($action === 'Update') {
        $message = updateRecord($regNo, $name, $course);
    } elseif ($action === 'Delete') {
        $message = deleteRecord($regNo);
    }

    echo "<p>$message</p>";
}

// Display records in table
$records = getRecords();
if (count($records) > 0) {
    echo "<table border='1'>";
    echo "<tr><th>Registration Number</th><th>Name</th><th>Course</th></tr>";
    foreach ($records as $record) {
        echo "<tr><td>{$record['regNo']}</td><td>{$record['name']}</td><td>{$record['course']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p>No records found.</p>";
}
?>

