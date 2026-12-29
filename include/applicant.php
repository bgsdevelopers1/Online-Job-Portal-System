<?php
require_once(LIB_PATH . DS . 'database.php');

class Applicants
{
    protected static string $tblname = 'tblapplicants';
    public mixed $id = null;

    public function dbfields(): array
    {
        global $mydb;
        return $mydb->getFieldsOnOneTable(self::$tblname);
    }

    public function listofapplicant(): array
    {
        global $mydb;
        $mydb->setQuery('SELECT * FROM ' . self::$tblname . ' ORDER BY APPLICANTID DESC');
        return $mydb->loadResultList();
    }

    public function find_applicant($id = '', $name = ''): int
    {
        global $mydb;
        $mydb->setQuery('SELECT COUNT(*) AS cnt FROM ' . self::$tblname . ' WHERE APPLICANTID = ? OR LNAME = ?', [$id, $name]);
        $row = $mydb->loadSingleResult();
        return (int)($row->cnt ?? 0);
    }

    public function find_all_applicant($lname = '', $Firstname = '', $mname = ''): int
    {
        global $mydb;
        $mydb->setQuery('SELECT COUNT(*) AS cnt FROM ' . self::$tblname . ' WHERE LNAME = ? AND FNAME = ? AND MNAME = ?', [$lname, $Firstname, $mname]);
        $row = $mydb->loadSingleResult();
        return (int)($row->cnt ?? 0);
    }

    public function single_applicant($id = ''): ?object
    {
        global $mydb;
        $mydb->setQuery('SELECT * FROM ' . self::$tblname . ' WHERE APPLICANTID = ? LIMIT 1', [$id]);
        return $mydb->loadSingleResult();
    }

    public function select_applicant($id = ''): ?object
    {
        return $this->single_applicant($id);
    }

    public function applicantAuthentication(string $U_USERNAME, string $plainPassword): bool
    {
        global $mydb;
        $mydb->setQuery('SELECT * FROM tblapplicants WHERE USERNAME = ? LIMIT 1', [$U_USERNAME]);
        $emp_found = $mydb->loadSingleResult();
        if (!$emp_found) {
            return false;
        }

        $rehashCallback = function (string $newHash) use ($mydb, $emp_found): void {
            $mydb->setQuery('UPDATE tblapplicants SET PASS = ? WHERE APPLICANTID = ?', [$newHash, $emp_found->APPLICANTID]);
        };

        if (!verify_password_hash($plainPassword, (string)$emp_found->PASS, $rehashCallback)) {
            return false;
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        $_SESSION['APPLICANTID'] = $emp_found->APPLICANTID;
        $_SESSION['USERNAME'] = $emp_found->USERNAME;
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
            $this->id = $mydb->insert_id() ?: ($attributes['APPLICANTID'] ?? null);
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
        $sql = 'UPDATE ' . self::$tblname . ' SET ' . implode(', ', $sets) . ' WHERE APPLICANTID = ?';
        return $mydb->setQuery($sql, $params);
    }

    public function APLupdate($id = 0): bool
    {
        return $this->update($id);
    }

    public function delete($id = ''): bool
    {
        global $mydb;
        return $mydb->setQuery('DELETE FROM ' . self::$tblname . ' WHERE APPLICANTID = ?', [$id]);
    }
}
