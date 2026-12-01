<?php

include_once __DIR__ . '/../../backend/config.php';
include_once BASE_PATH . 'backend/session.php';
include_once BASE_PATH . 'backend/conexiones/db_connection.php';

header('Content-Type: application/json; charset=utf-8');

try {

    $roles = [];
    $direcciones = [];
    $usuarios = [];

    /* ROLES */

    $sql = "
        SELECT
            id,
            nombre
        FROM roles
        WHERE estRegistro = 1
        ORDER BY nombre
    ";

    $rs = $conn->query($sql);

    while ($row = $rs->fetch_assoc()) {

        $roles[] = [
            'id' => (int)$row['id'],
            'nombre' => $row['nombre']
        ];

    }

    /* DIRECCIONES */

    $sql = "
        SELECT
            id,
            direccion
        FROM inrdireccion
        WHERE estRegistro = 1
        ORDER BY direccion
    ";

    $rs = $conn->query($sql);

    while ($row = $rs->fetch_assoc()) {

        $direcciones[] = [
            'id' => (int)$row['id'],
            'nombre' => $row['direccion']
        ];

    }

    /* USUARIOS */

    $sql = "
        SELECT
            id,
            nickname
        FROM users
        WHERE estRegistro = 1
        ORDER BY nickname
    ";

    $rs = $conn->query($sql);

    while ($row = $rs->fetch_assoc()) {

        $usuarios[] = [
            'id' => (int)$row['id'],
            'nombre' => $row['nickname']
        ];

    }

    echo json_encode([
        'success' => true,
        'roles' => $roles,
        'direcciones' => $direcciones,
        'usuarios' => $usuarios
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);

}

$conn->close();