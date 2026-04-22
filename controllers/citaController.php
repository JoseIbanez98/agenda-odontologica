<?php
require_once __DIR__ . '/../models/Cita.php';

class CitaController
{

    private $model;

    public function __construct($db)
    {
        $this->model = new cita($db);
    }

    public function index()
    {
        if (!isset($_GET['fecha'])) {
            echo json_encode([]);
            return;
        }

        $fecha = $_GET['fecha'];
        $data = $this->model->getByFecha($fecha);

        echo json_encode($data);
    }


    public function store()
    {
        $input = json_decode(file_get_contents("php://input"), true);

        if (!$input['fecha'] || !$input['hora']) {
            http_response_code(400);
            echo json_encode(["error" => "Fecha y hora son requeridas"]);
            return;
        }


        if ($this->model->existeCita($input['fecha'], $input['hora'])) {
            http_response_code(409);
            echo json_encode(["error" => "Ya existe una cita en ese horario"]);
            return;
        }


        $this->model->create($input);

        echo json_encode(["message" => "Cita creada"]);
    }

    public function complete($id)
    {
        $this->model->complete($id);
        echo json_encode(["message" => "Cita completada"]);
    }

    public function updateEstado($id)
    {
        $input = json_decode(file_get_contents("php://input"), true);
        $this->model->updateEstado($id, $input['estado']);
        echo json_encode(["message" => "Estado de la cita actualizado"]);
    }
}
