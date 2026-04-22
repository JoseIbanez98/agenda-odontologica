<?php

require_once __DIR__ . '/../models/Paciente.php';

class PacienteController
{

    private $model;

    public function __construct($db)
    {
        $this->model = new paciente($db);
    }

    // GET /api/pacientes
    public function index()
    {
        $data = $this->model->getAll()->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($data);
    }

    // GET /api/pacientes/{id}
    public function show($id)
    {
        $data = $this->model->getById($id);
        echo json_encode($data);
    }

    // POST /api/pacientes
    public function store()
    {
        $input = json_decode(file_get_contents("php://input"), true);
        $this->model->create($input);
        echo json_encode(["message" => "Paciente creado"]);
    }

    // PUT /api/pacientes/{id}
    public function update($id)
    {
        $input = json_decode(file_get_contents("php://input"), true);
        $this->model->update($id, $input);
        echo json_encode(["message" => "Paciente actualizado"]);
    }

    public function updateEstado($id)
    {
        $input = json_decode(file_get_contents("php://input"), true);
        $this->model->updateEstado($id, $input['estado']);
        echo json_encode(["message" => "Estado de la cita actualizado"]);
    }
}
