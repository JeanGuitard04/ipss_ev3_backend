<?php

class TallerModel {
    private $archivo = BASE_PATH . '/data/talleres_data.json';

    private function leer() {
        if (!file_exists($this->archivo)) {
            file_put_contents($this->archivo, json_encode([]));
        }
        $contenido = file_get_contents($this->archivo);
        $data = json_decode($contenido, true);
        if (!is_array($data)) {
            $data = [];
        }
        return $data;
    }

    private function guardar($data) {
        file_put_contents($this->archivo, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function getAll() {
        return $this->leer();
    }

    public function create($nombre, $descripcion, $fecha, $duracion, $capacidad, $instructor) {
        $data = $this->leer();
        $nuevo = [
            'id' => count($data) > 0 ? end($data)['id'] + 1 : 1,
            'nombre' => $nombre,
            'descripcion' => $descripcion,
            'fecha' => $fecha,
            'duracion' => $duracion,
            'capacidad' => $capacidad,
            'instructor' => $instructor,
            'fecha_creacion' => date('Y-m-d H:i:s')
        ];
        $data[] = $nuevo;
        $this->guardar($data);
        return $nuevo;
    }

    public function update($id, $datos) {
        $data = $this->leer();
        foreach ($data as &$item) {
            if ($item['id'] == $id) {
                // Actualizar solo los campos proporcionados
                foreach ($datos as $campo => $valor) {
                    if ($campo !== 'id') { // Proteger el ID
                        $item[$campo] = $valor;
                    }
                }
                $item['fecha_actualizacion'] = date('Y-m-d H:i:s');
                $this->guardar($data);
                return $item;
            }
        }
        return null;
    }

    public function delete($id) {
        $data = $this->leer();
        $nuevoData = array_filter($data, function ($item) use ($id) {
            return $item['id'] != $id;
        });

        if (count($data) === count($nuevoData)) {
            return false; // No se encontró
        }

        $this->guardar(array_values($nuevoData)); // reindexar array
        return true;
    }

    public function findById($id) {
        $data = $this->leer();
        foreach ($data as $item) {
            if ($item['id'] == $id) {
                return $item;
            }
        }
        return null;
    }
}
