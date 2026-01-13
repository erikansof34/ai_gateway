<?php

namespace App\Controllers;

use App\Models\AiTaskModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Exceptions\PageNotFoundException;

class AiTasks extends BaseController
{
    use ResponseTrait;

    private AiTaskModel $tasks;
    private BaseConnection $db;

    public function __construct()
    {
        $this->tasks = new AiTaskModel();
        $this->db = db_connect();
    }

    public function index(): ResponseInterface
    {
        $table = $this->db->prefixTable($this->tasks->getTable());
        $rows = $this->db->table($table)
            ->select('id, code, name, status, sla')
            ->orderBy('id', 'desc')
            ->get()
            ->getResultArray();

        $payload = array_map(static function (array $row) {
            return [
                'id'     => (int) $row['id'],
                'code'   => $row['code'],
                'name'   => $row['name'] ?? '',
                'status' => isset($row['status']) ? (bool) $row['status'] : true,
                'sla'    => $row['sla'] ?? null,
            ];
        }, $rows);

        return $this->respond(['data' => $payload]);
    }

    public function store(): ResponseInterface
    {
        $data = $this->getInput();
        $code = trim($data['code'] ?? '');
        $name = trim($data['name'] ?? '');
        $sla = $data['sla'] ?? null;
        $status = $this->toStatus($data['status'] ?? 'Activo');

        if ($code === '' || $name === '') {
            return $this->failValidationErrors('Código y descripción son obligatorios.');
        }

        try {
            $id = $this->tasks->insert([
                'code'   => $code,
                'name'   => $name,
                'sla'    => $sla,
                'status' => $status,
            ], true);
        } catch (\Throwable $e) {
            return $this->failServerError('No se pudo crear la tarea: ' . $e->getMessage());
        }

        return $this->respondCreated(['id' => $id]);
    }

    public function update(int $id): ResponseInterface
    {
        $data = $this->getInput();
        $code = trim($data['code'] ?? '');
        $name = trim($data['name'] ?? '');
        $sla = $data['sla'] ?? null;
        $status = $this->toStatus($data['status'] ?? 'Activo');

        if ($code === '' || $name === '') {
            return $this->failValidationErrors('Código y descripción son obligatorios.');
        }

        $exists = $this->tasks->find($id);
        if (! $exists) {
            throw PageNotFoundException::forPageNotFound('Tarea no encontrada');
        }

        try {
            $this->tasks->update($id, [
                'code'   => $code,
                'name'   => $name,
                'sla'    => $sla,
                'status' => $status,
            ]);
        } catch (\Throwable $e) {
            return $this->failServerError('No se pudo actualizar: ' . $e->getMessage());
        }

        return $this->respond(['id' => $id]);
    }

    public function delete(int $id): ResponseInterface
    {
        $exists = $this->tasks->find($id);
        if (! $exists) {
            throw PageNotFoundException::forPageNotFound('Tarea no encontrada');
        }

        try {
            $this->tasks->delete($id);
        } catch (\Throwable $e) {
            return $this->failServerError('No se pudo eliminar: ' . $e->getMessage());
        }

        return $this->respondDeleted(['id' => $id]);
    }

    private function getInput(): array
    {
        $json = $this->request->getJSON(true);
        if (is_array($json)) return $json;
        $raw = $this->request->getRawInput();
        if (is_array($raw) && $raw !== []) return $raw;
        return $this->request->getPost();
    }

    private function toStatus($value): bool
    {
        return strtoupper((string) $value) !== 'SUSPENDIDO';
    }
}
