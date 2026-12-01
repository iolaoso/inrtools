<?php

include_once __DIR__ . '/../../backend/config.php';
include_once BASE_PATH . 'backend/session.php';
include_once BASE_PATH . 'backend/conexiones/db_connection.php';

header('Content-Type: application/json; charset=utf-8');

try {

    $input = json_decode(
        file_get_contents('php://input'),
        true
    );

    $id = (int)($input['id'] ?? 0);

    if ($id <= 0) {

        throw new Exception(
            'Regla inválida'
        );

    }

    $sql = "
        UPDATE menu_regla
        SET
            estRegistro = 0,
            UsrModifica = ?,
            FecModifica = NOW()
        WHERE id = ?
    ";

    $stmt =
        $conn->prepare($sql);

    $stmt->bind_param(
        'si',
        $nickname,
        $id
    );

    $stmt->execute();

    $stmt->close();

    echo json_encode([
        'success' => true,
        'message' => 'Regla eliminada correctamente'
    ]);

} catch (Exception $e) {

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);

}

$conn->close();