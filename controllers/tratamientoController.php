<?php

require_once  __DIR__ . "/../models/Tratamiento.php";


class TratamientoController
{

    private $model;

    public function __construct($db)
    {
        $this->model = new tratamiento($db);
    }

    public function index()
    {
        echo json_encode($this->model->getAll());
    }

    public function show($id)
    {
        echo json_encode($this->model->getById($id));
    }

    public function store()
    {
        $data = json_decode(file_get_contents("php://input"), true);

        if ($this->model->create($data)) {
            echo json_encode(["message" => "Creado"]);
        } else {
            echo json_encode(["error" => "Error al crear"]);
        }
    }

    public function update($id)
    {
        $data = json_decode(file_get_contents("php://input"), true);

        if ($this->model->update($id, $data)) {
            echo json_encode(["message" => "Actualizado"]);
        } else {
            echo json_encode(["error" => "Error al actualizar"]);
        }
    }
    public function updateEstado($id)
    {
        $input = json_decode(file_get_contents("php://input"), true);
        $this->model->updateEstado($id, $input['activo']);
        echo json_encode(["message" => "Estado de la cita actualizado"]);
    }
}
