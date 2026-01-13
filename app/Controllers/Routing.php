<?php

namespace App\Controllers;

use App\Models\AiTaskModel;
use App\Models\AiModelModel;
use App\Models\TaskModelMapModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\HTTP\ResponseInterface;

class Routing extends BaseController
{
    use ResponseTrait;

    private AiTaskModel $tasks;
    private AiModelModel $models;
    private TaskModelMapModel $map;
    private BaseConnection $db;

    public function __construct()
    {
        $this->tasks = new AiTaskModel();
        $this->models = new AiModelModel();
        $this->map = new TaskModelMapModel();
        $this->db = db_connect();
    }

    /**
     * Lista tareas con su stack de modelos ordenado por prioridad.
     */
    public function index(): ResponseInterface
    {
        $tasksTable = $this->db->prefixTable($this->tasks->getTable());
        $modelsTable = $this->db->prefixTable($this->models->getTable());
        $mapTable = $this->db->prefixTable($this->map->getTable());

        // Obtener todas las tareas activas/inactivas
        $tasks = $this->db->table($tasksTable)
            ->select('id, code, name, status')
            ->orderBy('id', 'asc')
            ->get()->getResultArray();

        // Obtener todos los mapeos con modelos
        $joins = $this->db->table($mapTable)
            ->select("{$mapTable}.id, {$mapTable}.task_id, {$mapTable}.model_id, {$mapTable}.priority, {$mapTable}.active, {$modelsTable}.model_id AS model_name, {$modelsTable}.provider, {$modelsTable}.status AS model_status")
            ->join($modelsTable, $modelsTable . '.id = ' . $mapTable . '.model_id', 'inner')
            ->orderBy($mapTable . '.priority', 'asc')
            ->get()->getResultArray();

        // Indexar por tarea
        $byTask = [];
        foreach ($joins as $row) {
            $byTask[$row['task_id']][] = [
                'map_id'   => (int) $row['id'],
                'model_id' => (int) $row['model_id'],
                'model'    => $row['model_name'],
                'provider' => $row['provider'],
                'priority' => (int) $row['priority'],
                'active'   => (bool) $row['active'],
                'model_status' => (bool) $row['model_status'],
            ];
        }

        $payload = array_map(static function (array $task) use ($byTask) {
            $stack = $byTask[$task['id']] ?? [];
            // Ordenado ya por priority asc
            return [
                'task_id' => (int) $task['id'],
                'code'    => $task['code'],
                'name'    => $task['name'] ?? '',
                'status'  => (bool) $task['status'],
                'stack'   => $stack,
            ];
        }, $tasks);

        return $this->respond(['data' => $payload]);
    }

    /**
     * Reemplaza el stack de una tarea: recibe task_id y array de model_ids en orden.
     */
    public function store(): ResponseInterface
    {
        $data = $this->getInput();
        $taskId = (int) ($data['task_id'] ?? 0);
        $models = $data['model_ids'] ?? [];

        if ($taskId <= 0 || !is_array($models) || count($models) === 0) {
            return $this->failValidationErrors('task_id y model_ids son obligatorios.');
        }

        // Validar existencia de task y models
        if (! $this->tasks->find($taskId)) {
            return $this->failValidationErrors('La tarea no existe.');
        }
        $modelCount = $this->models->whereIn('id', $models)->countAllResults();
        if ($modelCount !== count($models)) {
            return $this->failValidationErrors('Algún modelo no existe.');
        }

        try {
            $this->db->transStart();
            // Eliminar stack previo
            $this->map->where('task_id', $taskId)->delete();
            // Insertar nuevo stack en orden
            foreach (array_values($models) as $idx => $modelId) {
                $this->map->insert([
                    'task_id'  => $taskId,
                    'model_id' => (int) $modelId,
                    'priority' => $idx + 1,
                    'active'   => true,
                ]);
            }
            $this->db->transComplete();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            return $this->failServerError('No se pudo guardar el ruteo: ' . $e->getMessage());
        }

        return $this->respondCreated(['task_id' => $taskId]);
    }

    /**
     * Elimina todo el stack de una tarea.
     */
    public function delete(int $taskId): ResponseInterface
    {
        if (! $this->tasks->find($taskId)) {
            return $this->failValidationErrors('La tarea no existe.');
        }

        $this->map->where('task_id', $taskId)->delete();
        return $this->respondDeleted(['task_id' => $taskId]);
    }

    private function getInput(): array
    {
        $json = $this->request->getJSON(true);
        if (is_array($json)) return $json;
        $raw = $this->request->getRawInput();
        if (is_array($raw) && $raw !== []) return $raw;
        return $this->request->getPost();
    }
}
