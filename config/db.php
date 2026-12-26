<?php 

$host = 'localhost';
$port ='3307';
$dbname ='mediatheque';
$user ='root';
$pass ='';

$dsn ="mysql:host=$host;port=3307;dbname=$dbname;charset=utf8mb4";

try {
    $pdo = new PDO($dsn ,$user ,$pass,[
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}catch(PDOException $e){
    die("Erreur de connexion :" . $e->getMessage());

}

?>