<?php
$host = 'localhost';      // o la IP/host donde esté tu BD
$dbname = 'tiendaropaonline';  // nombre de tu base de datos
$username = 'root';       // usuario de la BD
$password = 'admin123';   // contraseña de la BD

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "¡Conexión exitosa a la base de datos!";
} catch(PDOException $e) {
    echo "Error al conectar con la base de datos: " . $e->getMessage();
}
?>
