<?php require __DIR__.'/../layouts/header.php'; require __DIR__.'/../layouts/sidebar.php'; ?>
<div class="col-md-9">
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3"><h4>QUẢN LÝ TÀI KHOẢN</h4>
<?php if ($_SESSION['user']['role']==='admin'): ?><a class="btn btn-success" href="index.php?action=user-create">+ Thêm tài khoản</a><?php endif; ?></div>
<?php if ($flash): ?><div class="alert alert-<?= htmlspecialchars($flash[1]) ?>"><?= htmlspecialchars($flash[0]) ?></div><?php endif; ?>
<form method="get" class="d-flex gap-2 mb-3"><input type="hidden" name="action" value="users"><input class="form-control" name="q" placeholder="Tìm kiếm tài khoản" value="<?= htmlspecialchars($q) ?>"><button class="btn btn-primary">Tìm kiếm</button><a class="btn btn-outline-secondary" href="index.php?action=users">Tất cả</a></form>
<p class="text-muted">Kết quả: <?= count($rows) ?></p>
<div class="table-responsive"><table class="table table-striped border align-middle"><thead class="table-dark"><tr><th>Tên đăng nhập</th><th>Phân quyền</th><?php if ($_SESSION['user']['role']==='admin'): ?><th>Thao tác</th><?php endif; ?></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><?= htmlspecialchars((string)$r['username']) ?></td><td><?= htmlspecialchars((string)$r['role']) ?></td>
<?php if ($_SESSION['user']['role']==='admin'): ?><td><a class="btn btn-warning btn-sm" href="index.php?action=user-edit&amp;id=<?= rawurlencode($r['username']) ?>">Sửa</a>
<?php if ($r['username']===$_SESSION['user']['username']): ?><span class="text-muted small">Tài khoản hiện tại</span><?php else: ?>
<form method="post" class="d-inline" action="index.php?action=user-delete&amp;id=<?= rawurlencode($r['username']) ?>" onsubmit="return confirm('Bạn có chắc muốn xóa?')"><input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['management_token']) ?>"><button class="btn btn-danger btn-sm">Xóa</button></form><?php endif; ?></td><?php endif; ?></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="99" class="text-center">Không tìm thấy dữ liệu.</td></tr><?php endif; ?></tbody></table></div></div>
<?php require __DIR__.'/../layouts/footer.php'; ?>
