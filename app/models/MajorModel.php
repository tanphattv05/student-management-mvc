<?php
// app/models/MajorModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class MajorModel {
    public $major_code;
    public $major_name;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    public function all() {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM majors ORDER BY major_name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function search($q) {
        $stmt = $this->db->getConnection()->prepare('SELECT m.*, (SELECT COUNT(*) FROM classes c WHERE c.major_code=m.major_code) AS class_count FROM majors m WHERE m.major_code LIKE ? OR m.major_name LIKE ? ORDER BY m.major_name');
        $stmt->execute(['%'.$q.'%', '%'.$q.'%']);
        return $stmt->fetchAll();
    }
    public function find($code) {
        $stmt = $this->db->getConnection()->prepare('SELECT * FROM majors WHERE major_code=?');
        $stmt->execute([$code]);
        return $stmt->fetch();
    }
    public function create($code, $name) {
        return $this->db->getConnection()->prepare('INSERT INTO majors (major_code, major_name) VALUES (?, ?)')->execute([$code, $name]);
    }
    public function update($code, $name) {
        return $this->db->getConnection()->prepare('UPDATE majors SET major_name=? WHERE major_code=?')->execute([$name, $code]);
    }
    public function deleteUnused($code) {
        $pdo = $this->db->getConnection();
        $pdo->beginTransaction();
        try {
            $lock = $pdo->prepare('SELECT major_code FROM majors WHERE major_code=? FOR UPDATE');
            $lock->execute([$code]);
            if (!$lock->fetch()) { $pdo->rollBack(); return false; }
            $check = $pdo->prepare('SELECT class_code FROM classes WHERE major_code=? LIMIT 1 FOR UPDATE');
            $check->execute([$code]);
            if ($check->fetch()) { $pdo->rollBack(); return false; }
            $stmt = $pdo->prepare('DELETE FROM majors WHERE major_code=?');
            $stmt->execute([$code]);
            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }
}
