<?php require __DIR__ . '/../layouts/header.php'; require __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="col-md-9">
    <h4><?= $editing ? 'SỬA CHUYÊN NGÀNH' : 'THÊM CHUYÊN NGÀNH' ?></h4>
    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post" class="card card-body">
        <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['major_token']) ?>">
        <label class="form-label" for="major_code">Mã chuyên ngành</label>
        <input id="major_code" class="form-control mb-3" name="major_code" maxlength="5" pattern="[A-Za-z0-9]{1,5}" required value="<?= htmlspecialchars($major['major_code']) ?>" <?= $editing ? 'readonly' : '' ?>>
        <label class="form-label" for="major_name">Tên chuyên ngành</label>
        <input id="major_name" class="form-control mb-3" name="major_name" maxlength="100" required value="<?= htmlspecialchars($major['major_name']) ?>">
        <div><button class="btn btn-primary">Lưu</button> <a class="btn btn-secondary" href="index.php?action=majors">Quay lại</a></div>
    </form>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
