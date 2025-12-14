<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa - Siakad FTTK</title>
    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fc;
            font-family: 'Poppins', sans-serif;
            color: #5a5c69;
        }

        /* Navbar & Header */
        .navbar-custom {
            background-color: #ffffff;
            box-shadow: 0 .15rem 1.75rem 0 rgba(58, 59, 69, .15);
        }
        
        .welcome-card {
            background: linear-gradient(45deg, #4e73df, #224abe);
            color: white;
            border: none;
            border-radius: 1rem;
            margin-bottom: 2rem;
        }

        /* Card Styling */
        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
        }
        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #e3e6f0;
            padding: 1.25rem 1.5rem;
            border-radius: 1rem 1rem 0 0 !important;
            font-weight: 600;
            color: #4e73df;
        }

        /* Button Custom */
        .btn-action {
            border-radius: 50px;
            padding: 6px 15px; /* Sedikit diperkecil agar muat 2 tombol */
            font-size: 0.85rem;
            font-weight: 500;
            box-shadow: 0 2px 4px rgba(50, 50, 93, 0.11), 0 1px 3px rgba(0, 0, 0, 0.08);
            transition: all 0.3s;
        }
        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(50, 50, 93, 0.1), 0 3px 6px rgba(0, 0, 0, 0.08);
        }

        /* Table */
        .table thead th {
            border-top: none;
            border-bottom: 2px solid #e3e6f0;
            text-transform: uppercase;
            font-size: 0.8rem;
            font-weight: 700;
            color: #858796;
            letter-spacing: 0.5px;
        }
        .table td { vertical-align: middle; }
    </style>
</head>
<body>

    <nav class="navbar navbar-custom navbar-expand mb-4 topbar static-top">
        <div class="container">
            <a class="navbar-brand text-primary font-weight-bold" href="#">
                <i class="fas fa-graduation-cap mr-2"></i>SIAKAD FTTK
            </a>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link text-danger font-weight-bold" href="<?= base_url('auth/logout') ?>">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container pb-5">
        
        <div class="card welcome-card shadow">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h3 class="font-weight-bold mb-1">Halo, <?= $user ?>! 👋</h3>
                        <p class="mb-0 opacity-75">Mahasiswa</p>
                        <p class="mt-2 mb-0 small text-white-50">Silakan isi kuesioner evaluasi pembelajaran yang tersedia di bawah ini untuk kemajuan akademik.</p>
                    </div>
                    <div class="col-md-4 text-center d-none d-md-block">
                        <i class="fas fa-user-graduate fa-5x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-list-alt mr-2"></i> Daftar Kuesioner Aktif</span>
                <span class="badge badge-success px-3 py-2 rounded-pill">Periode Berjalan</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th>Keterangan Periode</th>
                                <th width="15%" class="text-center">Status</th>
                                <th width="30%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            if(empty($periode)) {
                                echo "<tr><td colspan='4' class='text-center py-5 text-muted'><i class='fas fa-folder-open fa-2x mb-3 d-block'></i>Belum ada periode kuesioner yang aktif saat ini.</td></tr>";
                            } else {
                                foreach($periode as $p): ?>
                                <tr>
                                    <td class="text-center font-weight-bold text-secondary"><?= $no++ ?></td>
                                    <td>
                                        <div class="font-weight-bold text-dark"><?= $p->keterangan ?></div>
                                        <small class="text-muted"><i class="far fa-clock mr-1"></i> Wajib diisi</small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-info px-3 py-1 rounded-pill">
                                            <i class="fas fa-spinner mr-1"></i> Tersedia
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?= base_url('mahasiswa/isi_kuesioner/'.$p->id_periode) ?>" 
                                           class="btn btn-primary btn-action text-white mr-1 mb-1">
                                            <i class="fas fa-pen-alt mr-1"></i> Isi
                                        </a>

                                        <a href="<?= base_url('mahasiswa/lihat_jawaban/'.$p->id_periode) ?>" 
                                           class="btn btn-outline-info btn-action mb-1">
                                            <i class="fas fa-eye mr-1"></i> Lihat
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; 
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>