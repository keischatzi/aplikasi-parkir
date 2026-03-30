<?php
require_once '../../../helpers/session.php';
require_role('admin');

$page = 'user';
$page_title = 'Tambah User - Aplikasi Parkir';

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = escape_string($_POST['nama_lengkap'] ?? '');
    $username = escape_string($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = escape_string($_POST['role'] ?? '');

    // Validasi
    if (empty($nama_lengkap) || empty($username) || empty($password) || empty($role)) {
        $error = 'Semua field harus diisi!';
    } else if (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } else {
        // Check duplicate username
        $check = query("SELECT id_user FROM tb_user WHERE username='$username'");
        if (!empty($check)) {
            $error = 'Username sudah digunakan!';
        } else {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            $query = "INSERT INTO tb_user (nama_lengkap, username, password, role, status_aktif)
                      VALUES ('$nama_lengkap', '$username', '$hashed_password', '$role', 1)";

            if (execute($query)) {
                log_aktivitas($_SESSION['id_user'], 'Menambah user baru: ' . $username);
                redirect('index.php', 'User berhasil ditambahkan!', 'success');
            } else {
                $error = 'Gagal menambah user!';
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
                <h5 class="mb-0"><i class="bi bi-person-plus"></i> Tambah User</h5>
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
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                        <small class="text-muted">Minimal 6 karakter</small>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin">Admin</option>
                            <option value="petugas">Petugas</option>
                            <option value="owner">Owner</option>
                        </select>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../../../templates/footer.php'; ?>
