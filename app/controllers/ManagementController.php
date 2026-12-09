<?php
require_once __DIR__.'/../../config/DataBase.php';
require_once __DIR__.'/../models/ClassModel.php';
abstract class ManagementController {
    protected $db, $classes;
    protected $section;
    public function __construct() {
        if (!isset($_SESSION['user'])) { header('Location: index.php?action=login'); exit; }
        $this->db=new DataBase();
        $this->classes=(new ClassModel($this->db))->all();
        if (empty($_SESSION['management_token'])) $_SESSION['management_token']=bin2hex(random_bytes(32));
    }
    protected function admin() {
        if ($_SESSION['user']['role']!=='admin') { http_response_code(403); exit('Bạn không có quyền thực hiện chức năng này.'); }
    }
    protected function verifyPost() {
        if ($_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405); exit('Yêu cầu không hợp lệ.'); }
        if (!is_string($_POST['token']??null) || !hash_equals($_SESSION['management_token'],$_POST['token'])) { http_response_code(403); exit('Mã xác thực không hợp lệ.'); }
    }
    protected function redirect($message,$type='success') {
        $_SESSION['management_flash'][$this->section]=[$message,$type];
        header('Location: index.php?action='.$this->section); exit;
    }
    protected function render($view,$data) {
        $classes=$this->classes; extract($data,EXTR_SKIP);
        require __DIR__.'/../views/'.$this->section.'/'.$view.'.php';
    }
    protected function listing($model) {
        $q=is_string($_GET['q']??null)?trim($_GET['q']):'';
        $flash=$_SESSION['management_flash'][$this->section]??null;
        unset($_SESSION['management_flash'][$this->section]);
        $this->render('index',['q'=>$q,'rows'=>$model->search($q),'flash'=>$flash]);
    }
    protected function field($name) { return is_string($_POST[$name]??null)?trim($_POST[$name]):''; }
}
