<?php
// app/models/ClassModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class ClassModel {
    public $class_code;
    public $class_name;
    public $major_code;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    public function all() {
        $pdo = $this->db->getConnection();
        $sql = "SELECT c.*, m.major_name 
                FROM classes c 
                JOIN majors m ON c.major_code = m.major_code 
                ORDER BY c.class_code ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function findById($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM classes WHERE class_code = :code LIMIT 1");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function search($q) {
        $s=$this->db->getConnection()->prepare('SELECT c.*, m.major_name, (SELECT COUNT(*) FROM students s WHERE s.class_code=c.class_code) AS student_count FROM classes c JOIN majors m ON m.major_code=c.major_code WHERE c.class_code LIKE ? OR c.class_name LIKE ? OR m.major_name LIKE ? ORDER BY c.class_code');
        $s->execute(array_fill(0,3,'%'.$q.'%')); return $s->fetchAll();
    }
    public function create($code,$name,$major) {
        return $this->db->getConnection()->prepare('INSERT INTO classes(class_code,class_name,major_code) VALUES(?,?,?)')->execute([$code,$name,$major]);
    }
    public function update($code,$name,$major) {
        return $this->db->getConnection()->prepare('UPDATE classes SET class_name=?,major_code=? WHERE class_code=?')->execute([$name,$major,$code]);
    }
    public function deleteUnused($code) {
        $pdo=$this->db->getConnection(); $pdo->beginTransaction();
        try {
            $s=$pdo->prepare('SELECT class_code FROM classes WHERE class_code=? FOR UPDATE'); $s->execute([$code]);
            if (!$s->fetch()) { $pdo->rollBack(); return false; }
            $s=$pdo->prepare('SELECT student_id FROM students WHERE class_code=? LIMIT 1 FOR UPDATE'); $s->execute([$code]);
            if ($s->fetch()) { $pdo->rollBack(); return false; }
            $s=$pdo->prepare('DELETE FROM classes WHERE class_code=?'); $s->execute([$code]); $pdo->commit(); return true;
        } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
    }

}
