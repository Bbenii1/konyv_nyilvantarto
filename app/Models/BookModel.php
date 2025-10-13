<?php

namespace App\Models;

class BookModel extends Model
{
    public int|null $id = null;
    public string|null $title = null;
    public int|null $pages = null;
    public int|null $ISBN = null;
    public int|null $release_year = null;
    public string|null $language = null;
    public string|null $cover = null;
    public string|null $publisher_id = null;
    public string|null $publisher_name = null;
    public string|null $authors = null;
    

    protected static $table = 'books';

    public function __construct(?int $id = null, ?string $title = null, ?int $pages = null, ?int $ISBN = null, ?int $release_year = null, 
    ?string $language = null, ?string $publisher_id = null, ?string $cover = null)
    {
        parent::__construct();
        if ($id !== null) {
            $this->id = $id;
        }
        if ($title != null) {
            $this->title = $title;
        }
        if ($pages != null) {
            $this->pages = $pages;
        }
        if ($ISBN != null) {
            $this->ISBN = $ISBN;
        }
        if ($release_year != null) {
            $this->release_year = $release_year;
        }
        if ($language != null) {
            $this->language = $language;
        }
        if ($publisher_id != null) {
            $this->publisher_id = $publisher_id;
        }
        if ($cover != null) {
            $this->cover = $cover;
        }
    }

    public function create()
    {
        $columns = ['title', 'pages', 'ISBN', 'release_year', 'language', 'publisher_id', 'cover'];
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

        $columns = ['title', 'pages', 'ISBN', 'release_year', 'language', 'publisher_id', 'cover'];
        $setParts = [];
        $params = ['id' => $this->id];

        foreach ($columns as $col) {
            $setParts[] = "$col = :$col";
            $params[$col] = $this->$col ?? null;
        }

        $sql = "UPDATE `" . static::$table . "` SET " . implode(', ', $setParts) . " WHERE id = :id";
        return $this->db->execSql($sql, $params);
    }

    /**
     * Fetch all books joined with publisher name and aggregated authors.
     */
    public function all($orderBy = []): array
    {
        $orderClause = $this->buildOrderByClause($orderBy);

        $sql = "SELECT b.id, b.title, b.pages, b.ISBN, b.release_year, b.language, b.publisher_id, b.cover," . 
               "p.name AS publisher_name, GROUP_CONCAT(a.name SEPARATOR ', ') AS authors " .
               "FROM books b " .
               "LEFT JOIN publishers p ON p.id = b.publisher_id " .
               "LEFT JOIN book_authors ba ON ba.book_id = b.id " .
               "LEFT JOIN authors a ON a.id = ba.author_id " .
               "GROUP BY b.id, b.title, b.pages, b.ISBN, b.release_year, b.language, b.publisher_id, p.name " .
               $orderClause . ";";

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

    /**
     * Fetch books with optional filters: year, author, publisher, language, title.
     */
    public function filter(array $filters = [], $orderBy = []): array
    {
        $params = [];
        $where = [];
        if (!empty($filters['release_year'])) {
            $where[] = 'b.release_year = :release_year';
            $params['release_year'] = $filters['release_year'];
        }
        if (!empty($filters['language'])) {
            $where[] = 'b.language = :language';
            $params['language'] = $filters['language'];
        }
        if (!empty($filters['publisher_id'])) {
            $where[] = 'b.publisher_id = :publisher_id';
            $params['publisher_id'] = $filters['publisher_id'];
        }
        if (!empty($filters['author_id'])) {
            $where[] = 'ba.author_id = :author_id';
            $params['author_id'] = $filters['author_id'];
        }
        if (!empty($filters['title'])) {
            $where[] = 'b.title LIKE :title';
            $params['title'] = '%' . $filters['title'] . '%';
        }
        $orderClause = $this->buildOrderByClause($orderBy);
        $sql = "SELECT b.id, b.title, b.pages, b.ISBN, b.release_year, b.language, b.publisher_id, b.cover,"
            . "p.name AS publisher_name, GROUP_CONCAT(a.name SEPARATOR ', ') AS authors "
            . "FROM books b "
            . "LEFT JOIN publishers p ON p.id = b.publisher_id "
            . "LEFT JOIN book_authors ba ON ba.book_id = b.id "
            . "LEFT JOIN authors a ON a.id = ba.author_id ";
        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= " GROUP BY b.id, b.title, b.pages, b.ISBN, b.release_year, b.language, b.publisher_id, p.name ";
        $sql .= $orderClause . ";";
        $qryResult = $this->db->execSql($sql, $params);
        if (empty($qryResult)) {
            return [];
        }
        $results = [];
        foreach ($qryResult as $row) {
            $results[] = $this->mapToModel($row);
        }
        return $results;
    }

    private function buildOrderByClause($orderBy = []): string
    {
        if (empty($orderBy)) {
            return '';
        }

        $allowedColumns = ['title', 'release_year', 'language', 'pages'];
        $fields = $orderBy['order_by'] ?? [];
        $directions = $orderBy['direction'] ?? [];

        $parts = [];
        foreach ($fields as $index => $field) {
            if (!in_array($field, $allowedColumns, true)) {
                continue;
            }
            $direction = strtoupper($directions[$index] ?? 'ASC');
            if (!in_array($direction, ['ASC', 'DESC'], true)) {
                $direction = 'ASC';
            }
            $parts[] = "$field $direction";
        }

        if (empty($parts)) {
            return '';
        }
        return ' ORDER BY ' . implode(', ', $parts);
    }
}

//új tantárgy létrehozása:
//$subject = new Subject('honismeret');
//$subject->create();