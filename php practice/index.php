<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" src="index.css">
    <title>Document</title>
</head>
<body>
    <?php
    //variables
    echo"Hello World<br>";
    $variable = 7;
    $test = true;
    $text = "something";
    $array = array(1, "3", true); //or
    $array2 = [1, "3", false]; //the same
    echo $text .PHP_EOL; //.PHP_EOL. between text pieces to end line
    echo "<br>"; // adds a break
    echo $variable;
    ?>

    <p> I wanna say <?php echo $text; ?></p>

    <h3>Sign Up</h3>
    <form action="includes/formhandler.inc.php" method="post">
        <input type="text" name="username" placeholder="Username">
        <input type="password" name="passwords" placeholder="Password">
        <input type="text" name="email" placeholder="Email">
        <button>Sign Up</button>
    </form>

</body>
</html>