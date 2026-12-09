<?php require __DIR__ . '/../layouts/header.php'; require __DIR__ . '/../layouts/sidebar.php'; ?>
<div class="col-md-9">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <h4>QUẢN LÝ CHUYÊN NGÀNH</h4>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?><a class="btn btn-success" href="index.php?action=major-create">+ Thêm chuyên ngành</a><?php endif; ?>
    </div>
    <?php if ($flash): ?><div class="alert alert-<?= htmlspecialchars($flash[1]) ?>"><?= htmlspecialchars($flash[0]) ?></div><?php endif; ?>
    <form method="get" class="d-flex gap-2 mb-3">
        <input type="hidden" name="action" value="majors">
        <input class="form-control" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Tìm theo mã hoặc tên chuyên ngành">
        <button class="btn btn-primary">Tìm kiếm</button><a href="index.php?action=majors" class="btn btn-outline-secondary">Tất cả</a>
    </form>
    <p class="text-muted">Kết quả: <?= count($majors) ?> chuyên ngành</p>
    <div class="table-responsive"><table class="table table-striped border align-middle">
        <thead class="table-dark"><tr><th>Mã ngành</th><th>Tên chuyên ngành</th><th>Số lớp</th><?php if ($_SESSION['user']['role'] === 'admin'): ?><th>Thao tác</th><?php endif; ?></tr></thead>
        <tbody>
        <?php foreach ($majors as $m): ?><tr>
            <td><?= htmlspecialchars($m['major_code']) ?></td><td><?= htmlspecialchars($m['major_name']) ?></td><td><?= (int)$m['class_count'] ?></td>
            <?php if ($_SESSION['user']['role'] === 'admin'): ?><td>
                <a class="btn btn-warning btn-sm" href="index.php?action=major-edit&amp;id=<?= rawurlencode($m['major_code']) ?>">Sửa</a>
                <?php if ((int)$m['class_count'] === 0): ?>
                <form class="d-inline" method="post" action="index.php?action=major-delete&amp;id=<?= rawurlencode($m['major_code']) ?>" onsubmit="return confirm('Bạn có chắc muốn xóa chuyên ngành này?')">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['major_token']) ?>"><button class="btn btn-danger btn-sm">Xóa</button>
                </form>
                <?php else: ?><span class="small text-muted">Đang có lớp</span><?php endif; ?>
            </td><?php endif; ?>
        </tr><?php endforeach; ?>
        <?php if (!$majors): ?><tr><td colspan="<?= $_SESSION['user']['role'] === 'admin' ? 4 : 3 ?>" class="text-center">Không tìm thấy chuyên ngành.</td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
