<?php

include_once __DIR__ . '/../../backend/config.php';
include_once BASE_PATH . 'backend/session.php';
include_once BASE_PATH . 'backend/conexiones/db_connection.php';

header('Content-Type: application/json; charset=utf-8');

$menuId = isset($_GET['menu_id'])
    ? (int)$_GET['menu_id']
    : 0;

if ($menuId <= 0) {

    echo json_encode([
        'success' => false,
        'message' => 'Menú inválido'
    ]);

    exit;
}

$sql = "
    SELECT

        mr.id,
        mr.nombre,
        mr.descripcion,

        mr.rol_id,
        r.nombre rol_nombre,

        mr.direccion_id,
        d.direccion direccion_nombre,

        mr.user_id,
        u.nickname usuario_nombre,

        mr.efecto

    FROM menu_regla mr

    LEFT JOIN roles r
        ON r.id = mr.rol_id

    LEFT JOIN inrdireccion d
        ON d.id = mr.direccion_id

    LEFT JOIN users u
        ON u.id = mr.user_id

    WHERE mr.menu_id = ?
      AND mr.estRegistro = 1

    ORDER BY
        mr.nombre
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    'i',
    $menuId
);

$stmt->execute();

$rs =
    $stmt->get_result();

$reglas = [];

while (
    $row =
        $rs->fetch_assoc()
) {

    $reglas[] = [

        'id' =>
            (int)$row['id'],

        'nombre' =>
            $row['nombre'],

        'descripcion' =>
            $row['descripcion'],

        'rol_id' =>
            $row['rol_id']
                ? (int)$row['rol_id']
                : null,

        'rol_nombre' =>
            $row['rol_nombre'],

        'direccion_id' =>
            $row['direccion_id']
                ? (int)$row['direccion_id']
                : null,

        'direccion_nombre' =>
            $row['direccion_nombre'],

        'user_id' =>
            $row['user_id']
                ? (int)$row['user_id']
                : null,

        'usuario_nombre' =>
            $row['usuario_nombre'],

        'efecto' =>
            $row['efecto']

    ];

}

echo json_encode([
    'success' => true,
    'menu_id' => $menuId,
    'reglas' => $reglas
], JSON_UNESCAPED_UNICODE);

$stmt->close();
$conn->close();