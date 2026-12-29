<?php
require_once(LIB_PATH . DS . 'database.php');

class User
{
    protected static string $tblname = 'tblusers';
    public mixed $id = null;

    public function dbfields(): array
    {
        global $mydb;
        return $mydb->getFieldsOnOneTable(self::$tblname);
    }

    public function listofuser(): array
    {
        global $mydb;
        $mydb->setQuery('SELECT USERID, FULLNAME, USERNAME, ROLE, PICLOCATION FROM ' . self::$tblname . ' ORDER BY USERID ASC');
        return $mydb->loadResultList();
    }

    public function find_user($id = '', $user_name = ''): int
    {
        global $mydb;
        $mydb->setQuery('SELECT COUNT(*) AS cnt FROM ' . self::$tblname . ' WHERE USERID = ? OR USERNAME = ?', [(string)$id, (string)$user_name]);
        $row = $mydb->loadSingleResult();
        return (int)($row->cnt ?? 0);
    }

    public function userAuthentication(string $USERNAME, string $plainPassword): bool
    {
        global $mydb;
        $mydb->setQuery('SELECT * FROM tblusers WHERE USERNAME = ? LIMIT 1', [$USERNAME]);
        $user_found = $mydb->loadSingleResult();
        if (!$user_found) {
            return false;
        }

        $rehashCallback = function (string $newHash) use ($mydb, $user_found): void {
            $mydb->setQuery('UPDATE tblusers SET PASS = ? WHERE USERID = ?', [$newHash, $user_found->USERID]);
        };

        if (!verify_password_hash($plainPassword, (string)$user_found->PASS, $rehashCallback)) {
            return false;
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        $_SESSION['USERID'] = $user_found->USERID;
        $_SESSION['FULLNAME'] = $user_found->FULLNAME;
        $_SESSION['USERNAME'] = $user_found->USERNAME;
        $_SESSION['ROLE'] = $user_found->ROLE;
        $_SESSION['PICLOCATION'] = $user_found->PICLOCATION;
        return true;
    }

    public function single_user($id = ''): ?object
    {
        global $mydb;
        $mydb->setQuery('SELECT * FROM ' . self::$tblname . ' WHERE USERID = ? LIMIT 1', [(string)$id]);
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
            $this->id = $attributes['USERID'] ?? $mydb->insert_id();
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
        $params[] = (string)$id;
        $sql = 'UPDATE ' . self::$tblname . ' SET ' . implode(', ', $sets) . ' WHERE USERID = ?';
        return $mydb->setQuery($sql, $params);
    }

    public function delete($id = 0): bool
    {
        global $mydb;
        return $mydb->setQuery('DELETE FROM ' . self::$tblname . ' WHERE USERID = ?', [(string)$id]);
    }
}
