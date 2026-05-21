<!DOCTYPE html>
<html>
    <head>
        <title>PHP User Input</title>
    </head>
    <body>

        <form method="post" action="">
            Name: <input type="text" name="name">
            <input type="submit">
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST")
        {
            $name = htmlspecialchars($_POST['name']);

            echo "Hello, " . $name . "!";
        }
        ?>
    </body>
</html>