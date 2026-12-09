<?php
require_once __DIR__.'/ManagementController.php';
require_once __DIR__.'/../models/MajorModel.php';
class ClassController extends ManagementController {
    protected $section='classes';
    private $model,$majors;
    public function __construct() { parent::__construct(); $this->model=new ClassModel($this->db); $this->majors=new MajorModel($this->db); }
    public function index() { $this->listing($this->model); }
    public function create() { $this->admin(); $this->form(null); }
    public function edit($id=null) { $this->admin(); if (!is_string($id)||$id==='') $this->redirect('Thiếu mã lớp.','danger'); $this->form($id); }
    private function form($id) {
        $editing=$id!==null; $item=$editing?$this->model->findById($id):['class_code'=>'','class_name'=>'','major_code'=>''];
        if (!$item) $this->redirect('Không tìm thấy lớp.','danger');
        $error='';
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            $this->verifyPost(); $item=['class_code'=>$editing?$id:strtoupper($this->field('class_code')),'class_name'=>$this->field('class_name'),'major_code'=>$this->field('major_code')];
            if (!preg_match('/^[A-Za-z0-9_-]{1,15}$/D',$item['class_code']) || $item['class_name']==='' || mb_strlen($item['class_name'],'UTF-8')>100 || !$this->majors->find($item['major_code'])) $error='Kiểm tra mã lớp (1–15 ký tự), tên lớp (1–100 ký tự) và chuyên ngành.';
            elseif (!$editing && $this->model->findById($item['class_code'])) $error='Mã lớp đã tồn tại.';
            else { try { if ($editing) $this->model->update($id,$item['class_name'],$item['major_code']); else $this->model->create($item['class_code'],$item['class_name'],$item['major_code']); $this->redirect('Lưu lớp thành công!'); } catch(PDOException $e) { $error='Không thể lưu lớp. Kiểm tra dữ liệu.'; } }
        }
        $this->render('form',['item'=>$item,'editing'=>$editing,'error'=>$error,'majors'=>$this->majors->all()]);
    }
    public function delete($id=null) { $this->admin(); $this->verifyPost(); try { if (is_string($id)&&$this->model->deleteUnused($id)) $this->redirect('Xóa lớp thành công!'); $this->redirect('Không thể xóa lớp đang có sinh viên hoặc không tồn tại.','warning'); } catch(PDOException $e) { $this->redirect('Không thể xóa lớp.','danger'); } }
}
