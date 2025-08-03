<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$host = 'localhost';
$dbname = 'sensor_pir';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $data = json_decode(file_get_contents('php://input'), true);

    if (isset($data['id']) && isset($data['time']) && isset($data['value'])) {
        $detection_id = $data['id'];
        $time = $data['time'];
        $value = $data['value'];

        $sql = "INSERT INTO detecciones (detection_id, time, value) VALUES (:detection_id, :time, :value)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':detection_id' => $detection_id,
            ':time' => $time,
            ':value' => $value
        ]);

        echo json_encode(['status' => 'success', 'message' => 'Detección guardada']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Datos incompletos']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Error en la base de datos: ' . $e->getMessage()]);
}
?>