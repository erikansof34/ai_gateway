<?php

namespace App\Controllers;

use App\Models\DomainModel;
use App\Models\TokenBalanceModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Exceptions\PageNotFoundException;

class Domains extends BaseController
{
    use ResponseTrait;

    private DomainModel $domains;
    private TokenBalanceModel $balances;
    private BaseConnection $db;

    public function __construct()
    {
        $this->domains = new DomainModel();
        $this->balances = new TokenBalanceModel();
        $this->db = db_connect();
    }

    public function index(): ResponseInterface
    {
        $domainsTable = $this->db->prefixTable($this->domains->getTable());
        $balancesTable = $this->db->prefixTable($this->balances->getTable());

        $builder = $this->db->table($domainsTable)
            ->select("{$domainsTable}.id, {$domainsTable}.domain, {$domainsTable}.status, tb.monthly_limit, tb.tokens_used, tb.reset_date")
            ->join("{$balancesTable} as tb", 'tb.domain_id = ' . $domainsTable . '.id', 'left')
            ->orderBy($domainsTable . '.id', 'desc');

        $rows = $builder->get()->getResultArray();

        $payload = array_map(static function (array $row) {
            return [
                'id'            => (int) $row['id'],
                'domain'        => $row['domain'],
                'status'        => (bool) $row['status'],
                'monthly_limit' => isset($row['monthly_limit']) ? (int) $row['monthly_limit'] : null,
                'tokens_used'   => isset($row['tokens_used']) ? (int) $row['tokens_used'] : 0,
                'reset_date'    => $row['reset_date'] ?? null,
            ];
        }, $rows);

        return $this->respond(['data' => $payload]);
    }

    public function store(): ResponseInterface
    {
        $data = $this->getJsonInput();

        $domain = trim($data['domain'] ?? '');
        $monthly = $this->toInt($data['monthly_limit'] ?? null);
        $status = $this->toStatus($data['status'] ?? 'Activo');

        if ($domain === '' || $monthly === null) {
            return $this->failValidationErrors('Dominio y tokens mensuales son obligatorios.');
        }

        try {
            $this->db->transStart();
            $id = $this->domains->insert([
                'domain' => $domain,
                'status' => $status,
            ], true);

            $this->balances->insert([
                'domain_id'    => $id,
                'monthly_limit'=> $monthly,
                'tokens_used'  => 0,
            ]);
            $this->db->transComplete();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            return $this->failServerError('No se pudo crear el dominio: ' . $e->getMessage());
        }

        return $this->respondCreated(['id' => $id]);
    }

    public function update(int $id): ResponseInterface
    {
        $data = $this->getJsonInput();

        $domain = isset($data['domain']) ? trim((string) $data['domain']) : null;
        $monthly = array_key_exists('monthly_limit', $data) ? $this->toInt($data['monthly_limit']) : null;
        $status = array_key_exists('status', $data) ? $this->toStatus($data['status']) : null;

        if ($domain === '' || $monthly === null || $status === null) {
            return $this->failValidationErrors('Dominio, tokens mensuales y estado son obligatorios.');
        }

        $exists = $this->domains->find($id);
        if (! $exists) {
            throw PageNotFoundException::forPageNotFound('Dominio no encontrado');
        }

        try {
            $this->db->transStart();
            $this->domains->update($id, [
                'domain' => $domain,
                'status' => $status,
            ]);
            $this->balances->save([
                'domain_id'     => $id,
                'monthly_limit' => $monthly,
            ]);
            $this->db->transComplete();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            return $this->failServerError('No se pudo actualizar: ' . $e->getMessage());
        }

        return $this->respond(['id' => $id]);
    }

    public function delete(int $id): ResponseInterface
    {
        $exists = $this->domains->find($id);
        if (! $exists) {
            throw PageNotFoundException::forPageNotFound('Dominio no encontrado');
        }

        try {
            $this->db->transStart();
            $this->balances->where('domain_id', $id)->delete();
            $this->domains->delete($id);
            $this->db->transComplete();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            return $this->failServerError('No se pudo eliminar: ' . $e->getMessage());
        }

        return $this->respondDeleted(['id' => $id]);
    }

    /**
     * Get JSON or form input as array.
     */
    private function getJsonInput(): array
    {
        $json = $this->request->getJSON(true);
        if (is_array($json)) {
            return $json;
        }
        $raw = $this->request->getRawInput();
        if (is_array($raw) && $raw !== []) {
            return $raw;
        }
        return $this->request->getPost();
    }

    private function toInt($value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }
        return (int) $value;
    }

    private function toStatus($value): bool
    {
        return strtoupper((string) $value) !== 'SUSPENDIDO';
    }
}
