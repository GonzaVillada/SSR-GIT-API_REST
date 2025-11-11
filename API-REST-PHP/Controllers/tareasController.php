<?php

use Laminas\Diactoros\Response\JsonResponse;
use Laminas\Diactoros\ServerRequest;

require_once __DIR__ . '/../models/Tareas.php';

class tareasController
{
    // GET /tareas
    public function obtenerTareas()
    {
        $tareas = new Tareas();
        return new JsonResponse($tareas->getAll());
    }

    // POST /tareas
    public function cargarTarea(ServerRequest $request)
    {
        $data = $request->getParsedBody();

        // Soporte por si vienen los datos raw JSON
        if (empty($data)) {
            $json = $request->getBody()->getContents();
            $data = json_decode($json, true) ?? [];
        }

        $title = $data['title'] ?? '';

        if (!preg_match('/^.+$/s', $title)) {
            return new JsonResponse(['message' => 'Título inválido'], 400);
        }

        $tareas = new Tareas();
        $resultado = $tareas->create($title);

        return new JsonResponse($resultado);
    }
}
