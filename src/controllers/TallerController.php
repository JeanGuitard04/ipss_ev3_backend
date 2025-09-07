<?php
require_once BASE_PATH . '/src/models/TallerModel.php';
require_once BASE_PATH . '/src/views/jsonResponse.php';

class TallerController {
    private $model;

    public function __construct() {
        $this->model = new TallerModel();
    }

    public function index() {
        $data = $this->model->getAll();
        jsonResponse($data);
    }

    public function store() {
        $input = json_decode(file_get_contents('php://input'), true);

        if (!isset($input['nombre']) || !isset($input['fecha']) || !isset($input['instructor'])) {
            jsonResponse(['error' => 'Faltan campos requeridos: nombre, fecha e instructor'], 400);
            return;
        }

        $descripcion = isset($input['descripcion']) ? $input['descripcion'] : '';
        $duracion = isset($input['duracion']) ? $input['duracion'] : '2 horas';
        $capacidad = isset($input['capacidad']) ? $input['capacidad'] : 20;

        $nuevo = $this->model->create(
            $input['nombre'], 
            $descripcion, 
            $input['fecha'], 
            $duracion, 
            $capacidad, 
            $input['instructor']
        );
        
        jsonResponse(['mensaje' => 'Taller creado con éxito', 'taller' => $nuevo], 201);
    }

    public function update($id) {
        $input = json_decode(file_get_contents('php://input'), true);

        if (empty($input)) {
            jsonResponse(['error' => 'No se proporcionaron datos para actualizar'], 400);
            return;
        }

        $actualizado = $this->model->update($id, $input);

        if ($actualizado) {
            jsonResponse(['mensaje' => 'Taller actualizado', 'taller' => $actualizado]);
        } else {
            jsonResponse(['error' => 'Taller no encontrado'], 404);
        }
    }

    public function destroy($id) {
        $eliminado = $this->model->delete($id);
        if ($eliminado) {
            jsonResponse(['mensaje' => 'Taller eliminado']);
        } else {
            jsonResponse(['error' => 'Taller no encontrado'], 404);
        }
    }
    
    public function show($id) {
        $taller = $this->model->findById($id);

        if ($taller) {
            jsonResponse($taller);
        } else {
            jsonResponse(['error' => 'Taller no encontrado'], 404);
        }
    }    
}
