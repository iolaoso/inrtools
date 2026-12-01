<?php

include_once __DIR__ . '/../../backend/config.php';
include_once BASE_PATH . 'backend/session.php';
include_once BASE_PATH . 'backend/conexiones/db_connection.php';

header('Content-Type: application/json; charset=utf-8');

try {

    $sql = "SELECT DISTINCT
                u.id,
                u.nickname,
                p.nombre,
                d.direccion,
                m.id menu_id,
                m.titulo menu,
                mr.id regla_id,
                mr.nombre regla,
                mr.efecto
            FROM users u
            INNER JOIN personas p ON p.id = u.persona_id
            LEFT JOIN inrdireccion d ON d.id = p.inrdireccion_id
            LEFT JOIN user_roles ur ON ur.user_id = u.id
            LEFT JOIN menu_regla mr ON (mr.user_id = u.id 
                                        OR (mr.direccion_id = p.inrdireccion_id AND mr.rol_id IS NULL) 
                                        OR (mr.rol_id = ur.rol_id AND mr.direccion_id IS NULL)
                                        OR (mr.rol_id = ur.rol_id AND mr.direccion_id = p.inrdireccion_id))
            LEFT JOIN menu m ON m.id = mr.menu_id
            WHERE mr.estRegistro = 1 AND mr.efecto = 'ALLOW'
            ORDER by u.nickname,m.id;";

    $rs = $conn->query($sql);

    if (!$rs) {

        throw new Exception(
            $conn->error
        );

    }

    $data = [];

    while (
        $row =
        $rs->fetch_assoc()
    ) {

        $data[] = $row;

    }

    echo json_encode(
        [
            'success' => true,
            'data'    => $data
        ],
        JSON_UNESCAPED_UNICODE
    );

}
catch (Exception $e) {

    echo json_encode(
        [
            'success' => false,
            'message' => $e->getMessage()
        ],
        JSON_UNESCAPED_UNICODE
    );

}

$conn->close();