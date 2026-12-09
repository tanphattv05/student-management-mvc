<?php require __DIR__.'/../layouts/header.php'; require __DIR__.'/../layouts/sidebar.php'; ?>
<div class="col-md-9"><h4><?= $editing ? 'SỬA' : 'THÊM' ?> TÀI KHOẢN</h4>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" class="card card-body"><input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['management_token']) ?>">
<label for="username" class="form-label">Tên đăng nhập</label><input id="username" class="form-control mb-3" name="username" maxlength="50" required value="<?= htmlspecialchars($item['username']) ?>" <?= $editing?'readonly':'' ?>>
<label for="password" class="form-label">Mật khẩu <?= $editing?'mới (để trống nếu giữ nguyên)':'' ?></label><input id="password" type="password" class="form-control mb-3" name="password" minlength="6" maxlength="72" autocomplete="new-password" <?= $editing?'':'required' ?>>
<label for="role" class="form-label">Phân quyền</label><select id="role" class="form-select mb-3" name="role" <?= $self?'disabled':'' ?>><option value="user" <?= $item['role']==='user'?'selected':'' ?>>User</option><option value="admin" <?= $item['role']==='admin'?'selected':'' ?>>Admin</option></select>
<?php if ($self): ?><p class="text-muted">Không thể hạ quyền tài khoản đang đăng nhập.</p><?php endif; ?>
<div><button class="btn btn-primary">Lưu</button> <a class="btn btn-secondary" href="index.php?action=users">Quay lại</a></div></form></div>
<?php require __DIR__.'/../layouts/footer.php'; ?>
