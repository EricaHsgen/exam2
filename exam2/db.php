<?php
    $DB_HOST = "localhost";
    $DB_NAME = "exam2";
    $DB_USER = "root";
    $DB_PASS = "";

    function db(){
        global $DB_HOST, $DB_NAME, $DB_USER, $DB_PASS;

        try{
            $dsn = "mysql:host=$DB_HOST; dbname=$DB_NAME";
            return new PDO($dsn, $DB_USER, $DB_PASS);
        } catch(Exception $e) {
            echo("Failed to connect: " . $e -> getMessage() . "\n");
        }

    }
?>