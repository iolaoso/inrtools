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

    if (!$input) {
        throw new Exception(
            'No se recibió información'
        );
    }

    $id =           (int)($input['id'] ?? 0);
    $menuId =       (int)($input['menu_id'] ?? 0);
    $regla =        mb_strtoupper(trim($input['regla'] ?? ''),'UTF-8');
    $descripcion =  trim($input['descripcion'] ?? '');
    $rolId =        !empty($input['rol_id']) ? (int)$input['rol_id']: null;
    $direccionId =  !empty($input['direccion_id']) ? (int)$input['direccion_id']: null;
    $userId =       !empty($input['user_id']) ? (int)$input['user_id']: null;
    $efecto =       strtoupper(trim($input['efecto'] ?? 'ALLOW'));

    if ($menuId <= 0) {

        throw new Exception(
            'Menú inválido'
        );

    }

    if ($regla === '') {

        throw new Exception(
            'Debe ingresar una Regla'
        );

    }

    /*
        Debe existir al menos
        un criterio de acceso
    */

    if (
        is_null($rolId)
        && is_null($direccionId)
        && is_null($userId)
    ) {

        throw new Exception(
            'Debe seleccionar Rol, Dirección o Usuario'
        );

    }

    $conn->begin_transaction();

    /* NUEVA REGLA */

    if ($id === 0) {

        $sql = "
            INSERT INTO menu_regla
            (
                nombre,
                descripcion,
                menu_id,
                rol_id,
                direccion_id,
                user_id,
                efecto,
                UsrCreacion
            )
            VALUES
            (
                ?,?,?,?,?,?,?,?
            )
        ";

        $stmt =
            $conn->prepare($sql);

        $stmt->bind_param(
            'ssiiiiss',
            $regla,
            $descripcion,
            $menuId,
            $rolId,
            $direccionId,
            $userId,
            $efecto,
            $nickname
        );

        $stmt->execute();

        $stmt->close();

    }

    /* EDITAR */

    else {

        $sql = "
            UPDATE menu_regla
            SET
                nombre=?,
                descripcion=?,
                rol_id=?,
                direccion_id=?,
                user_id=?,
                efecto=?,
                UsrModifica=?
            WHERE id=?
        ";

        $stmt =
            $conn->prepare($sql);

        $stmt->bind_param(
            'ssiiissi',
            $nombre,
            $descripcion,
            $rolId,
            $direccionId,
            $userId,
            $efecto,
            $nickname,
            $id
        );

        $stmt->execute();

        $stmt->close();

    }

    $conn->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Regla guardada correctamente'
    ]);

} catch (Exception $e) {

    if ($conn->errno !== null) {
        $conn->rollback();
    }

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);

}

$conn->close();