<?php 

$dbname = 'sistema_gestion';
$dbuser ='root';
$dbpass = '';
$host = '127.0.0.1';

try {
    $dbconexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8",$dbuser,$dbpass);
    $dbconexion -> setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    error_log($e->getMessage());
    echo "algo salio mal";
}

?>