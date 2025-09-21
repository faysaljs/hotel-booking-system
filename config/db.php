<?php
define("HOST", "localhost");
define("DBNAME", "hotel_booking");
define("PASSWORD", "");
define("USER", "root");


try{
    $pdo = new PDO("mysql:localhost="."HOST".";dbname=".DBNAME."", USER, PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
    echo "connect error". $e->getMessage();
}
