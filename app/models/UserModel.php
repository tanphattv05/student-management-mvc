<?php
// app/models/UserModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class UserModel {
    public $username;
    public $password;
    public $role;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    public function authenticate($username, $password) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->bindValue(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function find($username) {
        $s=$this->db->getConnection()->prepare('SELECT username,role FROM users WHERE username=?'); $s->execute([$username]); return $s->fetch();
    }
    public function search($q) {
        $s=$this->db->getConnection()->prepare('SELECT username,role FROM users WHERE username LIKE ? OR role LIKE ? ORDER BY username'); $s->execute(['%'.$q.'%','%'.$q.'%']); return $s->fetchAll();
    }
    public function create($username,$password,$role) {
        return $this->db->getConnection()->prepare('INSERT INTO users(username,password,role) VALUES(?,?,?)')->execute([$username,password_hash($password,PASSWORD_DEFAULT),$role]);
    }
    public function update($username,$password,$role) {
        if ($password==='') return $this->db->getConnection()->prepare('UPDATE users SET role=? WHERE username=?')->execute([$role,$username]);
        return $this->db->getConnection()->prepare('UPDATE users SET role=?,password=? WHERE username=?')->execute([$role,password_hash($password,PASSWORD_DEFAULT),$username]);
    }
    public function delete($username) {
        $s=$this->db->getConnection()->prepare('DELETE FROM users WHERE username=?'); $s->execute([$username]); return $s->rowCount()>0;
    }

}
