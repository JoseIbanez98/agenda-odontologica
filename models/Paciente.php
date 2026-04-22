<?php

class Paciente
{
    private $conn;
    private $table = "pacientes";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Obtener todos
    public function getAll()
    {
        $query = "SELECT * FROM " . $this->table . " WHERE estado = 1 ORDER BY id DESC";
        return $this->conn->query($query);
    }

    // Obtener uno
    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Crear
    public function create($data)
    {
        $stmt = $this->conn->prepare("
            INSERT INTO pacientes (nombre, telefono, email, fecha_nacimiento, notas)
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['nombre'],
            $data['telefono'],
            $data['email'] ?? null,
            $data['fecha_nacimiento'] ?? null,
            $data['notas'] ?? null
        ]);
    }

    // Actualizar
    public function update($id, $data)
    {
        $stmt = $this->conn->prepare("
            UPDATE pacientes 
            SET nombre = ?, telefono = ?, email = ?, fecha_nacimiento = ?, notas = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['nombre'],
            $data['telefono'],
            $data['email'] ?? null,
            $data['fecha_nacimiento'] ?? null,
            $data['notas'] ?? null,
            $id
        ]);
    }

    public function updateEstado($id, $estado)
    {
        $sql = "UPDATE pacientes SET estado = :estado WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            'estado' => $estado,
            'id' => $id
        ]);

        return $stmt->rowCount();
    }
}
