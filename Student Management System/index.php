<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
</head>
<body>
    <h2>Student Registration Form</h2>
    <form action="students.php" method="post">
        <label for="regNo">Registration Number:</label><br>
        <input type="text" id="regNo" name="regNo" required><br>

        <label for="name">Full Name:</label><br>
        <input type="text" id="name" name="name" required><br>

        <label for="course">Course:</label><br>
        <input type="text" id="course" name="course" required><br>

        <input type="submit" name="action" value="Create">
        <input type="submit" name="action" value="Update">
        <input type="submit" name="action" value="Delete">
    </form>
    <hr>
    
    <h2>Saved Records</h2>
    <?php include 'students.php'?>;
</body>
</html>