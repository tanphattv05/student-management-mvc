<?php
require_once __DIR__.'/ManagementController.php';
require_once __DIR__.'/../models/UserModel.php';
class UserController extends ManagementController {
    protected $section='users';
    private $model;
    public function __construct() { parent::__construct(); $this->admin(); $this->model=new UserModel($this->db); }
    public function index() { $this->listing($this->model); }
    public function create() { $this->form(null); }
    public function edit($id=null) { if (!is_string($id)||$id==='') $this->redirect('Thiếu tên đăng nhập.','danger'); $this->form($id); }
    private function form($id) {
        $editing=$id!==null; $item=$editing?$this->model->find($id):['username'=>'','role'=>'user'];
        if (!$item) $this->redirect('Không tìm thấy tài khoản.','danger');
        $self=$editing && $item['username']===$_SESSION['user']['username']; $error='';
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            $this->verifyPost(); $item['username']=$editing?$item['username']:$this->field('username');
            $item['role']=$self?'admin':$this->field('role'); $password=$this->field('password');
            if (!preg_match('/^[A-Za-z0-9_.-]{1,50}$/D',$item['username']) || !in_array($item['role'],['admin','user'],true)) $error='Tên đăng nhập hoặc quyền không hợp lệ.';
            elseif ((!$editing || $password!=='') && (strlen($password)<6 || strlen($password)>72)) $error='Mật khẩu cần từ 6 đến 72 byte.';
            elseif (!$editing && $this->model->find($item['username'])) $error='Tên đăng nhập đã tồn tại.';
            else { try { if ($editing) $this->model->update($item['username'],$password,$item['role']); else $this->model->create($item['username'],$password,$item['role']); $this->redirect('Lưu tài khoản thành công!'); } catch(PDOException $e) { $error='Không thể lưu tài khoản.'; } }
        }
        $this->render('form',['item'=>$item,'editing'=>$editing,'error'=>$error,'self'=>$self]);
    }
    public function delete($id=null) {
        $this->verifyPost(); $item=is_string($id)?$this->model->find($id):false;
        if (!$item || $item['username']===$_SESSION['user']['username']) $this->redirect('Không thể xóa tài khoản đang đăng nhập hoặc không tồn tại.','warning');
        try { $this->model->delete($item['username']); $this->redirect('Xóa tài khoản thành công!'); } catch(PDOException $e) { $this->redirect('Không thể xóa tài khoản.','danger'); }
    }
}
