<?php

error_reporting(E_ALL);
ini_set('display_errors', 'On');
ini_set('log_errors', 'On');

// Permitir solicitudes desde cualquier origen (CORS)
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');

// Conexión a la base de datos
$host = 'localhost';      
$dbname = 'tiendaropaonline'; 
$username = 'root';       
$password = 'admin123';          

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['message' => 'Error de conexión a la base de datos']);
    exit;
}

// Leer los datos enviados desde el formulario (JSON)
$data = json_decode(file_get_contents('php://input'), true);

$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';
$confirmPassword = $data['password_confirmation'] ?? '';

// Validaciones básicas
$errors = [];

if ($name === '') {
    $errors['name'] = ['El nombre es obligatorio.'];
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = ['El correo electrónico no es válido.'];
}

if (strlen($password) < 8) {
    $errors['password'] = ['La contraseña debe tener al menos 8 caracteres.'];
}

if ($password !== $confirmPassword) {
    $errors['password_confirmation'] = ['Las contraseñas no coinciden.'];
}

// Verificar si ya existe el correo
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->rowCount() > 0) {
    $errors['email'] = ['El correo ya está registrado.'];
}

// Si hay errores, los devolvemos
if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['errors' => $errors]);
    exit;
}

// Hashear la contraseña antes de guardar
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insertar el nuevo usuario en la base de datos
try {
    $insert = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $insert->execute([$name, $email, $hashedPassword]);

    echo json_encode(['message' => 'Usuario registrado con éxito.']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['message' => 'Error al guardar el usuario.']);
}
?>
