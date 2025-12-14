<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Kuisioner</title>
    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f3f4f6; /* Abu-abu muda yang lembut */
            font-family: 'Poppins', sans-serif;
            color: #4b5563;
        }
        
        /* Navbar Simple */
        .navbar-custom {
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.04);
            padding: 1rem 2rem;
            margin-bottom: 2rem;
        }

        /* Card Styling */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            background: #fff;
            margin-bottom: 2rem;
            transition: transform 0.2s;
        }

        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #f0f0f0;
            padding: 1.5rem;
            border-radius: 15px 15px 0 0 !important;
            font-weight: 600;
            color: #1f2937;
            font-size: 1.1rem;
        }

        /* Form Inputs */
        .form-control {
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            padding: 10px 15px;
            height: auto;
            font-size: 0.95rem;
        }
        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.15);
        }

        .form-group label {
            font-weight: 500;
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 8px;
        }

        /* Buttons */
        .btn {
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s;
        }
        .btn-primary-custom {
            background-color: #4e73df;
            color: white;
            border: none;
        }
        .btn-primary-custom:hover {
            background-color: #2e59d9;
            transform: translateY(-2px);
        }

        /* Table Styling */
        .table thead th {
            border-top: none;
            border-bottom: 2px solid #f0f0f0;
            font-weight: 600;
            color: #374151;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.05em;
        }
        .table td {
            vertical-align: middle;
            color: #4b5563;
            border-top: 1px solid #f9fafb;
        }
        .table-hover tbody tr:hover {
            background-color: #f9fafb;
        }

        /* Mahasiswa Section Box */
        #form_mhs {
            background: #eef2ff; /* Biru sangat muda */
            border: 1px dashed #4e73df;
            border-radius: 12px;
            padding: 20px;
            margin-top: 15px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-custom d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <i class="fas fa-user-shield fa-2x text-primary mr-3"></i>
            <div>
                <h5 class="m-0 font-weight-bold text-dark">Panel Admin</h5>
                <small class="text-muted">Kelola User Siakad</small>
            </div>
        </div>
        <a href="<?= base_url('auth/logout') ?>" class="btn btn-outline-danger btn-sm">
            <i class="fas fa-sign-out-alt mr-1"></i> Logout
        </a>
    </nav>

    <div class="container pb-5">
        
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <i class="fas fa-user-plus mr-2 text-primary"></i> Tambah User Baru
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/tambah_user') ?>" method="post">
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <label>Nama Lengkap</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white border-right-0" style="border-radius: 10px 0 0 10px;"><i class="fas fa-user text-muted"></i></span>
                                </div>
                                <input type="text" name="nama" class="form-control border-left-0" style="border-radius: 0 10px 10px 0;" placeholder="ex: Grayesi Silitonga" required>
                            </div>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" placeholder="ex: yeszi" required>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" placeholder="*******" required>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Role / Jabatan</label>
                            <select name="role" id="role_select" class="form-control" onchange="cekRole()">
                                <option value="" disabled selected>- Pilih Role -</option>
                                <option value="kaprodi">Kaprodi</option>
                                <option value="mahasiswa">Mahasiswa</option>
                                <option value="pimpinan">Pimpinan</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                    </div>

                    <div id="form_mhs" style="display:none;">
                        <div class="row align-items-center">
                            <div class="col-md-12 mb-2">
                                <h6 class="text-primary font-weight-bold"><i class="fas fa-graduation-cap mr-1"></i> Detail Mahasiswa</h6>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>NIM (Nomor Induk Mahasiswa)</label>
                                <input type="text" name="nim" class="form-control" placeholder="Masukkan NIM...">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Program Studi</label>
                                <select name="id_prodi" class="form-control">
                                    <?php foreach($list_prodi as $p): ?>
                                        <option value="<?= $p->id_prodi ?>">
                                            <?= $p->nama_prodi ?> - <?= $p->nama_fakultas ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="text-right mt-4">
                        <button type="reset" class="btn btn-light mr-2">Reset</button>
                        <button type="submit" class="btn btn-primary-custom px-4">
                            <i class="fas fa-save mr-1"></i> Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center border-0 pb-0">
                <span><i class="fas fa-users mr-2 text-info"></i> Daftar Pengguna</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <h4>Daftar User</h4>
<table class="table table-bordered table-striped">
    <thead class="thead-dark">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Role</th>
            <th width="20%">Aksi</th> </tr>
    </thead>
    <tbody>
        <?php $no=1; foreach($users as $u): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $u->nama_user ?></td>
            <td><?= $u->username ?></td>
            <td><span class="badge badge-info"><?= $u->role ?></span></td>
            <td>
                <a href="<?= base_url('index.php/admin/edit_user/'.$u->id_user) ?>" class="btn btn-sm btn-warning">
                    Edit
                </a>

                <a href="<?= base_url('index.php/admin/hapus_user/'.$u->id_user) ?>" 
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Yakin ingin menghapus user ini?');">
                    Hapus
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
                </div>
            </div>
        </div>

    </div>

    <script>
        function cekRole() {
            var role = document.getElementById("role_select").value;
            var formMhs = document.getElementById("form_mhs");
            
            // Menggunakan properti style untuk transisi sederhana
            if (role === "mahasiswa") {
                formMhs.style.display = "block";
                // Animasi kecil (opsional)
                formMhs.style.opacity = 0;
                setTimeout(function(){ formMhs.style.opacity = 1; }, 50);
            } else {
                formMhs.style.display = "none";
            }
        }
    </script>
</body>
</html>