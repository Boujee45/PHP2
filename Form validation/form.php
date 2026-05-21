<?php
    if($_POST)
    {
        echo "Name: " . htmlspecialchars(stripslashes( $_POST["name"])) ."<br>";
        echo "Email: " . $_POST["email"] . "<br> <br>";
    }

    if($_POST)
    {
        $email = $_POST["email"];

        if(empty($email))
        {
            echo "Email is required!";            
        }
        elseif(!filter_var($email,FILTER_VALIDATE_EMAIL))
        {
            echo "Invalid email format!";
        }
        else{
            echo "Valid email: $email";
        }
    }

    $conn = new mysqli("localhost","root","","mydb");

    if(isset($_POST['submit']))
    {
        $name = $_POST['name'];
        $file = $_FILES['file']['name'];
        move_uploaded_file($_FILES['file']['tmp_name'], "upload/$file");

        $conn->query("INSERT INTO contacts(name, filename) VALUES('$name','$file')");
        echo "Saved!";
    }

?>