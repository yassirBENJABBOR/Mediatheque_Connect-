<?php 

$host = "localhost";
$dbname = "mediatheque";
$user ="root";
$pass ="";

$dsn ="mysql:host=$host;port=3307;dbname=$dbname;charset=utf8mb4";

try{
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

} catch (PDOException $e) {
    error_log('Erreur PDO : ' . $e->getMessage(), 3, __DIR__ . '/../logs/errors.log');
    die('probleme de connexion avec data base');

}
?>