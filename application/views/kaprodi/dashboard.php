<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kaprodi - Siakad FTTK</title>
    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fc;
            font-family: 'Poppins', sans-serif;
            color: #5a5c69;
        }

        /* Navbar Styling */
        .navbar-custom {
            background-color: #ffffff;
            box-shadow: 0 .15rem 1.75rem 0 rgba(58, 59, 69, .15);
            padding: 1rem 2rem;
            margin-bottom: 2rem;
        }

        /* Card Styling */
        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            background: #fff;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 0.5rem 2rem 0 rgba(58, 59, 69, 0.15);
        }
        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #e3e6f0;
            padding: 1.25rem 1.5rem;
            border-radius: 1rem 1rem 0 0 !important;
            font-weight: 600;
            color: #4e73df;
            display: flex;
            align-items: center;
        }

        /* Form Elements */
        .form-control {
            border-radius: 0.5rem;
            border: 1px solid #d1d3e2;
            padding: 12px 15px;
            font-size: 0.9rem;
        }
        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }
        label {
            font-weight: 500;
            font-size: 0.85rem;
            color: #858796;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Custom Buttons */
        .btn {
            border-radius: 0.5rem;
            padding: 10px 20px;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }
        .btn-primary-custom {
            background-color: #4e73df;
            color: white;
            border: none;
        }
        .btn-primary-custom:hover {
            background-color: #2e59d9;
            color: white;
        }

        /* Table Styling */
        .table thead th {
            border-top: none;
            border-bottom: 2px solid #e3e6f0;
            font-weight: 700;
            color: #4e73df;
            text-transform: uppercase;
            font-size: 0.8rem;
        }
        .table td {
            vertical-align: middle;
            font-size: 0.95rem;
        }
        .icon-circle {
            width: 45px; 
            height: 45px; 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-custom d-flex justify-content-between align-items-center sticky-top">
        <div class="d-flex align-items-center">
            <div class="icon-circle bg-primary text-white mr-3">
                <i class="fas fa-university"></i>
            </div>
            <div>
                <h5 class="m-0 font-weight-bold text-dark">Portal Kaprodi</h5>
                <small class="text-secondary">Sistem Penjaminan Mutu & Kuesioner</small>
            </div>
        </div>
        <a href="<?= base_url('index.php/auth/logout') ?>" class="btn btn-outline-danger btn-sm px-4">
            <i class="fas fa-sign-out-alt mr-2"></i> Logout
        </a>
    </nav>

    <div class="container pb-5">
        <div class="row">
            
            <div class="col-lg-5 col-md-12 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="icon-circle bg-warning text-white mr-3 shadow-sm">
                            <i class="fas fa-calendar-plus"></i>
                        </div>
                        <div>
                            <span class="d-block text-dark">Buat Periode Baru</span>
                            <small class="text-muted">Mulai sesi kuesioner baru</small>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('index.php/kaprodi/buat_periode') ?>" method="post">
                            <div class="form-group">
                                <label>Keterangan Periode</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0 rounded-left"><i class="fas fa-tag text-gray-400"></i></span>
                                    </div>
                                    <input type="text" name="keterangan" class="form-control border-left-0" placeholder="Contoh: Evaluasi Genap 2025" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-warning btn-block text-white mt-4 shadow-sm">
                                <i class="fas fa-plus-circle mr-2"></i> Buat Periode
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-7 col-md-12 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <div class="icon-circle bg-success text-white mr-3 shadow-sm">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <div>
                            <span class="d-block text-dark">Tambah Pertanyaan</span>
                            <small class="text-muted">Isi bank soal untuk mahasiswa</small>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('index.php/kaprodi/tambah_pertanyaan') ?>" method="post">
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <label>Target Periode</label>
                                    <select name="id_periode" class="form-control custom-select">
                                        <?php foreach($periode as $p): ?>
                                            <option value="<?= $p->id_periode ?>">
                                                <?= $p->keterangan ?> (<?= ucfirst($p->status_periode) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Isi Pertanyaan</label>
                                <textarea name="pertanyaan" class="form-control" rows="2" placeholder="Masukkan pertanyaan..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-success btn-block mt-3 shadow-sm">
                                <i class="fas fa-save mr-2"></i> Simpan ke Bank Soal
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mt-2">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-history mr-2"></i> Monitoring & Laporan Kuesioner</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead class="bg-light">
                            <tr>
                                <th width="5%" class="text-center">ID</th>
                                <th>Keterangan Periode</th>
                                <th class="text-center" width="15%">Status</th>
                                <th class="text-center" width="30%">Aksi & Laporan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($periode as $p): ?>
                            <tr>
                                <td class="text-center font-weight-bold text-secondary">#<?= $p->id_periode ?></td>
                                <td class="font-weight-bold text-dark">
                                    <?= $p->keterangan ?>
                                </td>
                                <td class="text-center">
                                    <?php if(strtolower($p->status_periode) == 'aktif'): ?>
                                        <span class="badge badge-success px-3 py-2 shadow-sm rounded-pill">
                                            <i class="fas fa-check-circle mr-1"></i> Aktif
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary px-3 py-2 shadow-sm rounded-pill">
                                            <i class="fas fa-lock mr-1"></i> Selesai
                                        </span>
                                    <?php endif; ?>
                                </td>
                                
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="<?= base_url('index.php/kaprodi/summary/'.$p->id_periode) ?>" 
                                           class="btn btn-sm btn-info text-white shadow-sm mr-2" 
                                           title="Lihat Grafik Statistik">
                                            <i class="fas fa-chart-pie mr-1"></i> Summary
                                        </a>

                                        <a href="<?= base_url('index.php/kaprodi/lihat_responden/'.$p->id_periode) ?>" 
                                           class="btn btn-sm btn-primary-custom shadow-sm"
                                           title="Lihat Jawaban Mahasiswa">
                                            <i class="fas fa-users mr-1"></i> Jawaban Mhs
                                        </a>
                                    </div>
                                </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <?php if(empty($periode)): ?>
                    <div class="text-center py-5">
                        <img src="https://img.icons8.com/clouds/100/000000/empty-box.png"/>
                        <p class="text-gray-500 mt-3">Belum ada data periode kuesioner.</p>
                    </div>
                <?php endif; ?>
                
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Aktifkan Tooltip jika ada (opsional)
        $(function () {
          $('[data-toggle="tooltip"]').tooltip()
        })
    </script>
</body>
</html>