<?php
require_once(LIB_PATH . DS . 'database.php');

class Employee
{
    protected static string $tblname = 'tblemployees';
    public mixed $id = null;

    public function dbfields(): array
    {
        global $mydb;
        return $mydb->getFieldsOnOneTable(self::$tblname);
    }

    public function listofemployee(): array
    {
        global $mydb;
        $mydb->setQuery('SELECT * FROM ' . self::$tblname . ' ORDER BY INCID DESC');
        return $mydb->loadResultList();
    }

    public function find_employee($id = '', $name = ''): int
    {
        global $mydb;
        $mydb->setQuery('SELECT COUNT(*) AS cnt FROM ' . self::$tblname . ' WHERE EMPLOYEEID = ? OR LNAME = ?', [(string)$id, (string)$name]);
        $row = $mydb->loadSingleResult();
        return (int)($row->cnt ?? 0);
    }

    public function find_all_employee($lname = '', $Firstname = '', $mname = ''): int
    {
        global $mydb;
        $mydb->setQuery('SELECT COUNT(*) AS cnt FROM ' . self::$tblname . ' WHERE LNAME = ? AND FNAME = ? AND MNAME = ?', [$lname, $Firstname, $mname]);
        $row = $mydb->loadSingleResult();
        return (int)($row->cnt ?? 0);
    }

    public function single_employee($id = ''): ?object
    {
        global $mydb;
        $mydb->setQuery('SELECT * FROM ' . self::$tblname . ' WHERE EMPLOYEEID = ? LIMIT 1', [(string)$id]);
        return $mydb->loadSingleResult();
    }

    public function select_employee($id = ''): ?object
    {
        global $mydb;
        $mydb->setQuery('SELECT * FROM ' . self::$tblname . ' WHERE INCID = ? LIMIT 1', [$id]);
        return $mydb->loadSingleResult();
    }

    public function EmployeeAuthentication(string $U_USERNAME, string $plainPassword): bool
    {
        global $mydb;
        $mydb->setQuery('SELECT * FROM tblemployees WHERE EMPUSERNAME = ? LIMIT 1', [$U_USERNAME]);
        $emp_found = $mydb->loadSingleResult();
        if (!$emp_found) {
            return false;
        }

        $rehashCallback = function (string $newHash) use ($mydb, $emp_found): void {
            $mydb->setQuery('UPDATE tblemployees SET EMPPASSWORD = ? WHERE INCID = ?', [$newHash, $emp_found->INCID]);
        };

        if (!verify_password_hash($plainPassword, (string)$emp_found->EMPPASSWORD, $rehashCallback)) {
            return false;
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        $_SESSION['INCID'] = $emp_found->INCID;
        $_SESSION['EMPLOYEEID'] = $emp_found->EMPLOYEEID;
        $_SESSION['EMPUSERNAME'] = $emp_found->EMPUSERNAME;
        $_SESSION['FNAME'] = $emp_found->FNAME;
        $_SESSION['LNAME'] = $emp_found->LNAME;
        $_SESSION['MNAME'] = $emp_found->MNAME;
        $_SESSION['ADDRESS'] = $emp_found->ADDRESS;
        return true;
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
        $params[] = (string)$id;
        $sql = 'UPDATE ' . self::$tblname . ' SET ' . implode(', ', $sets) . ' WHERE EMPLOYEEID = ?';
        return $mydb->setQuery($sql, $params);
    }

    public function empupdate($id = 0): bool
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
        $sql = 'UPDATE ' . self::$tblname . ' SET ' . implode(', ', $sets) . ' WHERE INCID = ?';
        return $mydb->setQuery($sql, $params);
    }

    public function delete($id = ''): bool
    {
        global $mydb;
        return $mydb->setQuery('DELETE FROM ' . self::$tblname . ' WHERE EMPLOYEEID = ?', [(string)$id]);
    }
}
