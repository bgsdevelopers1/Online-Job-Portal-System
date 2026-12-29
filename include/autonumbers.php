<?php
require_once(LIB_PATH . DS . 'database.php');

class Autonumber
{
    protected static string $tblname = 'tblautonumbers';
    public mixed $id = null;

    public function dbfields(): array
    {
        global $mydb;
        return $mydb->getFieldsOnOneTable(self::$tblname);
    }

    public function single_autonumber($id = ''): ?object
    {
        global $mydb;
        $mydb->setQuery('SELECT * FROM ' . self::$tblname . ' WHERE AUTOID = ? LIMIT 1', [$id]);
        return $mydb->loadSingleResult();
    }

    public function set_autonumber($Autokey): ?object
    {
        global $mydb;
        $mydb->setQuery('SELECT (AUTOSTART || CAST(AUTOEND AS TEXT)) AS AUTO FROM ' . self::$tblname . ' WHERE AUTOKEY = ? LIMIT 1', [$Autokey]);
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

    public function update($id = ''): bool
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
        $sql = 'UPDATE ' . self::$tblname . ' SET ' . implode(', ', $sets) . ' WHERE AUTOID = ?';
        return $mydb->setQuery($sql, $params);
    }

    public function auto_update($id = ''): bool
    {
        global $mydb;
        return $mydb->setQuery('UPDATE ' . self::$tblname . ' SET AUTOEND = AUTOEND + AUTOINC WHERE AUTOKEY = ?', [$id]);
    }

    public function delete($id = ''): bool
    {
        global $mydb;
        return $mydb->setQuery('DELETE FROM ' . self::$tblname . ' WHERE AUTOKEY = ?', [$id]);
    }
}
