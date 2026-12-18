<?php
require_once __DIR__ . "/../model/database.php";

if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

class Buku {
    protected $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllBuku() {
        return $this->db->table('buku')->get();
    }

    public function getBukuById($id) {
        return $this->db->table('buku')->where(['id' => $id])->get();
    }

    public function addBuku($data) {
        return $this->db->table('buku')->insert($data);
    }

    public function updateBuku($id, $data) {
        return $this->db->table('buku')->where(['id' => $id])->update($data);
    }

    public function deleteBuku($id) {
        return $this->db->table('buku')->where(['id' => $id])->delete();
    }
}
