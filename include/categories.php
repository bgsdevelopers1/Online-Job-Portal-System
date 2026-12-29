<?php
require_once(LIB_PATH . DS . 'database.php');

class Category
{
    protected static string $tblname = 'tblcategory';
    public mixed $id = null;

    public function dbfields(): array
    {
        global $mydb;
        return $mydb->getFieldsOnOneTable(self::$tblname);
    }

    public function listofcategory(): array
    {
        global $mydb;
        $mydb->setQuery('SELECT * FROM ' . self::$tblname . ' ORDER BY CATEGORY ASC');
        return $mydb->loadResultList();
    }

    public function find_category($id = '', $name = ''): int
    {
        global $mydb;
        $mydb->setQuery('SELECT COUNT(*) AS cnt FROM ' . self::$tblname . ' WHERE CATEGORYID = ? OR CATEGORY = ?', [$id, $name]);
        $row = $mydb->loadSingleResult();
        return (int)($row->cnt ?? 0);
    }

    public function single_category($id = ''): ?object
    {
        global $mydb;
        $mydb->setQuery('SELECT * FROM ' . self::$tblname . ' WHERE CATEGORYID = ? LIMIT 1', [$id]);
        return $mydb->loadSingleResult();
    }

    protected function attributes(): array
    {
        $attributes = [];
        foreach ($this->dbfields() as $field) {
            if (property_exists($this, $field)) {
                $attributes[$field] = $this->$field;
            }
        }
        return $attributes;
    }

    public function save(): bool
    {
        return isset($this->id) ? $this->update($this->id) : $this->create();
    }

    public function create(): bool
    {
        global $mydb;
        $attributes = $this->attributes();
        if (empty($attributes)) {
            return false;
        }
        $cols = array_keys($attributes);
        $placeholders = implode(', ', array_fill(0, count($cols), '?'));
        $sql = 'INSERT INTO ' . self::$tblname . ' (' . implode(', ', $cols) . ') VALUES (' . $placeholders . ')';
        if ($mydb->setQuery($sql, array_values($attributes))) {
            $this->id = $mydb->insert_id();
            return true;
        }
        return false;
    }

    public function update($id = 0): bool
    {
        global $mydb;
        $attributes = $this->attributes();
        if (empty($attributes)) {
            return false;
        }
        $sets = [];
        $params = [];
        foreach ($attributes as $key => $value) {
            $sets[] = "{$key} = ?";
            $params[] = $value;
        }
        $params[] = $id;
        $sql = 'UPDATE ' . self::$tblname . ' SET ' . implode(', ', $sets) . ' WHERE CATEGORYID = ?';
        return $mydb->setQuery($sql, $params);
    }

    public function delete($id = 0): bool
    {
        global $mydb;
        return $mydb->setQuery('DELETE FROM ' . self::$tblname . ' WHERE CATEGORYID = ?', [$id]);
    }
}
