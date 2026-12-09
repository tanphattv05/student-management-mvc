<?php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/MajorModel.php';
require_once __DIR__ . '/../models/ClassModel.php';
class MajorController {
    private $model;
    private $classes;
    public function __construct() {
        if (!isset($_SESSION['user'])) { header('Location: index.php?action=login'); exit; }
        $db = new DataBase();
        $this->model = new MajorModel($db);
        $this->classes = (new ClassModel($db))->all();
        if (empty($_SESSION['major_token'])) $_SESSION['major_token'] = bin2hex(random_bytes(32));
    }
    private function admin() {
        if ($_SESSION['user']['role'] !== 'admin') { http_response_code(403); exit('Bạn không có quyền thực hiện chức năng này!'); }
    }
    private function verifyPost() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Yêu cầu không hợp lệ.'); }
        if (!is_string($_POST['token'] ?? null) || !hash_equals($_SESSION['major_token'], $_POST['token'])) { http_response_code(403); exit('Mã xác thực không hợp lệ.'); }
    }
    private function redirect($message, $type='success') {
        $_SESSION['major_flash'] = [$message, $type];
        header('Location: index.php?action=majors'); exit;
    }
    public function index() {
        $q = trim((string)($_GET['q'] ?? ''));
        $majors = $this->model->search($q);
        $classes = $this->classes;
        $flash = $_SESSION['major_flash'] ?? null;
        unset($_SESSION['major_flash']);
        require __DIR__ . '/../views/majors/index.php';
    }
    public function create() { $this->admin(); $this->form(null); }
    public function edit($id = null) { $this->admin(); if (!$id) $this->redirect('Thiếu mã chuyên ngành.', 'danger'); $this->form($id); }
    private function form($id) {
        $editing = $id !== null;
        $major = $editing ? $this->model->find($id) : ['major_code'=>'','major_name'=>''];
        if (!$major) $this->redirect('Không tìm thấy chuyên ngành.', 'danger');
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyPost();
            $major['major_code'] = $editing ? $id : strtoupper(trim((string)($_POST['major_code'] ?? '')));
            $major['major_name'] = trim((string)($_POST['major_name'] ?? ''));
            if (!preg_match('/^[A-Z0-9]{1,5}$/D', $major['major_code']) || $major['major_name'] === '' || mb_strlen($major['major_name'], 'UTF-8') > 100) {
                $error = 'Mã gồm 1–5 chữ cái hoặc chữ số; tên gồm 1–100 ký tự.';
            } elseif (!$editing && $this->model->find($major['major_code'])) {
                $error = 'Mã chuyên ngành đã tồn tại!';
            } else {
                try {
                    if ($editing) $this->model->update($id, $major['major_name']);
                    else $this->model->create($major['major_code'], $major['major_name']);
                    $this->redirect($editing ? 'Cập nhật thành công!' : 'Thêm chuyên ngành thành công!');
                } catch (PDOException $e) { $error = 'Không thể lưu chuyên ngành. Vui lòng kiểm tra dữ liệu.'; }
            }
        }
        $classes = $this->classes;
        require __DIR__ . '/../views/majors/form.php';
    }
    public function delete($id = null) {
        $this->admin(); $this->verifyPost();
        try {
            if ($id && $this->model->deleteUnused($id)) $this->redirect('Xóa chuyên ngành thành công!');
            $this->redirect('Không thể xóa: chuyên ngành đang có lớp hoặc không tồn tại.', 'warning');
        } catch (PDOException $e) { $this->redirect('Không thể xóa chuyên ngành.', 'danger'); }
    }
}
