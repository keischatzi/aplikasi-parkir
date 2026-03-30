<?php
require_once '../../../helpers/session.php';
require_role('admin');

$page = 'user';
$page_title = 'Edit User - Aplikasi Parkir';

// Get user data
$id_user = (int)($_GET['id'] ?? 0);
if ($id_user === 0) {
    redirect('index.php', 'User tidak ditemukan!', 'error');
}

$user_data = query("SELECT * FROM tb_user WHERE id_user=$id_user");
if (empty($user_data)) {
    redirect('index.php', 'User tidak ditemukan!', 'error');
}

$user = $user_data[0];

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = escape_string($_POST['nama_lengkap'] ?? '');
    $username = escape_string($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = escape_string($_POST['role'] ?? '');
    $status_aktif = isset($_POST['status_aktif']) ? 1 : 0;

    // Validasi
    if (empty($nama_lengkap) || empty($username) || empty($role)) {
        $error = 'Semua field harus diisi!';
    } else {
        // Check duplicate username (exclude current user)
        $check = query("SELECT id_user FROM tb_user WHERE username='$username' AND id_user != $id_user");
        if (!empty($check)) {
            $error = 'Username sudah digunakan!';
        } else {
            if (!empty($password)) {
                if (strlen($password) < 6) {
                    $error = 'Password minimal 6 karakter!';
                } else {
                    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                    $query = "UPDATE tb_user SET nama_lengkap='$nama_lengkap', username='$username',
                              password='$hashed_password', role='$role', status_aktif=$status_aktif
                              WHERE id_user=$id_user";
                }
            } else {
                $query = "UPDATE tb_user SET nama_lengkap='$nama_lengkap', username='$username',
                          role='$role', status_aktif=$status_aktif
                          WHERE id_user=$id_user";
            }

            if (isset($query) && execute($query)) {
                log_aktivitas($_SESSION['id_user'], 'Mengubah data user: ' . $username);
                redirect('index.php', 'User berhasil diubah!', 'success');
            } else {
                $error = 'Gagal mengubah user!';
            }
        }
    }
}

include '../../../templates/header.php';
?>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pencil"></i> Edit User</h5>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap"
                               value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username"
                               value="<?= htmlspecialchars($user['username']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password Baru</label>
                        <input type="password" class="form-control" id="password" name="password">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="petugas" <?= $user['role'] === 'petugas' ? 'selected' : '' ?>>Petugas</option>
                            <option value="owner" <?= $user['role'] === 'owner' ? 'selected' : '' ?>>Owner</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="status_aktif" name="status_aktif"
                                   <?= $user['status_aktif'] ? 'checked' : '' ?>>
                            <label class="form-check-label" for="status_aktif">
                                Status Aktif
                            </label>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../../../templates/footer.php'; ?>
