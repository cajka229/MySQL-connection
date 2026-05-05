<?php
//variables
$username = $_POST["username"];
$passwords = $_POST["passwords"];
$email = $_POST["email"];

try {
    require_once "dbhinc.php"; //connecting to the file once, doesn't repeat if already connected

    $query="INSERT INTO users(username, passwords, email) VALUES (?, ?, ?);"; //MySQL line, without protection could be ($username, $passwords, $email) in last brackets

    $statement = $pdo->prepare($query);

    $statement->execute([$username, $passwords, $email]);

    $pdo = null;
    $statement = null;
    header("location:../index.php"); //updates page (?)
    die();
} catch (PDOException $e) { //$e is for error
    die("Failed: ". $e->getMessage());
}