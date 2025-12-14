<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="p-5 bg-light">
    <div class="container">
        <div class="card">
            <div class="card-header bg-warning text-white">
                <h4>Edit Data User</h4>
            </div>
            <div class="card-body">
                <form action="<?= base_url('index.php/admin/update_user') ?>" method="post">
                    <input type="hidden" name="id_user" value="<?= $user->id_user ?>">

                    <div class="form-group">
                        <label>Nama User</label>
                        <input type="text" name="nama" class="form-control" value="<?= $user->nama_user ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" value="<?= $user->username ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Password Baru <small class="text-danger">(Kosongkan jika tidak ingin mengganti password)</small></label>
                        <input type="password" name="password" class="form-control" placeholder="Isi password baru...">
                    </div>

                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" class="form-control">
                            <option value="admin" <?= ($user->role == 'admin') ? 'selected' : '' ?>>Admin</option>
                            <option value="kaprodi" <?= ($user->role == 'kaprodi') ? 'selected' : '' ?>>Kaprodi</option>
                            <option value="mahasiswa" <?= ($user->role == 'mahasiswa') ? 'selected' : '' ?>>Mahasiswa</option>
                            <option value="pimpinan" <?= ($user->role == 'pimpinan') ? 'selected' : '' ?>>Pimpinan</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="<?= base_url('index.php/admin') ?>" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>