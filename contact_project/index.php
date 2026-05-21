<?php include 'db.php'; ?>
<?php
$name = $email = $message = $filename = "";
$uploadSuccess = $dbSuccess = "";

//Form submitted
if($_SERVER["REQUEST_METHOD"] == "POST")
{
    function clean($data)
    {
        return htmlspecialchars(stripslashes(trim($data)));
    }

    $name = clean($_POST['name']);
    $email = clean($_POST['email']);
    $message = clean($_POST['message']);

    //handle file upload
    if(isset($_FILES['file']) && $_FILES['file']['error'] == 0)
    {
        $filename = basename($_FILES['file']['name']);
        $uploadPath = "upload/" . $filename;

        if(move_uploaded_file($_FILES['file']['tmp_name'], $uploadPath))
        {
            $uploadSuccess = "File uploaded successfully!";
        }
        else
        {
            $uploadSuccess = "File upload failed!";
        }
    }
}

//insert into DB
$stmt = $conn->prepare("INSERT INTO contacts (name,email,message,filename) VALUES(?,?,?,?)");

$stmt->bind_param("ssss",$name,$email,$message,$filename);

if($stmt->execute())
{

    $dbSuccess = "Contact saved!";

}
else{
    $dbSuccess = "Error: " . $conn->error;
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Contact Form</title>
    </head>
    <body style="font-family:Arial,sans-serif; margin: 30px;">

    <h2>Contact Form</h2>

    <!--Form-->
    <form method="post" enctype="multipart/form-data" action="">
        Name: <input type="text" name="name" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Message: <br> 
        <textarea name="message" rows="4" cols="40" required></textarea><br> <br>
        <input type="submit" value="Submit">
    </form>

    <!--Success/Failure Messages-->
    <?php

    if($uploadSuccess) echo "<p style='color:blue;'>$uploadSuccess</p>";
    if($dbSuccess) echo "<p style='color:green;'>$dbSuccess</p>";

    ?>

    <hr>

    <h3>Saved Contacts</h3>
    <?php
    $result = $conn->query("SELECT * FROM contacts ORDER BY id DESC");
    if($result->num_rows > 0)
    {
        while($row = $result->fetch_assoc())
        {
            echo "<strong>" . htmlspecialchars($row['name']) . "</strong><br>";
            echo "Email: " . htmlspecialchars($row['email']) . "<br>";
            echo "Message: " . /*n12br*/(htmlspecialchars($row['message'])) . "<br>";

            if($row['filename'])
            {
                echo "File: <a href='upload/" . $row['filename'] . "'target='_blank>" . 
                $row['filename'] . "</a><br>";
            }
            echo "<hr>";
        }
    }
    else
    {
        echo "No contact found.";
    }

    ?>

    </body>
</html>