<?php
    //require_once("db.php");
    session_start();
    include 'db.php';

    if ($_SERVER['REQUEST_METHOD'] == 'POST'){
        $name   = $_POST['name'];
        $email  = $_POST['email'];

        $query  = "INSERT INTO "
    }
?>