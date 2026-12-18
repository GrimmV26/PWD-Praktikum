<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'perpustakaan_db');

class Database {
    protected $mysqli;
    protected $query;

    public function __construct() {
        mysqli_report(MYSQLI_REPORT_OFF);
        $this->mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($this->mysqli->connect_errno) {
            die("Koneksi Gagal: " . $this->mysqli->connect_error . " (Pastikan MySQL aktif dan database '" . DB_NAME . "' sudah dibuat/diimpor dari model/db.sql)");
        }

        $this->mysqli->set_charset('utf8mb4');
    }

    public function getConnection() {
        return $this->mysqli;
    }

    public function table($table) {
        $this->query = "SELECT * FROM $table";
        return $this;
    }

    public function where($arr = array()) {
        $sql = ' WHERE ';

        if (count($arr) == 1) {
            foreach ($arr as $key => $value) {
                $escaped = $this->mysqli->real_escape_string((string) $value);
                $sql .= $key . " = '" . $escaped . "'";
            }
        } else {
            foreach ($arr as $key => $value) {
                $escaped = $this->mysqli->real_escape_string((string) $value);
                $sql .= $key . " = '" . $escaped . "' AND ";
            }
            $sql = substr($sql, 0, -5);
        }

        $this->query .= $sql;
        return $this;
    }

    public function get() {
        $result = $this->mysqli->query($this->query);

        if (!$result) {
            die("Query gagal: " . $this->mysqli->error);
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insert($arr = array()) {
        $this->query = str_replace('SELECT * FROM', 'INSERT INTO', $this->query);

        $columns = '';
        $vals = '';

        foreach ($arr as $key => $value) {
            $columns .= $key . ", ";
            $escaped = $this->mysqli->real_escape_string((string) $value);
            $vals .= "'" . $escaped . "', ";
        }

        $this->query .= " (" . substr($columns, 0, -2) . ") VALUES (" . substr($vals, 0, -2) . ")";

        $q = $this->mysqli->prepare($this->query) or die($this->mysqli->error);

        if ($q->execute()) {
            return true;
        }
        return false;
    }

    public function update($arr = array()) {
        $this->query = str_replace('SELECT * FROM', 'UPDATE', $this->query);

        $part = explode(' WHERE ', $this->query);

        $val = '';
        foreach ($arr as $key => $value) {
            $escaped = $this->mysqli->real_escape_string((string) $value);
            $val .= $key . " = '" . $escaped . "', ";
        }

        $this->query = $part[0] . " SET " . substr($val, 0, -2) . " WHERE " . $part[1];

        $q = $this->mysqli->prepare($this->query) or die($this->mysqli->error);

        if ($q->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $this->query = str_replace('SELECT *', 'DELETE', $this->query);
        $q = $this->mysqli->prepare($this->query) or die($this->mysqli->error);

        return $q->execute();
    }
}
