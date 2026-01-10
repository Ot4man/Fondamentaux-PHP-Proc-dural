<?php
$host ="localhost";
$dbname= "shop_db";
$username ="root";
$password ="";

try{
    $pdo =new PDO(
        "mysql:host=$host;
        dbname=$dbname;
        charset=utf8",
        $username,
        $password
    );

    echo "Btata base connected ";

}catch(PDOException $e){
    die("connection not btata".$e->getMessage());
}