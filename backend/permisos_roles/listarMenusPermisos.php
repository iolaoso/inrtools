<?php

include_once __DIR__ . '/../../backend/config.php';
include_once BASE_PATH . 'backend/session.php';
include_once BASE_PATH . 'backend/conexiones/db_connection.php';

header('Content-Type: application/json');

$sql = "select m.id,
            COALESCE(mp.titulo,'RAIZ') padre,
            m.titulo,
            COUNT(mr.id) total_reglas
        FROM menu m
        LEFT JOIN menu mp
            ON mp.id = m.id_padre
        LEFT JOIN menu_regla mr
            ON mr.menu_id = m.id
        AND mr.estRegistro = 1
        WHERE m.estRegistro = 1
        AND m.deletedAt IS NULL
        AND m.url IS NOT NULL
        AND TRIM(m.url) <> ''
        GROUP BY
            m.id,
            mp.titulo,
            m.titulo
        ORDER BY
            m.id";

$result = $conn->query($sql);

if (!$result) {

    echo json_encode([
        'success' => false,
        'message' => $conn->error
    ]);

    exit;

}

$menus = [];

while ($row = $result->fetch_assoc()) {

    $menus[] = [
        'id'           => (int)$row['id'],
        'padre'        => $row['padre'],
        'titulo'       => $row['titulo'],
        'total_reglas' => (int)$row['total_reglas']
    ];

}

/* KPI */

$kpiMenus = count($menus);

$rs = $conn->query("
    SELECT COUNT(*)
    total
    FROM menu_regla
    WHERE estRegistro = 1
");

$kpiReglas =
    (int)$rs->fetch_assoc()['total'];

$rs = $conn->query("
    SELECT COUNT(DISTINCT rol_id)
    total
    FROM menu_regla
    WHERE rol_id IS NOT NULL
    AND estRegistro = 1
");

$kpiRoles =
    (int)$rs->fetch_assoc()['total'];

$rs = $conn->query("
    SELECT COUNT(DISTINCT user_id)
    total
    FROM menu_regla
    WHERE user_id IS NOT NULL
    AND estRegistro = 1
");

$kpiUsuarios =
    (int)$rs->fetch_assoc()['total'];

echo json_encode([
    'success' => true,

    'kpis' => [
        'menus'    => $kpiMenus,
        'reglas'   => $kpiReglas,
        'roles'    => $kpiRoles,
        'usuarios' => $kpiUsuarios
    ],

    'menus' => $menus

], JSON_UNESCAPED_UNICODE);

$conn->close();