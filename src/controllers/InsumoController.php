<?php
require_once BASE_PATH . '/src/models/InsumoModel.php';
require_once BASE_PATH . '/src/views/jsonResponse.php';

class InsumoController {
    private $model;

    public function __construct() {
        $this->model = new InsumoModel();
    }

    public function index() {
        $data = $this->model->getAll();
        jsonResponse($data);
    }

    public function store() {
        $input = json_decode(file_get_contents('php://input'), true);

        if (!isset($input['nombre']) || !isset($input['precio']) || !isset($input['stock'])) {
            jsonResponse(['error' => 'Faltan campos requeridos: nombre, precio y stock'], 400);
            return;
        }

        $descripcion = isset($input['descripcion']) ? $input['descripcion'] : '';
        $nuevo = $this->model->create($input['nombre'], $descripcion, $input['precio'], $input['stock']);
        jsonResponse(['mensaje' => 'Insumo creado con éxito', 'insumo' => $nuevo], 201);
    }

    public function update($id) {
        $input = json_decode(file_get_contents('php://input'), true);

        if (empty($input)) {
            jsonResponse(['error' => 'No se proporcionaron datos para actualizar'], 400);
            return;
        }

        $actualizado = $this->model->update($id, $input);

        if ($actualizado) {
            jsonResponse(['mensaje' => 'Insumo actualizado', 'insumo' => $actualizado]);
        } else {
            jsonResponse(['error' => 'Insumo no encontrado'], 404);
        }
    }

    public function destroy($id) {
        $eliminado = $this->model->delete($id);
        if ($eliminado) {
            jsonResponse(['mensaje' => 'Insumo eliminado']);
        } else {
            jsonResponse(['error' => 'Insumo no encontrado'], 404);
        }
    }
    
    public function show($id) {
        $insumo = $this->model->findById($id);

        if ($insumo) {
            jsonResponse($insumo);
        } else {
            jsonResponse(['error' => 'Insumo no encontrado'], 404);
        }
    }    
}
