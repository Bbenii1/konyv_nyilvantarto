<?php

namespace App\Models;

class PublisherModel extends Model
{
    public int|null $id = null;
    public string|null $name = null;

    public static $table = 'publishers';

    public function __construct(?int $id = null, ?string $name = null)
    {
        parent::__construct();
        if ($id !== null) {
            $this->id = $id;
        }
        if ($name != null) {
            $this->name = $name;
        }
    }

    public function create()
    {
        $columns = ['name'];
        $params = [];
        $placeholders = [];

        foreach ($columns as $col) {
            // use object properties; may be null
            $params[$col] = $this->$col ?? null;
            $placeholders[] = ":$col";
        }

        $sql = "INSERT INTO `" . static::$table . "` (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";
        return $this->db->execSql($sql, $params);
    }

    /**
     * Update an existing book row (only real table columns).
     */
    public function update()
    {
        if (!$this->id) {
            $_SESSION['error_message'] = "Egyedi azonosító nincs megadva!";
            return false;
        }

        $columns = ['name'];
        $setParts = [];
        $params = ['id' => $this->id];

        foreach ($columns as $col) {
            $setParts[] = "$col = :$col";
            $params[$col] = $this->$col ?? null;
        }

        $sql = "UPDATE `" . static::$table . "` SET " . implode(', ', $setParts) . " WHERE id = :id";
        return $this->db->execSql($sql, $params);
    }

    public function all($orderBy = []): array
    {
        $sql = self::select();

        // Build ORDER BY if provided
        if (!empty($orderBy['order_by'])) {
            // sanitize: allow multiple columns but make sure they’re strings
            $columns = array_map('trim', (array) $orderBy['order_by']);
            $direction = strtoupper($orderBy['direction'][0] ?? 'ASC');

            // prevent injection: whitelist direction
            if (!in_array($direction, ['ASC', 'DESC'])) {
                $direction = 'ASC';
            }

            $sql .= " ORDER BY " . implode(', ', $columns) . " " . $direction;
        }

        $qryResult = $this->db->execSql($sql);
        if (empty($qryResult)) {
            return [];
        }

        $results = [];
        foreach ($qryResult as $row) {
            $results[] = $this->mapToModel($row);
        }
        return $results;
    }
}

//új tantárgy létrehozása:
//$subject = new Subject('honismeret');
//$subject->create();