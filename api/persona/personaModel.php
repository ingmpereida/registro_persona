<?php
function getById($id) {
    $sql = "SELECT 
                id,
                nombres,
                primer_apellido,
                segundo_apellido,
                fecha_nacimiento,
                edad,
                telefono,
                correo,
                direccion,
                fotografia,
                fecha,
                hora,
                estado
            FROM {$this->table}
            WHERE id = :id
            LIMIT 1";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();

    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
        return [
            "status" => "ERROR",
            "mensaje" => "No existe un registro con ID $id"
        ];
    }

    return [
        "status" => "OK",
        "data" => $data
    ];
}
