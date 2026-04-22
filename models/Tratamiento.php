<?php

class Tratamiento
{
    private $conn;
    private $table = "tratamientos";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAll()
    {
        $query = "SELECT * FROM {$this->table} where activo = 1 ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $query = "SELECT * FROM {$this->table} WHERE id = ? AND activo = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $query = "INSERT INTO {$this->table}
        (nombre, categoria, descripcion, costo_base, notas)
        VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            $data['nombre'],
            $data['categoria'],
            $data['descripcion'],
            $data['costo_base'],
            $data['notas']
        ]);
    }

    public function update($id, $data)
    {
        $query = "UPDATE {$this->table}
        SET nombre=?, categoria=?, descripcion=?, costo_base=?, notas=?
        WHERE id=?";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            $data['nombre'],
            $data['categoria'],
            $data['descripcion'],
            $data['costo_base'],
            $data['notas'],
            $id
        ]);
    }

    public function updateEstado($id, $estado)
    {
        $sql = "UPDATE tratamientos SET activo = :activo WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            'activo' => $estado,
            'id' => $id
        ]);

        return $stmt->rowCount();
    }
}
