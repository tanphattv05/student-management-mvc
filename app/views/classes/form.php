<?php
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/sidebar.php';
?>

<div class="col-md-9">
    <h4><?= $editing ? 'SỬA' : 'THÊM' ?> LỚP</h4>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" class="card card-body">
        <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['management_token']) ?>">

        <label for="class_code" class="form-label">Mã lớp</label>
        <input
            id="class_code"
            class="form-control mb-3"
            name="class_code"
            maxlength="15"
            required
            value="<?= htmlspecialchars($item['class_code']) ?>"
            <?= $editing ? 'readonly' : '' ?>
        >

        <label for="class_name" class="form-label">Tên lớp</label>
        <input
            id="class_name"
            class="form-control mb-3"
            name="class_name"
            maxlength="100"
            required
            value="<?= htmlspecialchars($item['class_name']) ?>"
        >

        <label for="major_code" class="form-label">Chuyên ngành</label>
        <select id="major_code" class="form-select mb-3" name="major_code" required>
            <option value="">-- Chọn chuyên ngành --</option>
            <?php foreach ($majors as $m): ?>
                <option
                    value="<?= htmlspecialchars($m['major_code']) ?>"
                    <?= $item['major_code'] === $m['major_code'] ? 'selected' : '' ?>
                ><?= htmlspecialchars($m['major_name']) ?></option>
            <?php endforeach; ?>
        </select>

        <div>
            <button class="btn btn-primary">Lưu</button>
            <a class="btn btn-secondary" href="index.php?action=classes">Quay lại</a>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
