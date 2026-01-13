<?php

namespace App\Controllers;

use App\Models\AiModelModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Exceptions\PageNotFoundException;

class AiModels extends BaseController
{
    use ResponseTrait;

    private AiModelModel $models;
    private BaseConnection $db;

    public function __construct()
    {
        $this->models = new AiModelModel();
        $this->db = db_connect();
    }

    public function index(): ResponseInterface
    {
        $table = $this->db->prefixTable($this->models->getTable());
        $rows = $this->db->table($table)
            ->select('id, provider, model_id, cost_per_1k, type, status')
            ->orderBy('id', 'desc')
            ->get()
            ->getResultArray();

        $payload = array_map(static function (array $row) {
            return [
                'id'          => (int) $row['id'],
                'provider'    => $row['provider'],
                'model_id'    => $row['model_id'],
                'cost_per_1k' => $row['cost_per_1k'],
                'type'        => $row['type'],
                'status'      => isset($row['status']) ? (bool) $row['status'] : true,
            ];
        }, $rows);

        return $this->respond(['data' => $payload]);
    }

    public function store(): ResponseInterface
    {
        $data = $this->getInput();
        $modelId = trim($data['model_id'] ?? '');
        $provider = trim($data['provider'] ?? '');
        $type = trim($data['type'] ?? '');
        $cost = $data['cost_per_1k'] ?? null;
        $status = $this->toStatus($data['status'] ?? 'Activo');

        if ($modelId === '' || $provider === '' || $type === '' || $cost === null || $cost === '') {
            return $this->failValidationErrors('Modelo, proveedor, tipo y costo son obligatorios.');
        }

        try {
            $id = $this->models->insert([
                'model_id'    => $modelId,
                'provider'    => $provider,
                'type'        => $type,
                'cost_per_1k' => $cost,
                'status'      => $status,
            ], true);
        } catch (\Throwable $e) {
            return $this->failServerError('No se pudo crear el modelo: ' . $e->getMessage());
        }

        return $this->respondCreated(['id' => $id]);
    }

    public function update(int $id): ResponseInterface
    {
        $data = $this->getInput();
        $modelId = trim($data['model_id'] ?? '');
        $provider = trim($data['provider'] ?? '');
        $type = trim($data['type'] ?? '');
        $cost = $data['cost_per_1k'] ?? null;
        $status = $this->toStatus($data['status'] ?? 'Activo');

        if ($modelId === '' || $provider === '' || $type === '' || $cost === null || $cost === '') {
            return $this->failValidationErrors('Modelo, proveedor, tipo y costo son obligatorios.');
        }

        $exists = $this->models->find($id);
        if (! $exists) {
            throw PageNotFoundException::forPageNotFound('Modelo no encontrado');
        }

        try {
            $this->models->update($id, [
                'model_id'    => $modelId,
                'provider'    => $provider,
                'type'        => $type,
                'cost_per_1k' => $cost,
                'status'      => $status,
            ]);
        } catch (\Throwable $e) {
            return $this->failServerError('No se pudo actualizar: ' . $e->getMessage());
        }

        return $this->respond(['id' => $id]);
    }

    public function delete(int $id): ResponseInterface
    {
        $exists = $this->models->find($id);
        if (! $exists) {
            throw PageNotFoundException::forPageNotFound('Modelo no encontrado');
        }

        try {
            $this->models->delete($id);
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
