<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/citaController.php';
require_once __DIR__ . '/controllers/PacienteController.php';
require_once __DIR__ . '/controllers/tratamientoController.php';

$db = (new database())->connect();

$citaController = new citaController($db);
$pacienteController = new pacienteController($db);
$tratamientoController = new tratamientoController($db);

// 🔥 IMPORTANTE
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// VISTAS
if ($uri == "/agenda") {
    require __DIR__ . '/views/agenda.php';
    exit;
}

if ($uri == "/pacientes") {
    require __DIR__ . '/views/pacientes.php';
    exit;
}

if ($uri == "/tratamientos") {
    require __DIR__ . '/views/tratamientos.php';
    exit;
}

// CITAS
if ($uri == "/api/citas" && $method == "GET") {
    $citaController->index(); // aquí ya puedes usar $_GET['fecha']
}

if ($uri == "/api/citas" && $method == "POST") {
    $citaController->store();
}

// 🔥 PATCH (te faltaba esto)
if (preg_match('/\/api\/citas\/(\d+)/', $uri, $matches)) {
    $id = $matches[1];

    if ($method == "PATCH") {
        $citaController->updateEstado($id);
    }

    // if ($method == "PUT") {
    //     $citaController->update($id);
    // }
}

// PACIENTES
if ($uri == "/api/pacientes" && $method == "GET") {
    $pacienteController->index();
}

if ($uri == "/api/pacientes" && $method == "POST") {
    $pacienteController->store();
}

if (preg_match('/\/api\/pacientes\/(\d+)/', $uri, $matches)) {
    $id = $matches[1];

    if ($method == "GET") {
        $pacienteController->show($id);
    }

    if ($method == "PUT") {
        $pacienteController->update($id);
    }

    if ($method == "PATCH") {
        $pacienteController->updateEstado($id);
    }
}

// TRATAMIENTOS
if ($uri == "/api/tratamientos" && $method == "GET") {
    $tratamientoController->index();
}

if ($uri == "/api/tratamientos" && $method == "POST") {
    $tratamientoController->store();
}

if (preg_match('/\/api\/tratamientos\/(\d+)/', $uri, $matches)) {
    $id = $matches[1];

    if ($method == "GET") {
        $tratamientoController->show($id);
    }

    if ($method == "PUT") {
        $tratamientoController->update($id);
    }

    if ($method == "PATCH") {
        $tratamientoController->updateEstado($id);
    }
}
