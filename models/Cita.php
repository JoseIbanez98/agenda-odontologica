<?php
class Cita
{
    private $conn;
    private $table = "citas";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getByFecha($fecha)
    {
        $sql = "SELECT c.*, p.nombre as paciente_nombre , t.nombre as tratamiento
            FROM citas c
            JOIN pacientes p ON p.id = c.paciente_id
            join tratamientos t 
            on t.id= c.id_tratamiento
            WHERE c.fecha = :fecha
            ORDER BY c.hora ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['fecha' => $fecha]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $stmt = $this->conn->prepare("INSERT INTO citas (paciente_id, hora, notas, estado, fecha , id_tratamiento) VALUES (?, ?, ?, 'pendiente', ?, ?)");
        return $stmt->execute([$data['id_paciente'], $data['hora'], $data['notas'], $data['fecha'], $data['id_tratamiento']]);
    }

    public function complete($id)
    {
        $stmt = $this->conn->prepare("UPDATE citas SET estado = 'completada' WHERE id = ?");
        return $stmt->execute([$id]);
    }
    public function updateEstado($id, $estado)
    {
        error_log("Actualizando estado de cita $id a $estado");
        $sql = "UPDATE citas SET estado = :estado WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            'estado' => $estado,
            'id' => $id
        ]);

        return $stmt->rowCount();
    }
    public function existeCita($fecha, $hora)
    {
        $sql = "SELECT COUNT(*) as total FROM citas WHERE fecha = :fecha AND hora = :hora";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'fecha' => $fecha,
            'hora' => $hora
        ]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] > 0;
    }
}
