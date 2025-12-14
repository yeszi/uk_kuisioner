<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Executive Dashboard - Pimpinan</title>
    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f3f4f6;
        }
        
        /* Navbar Style */
        .top-bar {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 20px 0;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        /* Card Style */
        .card-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            overflow: hidden;
            background: white;
        }

        .card-header-custom {
            background-color: #fff;
            border-bottom: 2px solid #f1f1f1;
            padding: 20px 25px;
            font-weight: 700;
            color: #2c3e50;
            display: flex;
            align-items: center;
        }

        /* Table Styling */
        .table thead th {
            border-top: none;
            border-bottom: 2px solid #eef2f7;
            background-color: #f8f9fa;
            color: #6c757d;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .table td {
            vertical-align: middle;
            border-top: 1px solid #eef2f7;
            padding: 15px;
        }

        /* Progress Bar di dalam Tabel */
        .progress-small {
            height: 6px;
            border-radius: 3px;
            margin-top: 5px;
            background-color: #e9ecef;
        }
        
        .badge-total {
            background-color: #e3f2fd;
            color: #1565c0;
            padding: 8px 12px;
            border-radius: 8px;
            font-weight: 700;
        }
    </style>
</head>
<body>

    <div class="top-bar">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <i class="fas fa-chart-line fa-2x mr-3"></i>
                <div>
                    <h4 class="mb-0 font-weight-bold">Executive Dashboard</h4>
                    <small class="text-white-50">Laporan Hasil Kuisioner Mahasiswa</small>
                </div>
            </div>
            <a href="<?= base_url('index.php/auth/logout') ?>" class="btn btn-light text-primary font-weight-bold shadow-sm">
                <i class="fas fa-sign-out-alt mr-2"></i> Logout
            </a>
        </div>
    </div>

    <div class="container pb-5">
        
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card card-custom">
                    <div class="card-header-custom">
                        <i class="fas fa-chart-pie mr-2 text-primary"></i> Visualisasi Data
                    </div>
                    <div class="card-body">
                        <canvas id="summaryChart" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card card-custom">
                    <div class="card-header-custom justify-content-between">
                        <span><i class="fas fa-list-alt mr-2 text-success"></i> Detail Data Pengisian</span>
                        <button class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                            <i class="fas fa-print"></i> Cetak Laporan
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 40%;">Pertanyaan</th>
                                        <th style="width: 40%;">Pilihan Jawaban</th>
                                        <th style="width: 20%;" class="text-center">Total Responden</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($summary)): ?>
                                        <tr>
                                            <td colspan="3" class="text-center py-5">
                                                <img src="https://img.icons8.com/clouds/100/000000/empty-box.png" alt="Empty">
                                                <p class="text-muted mt-2">Belum ada data pengisian kuisioner.</p>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php 
                                        // Variabel bantu untuk grouping pertanyaan agar tidak berulang (Visual only)
                                        $current_pertanyaan = ''; 
                                        ?>
                                        <?php foreach($summary as $s): ?>
                                        <tr>
                                            <td>
                                                <?php 
                                                // Logika sederhana: Jika pertanyaan sama dengan baris atasnya, kosongkan visualnya biar rapi
                                                if($s->pertanyaan != $current_pertanyaan) {
                                                    echo '<span class="font-weight-bold text-dark">'.$s->pertanyaan.'</span>';
                                                    $current_pertanyaan = $s->pertanyaan;
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div style="width: 15px; height: 15px; background: #4e73df; border-radius: 50%; margin-right: 10px;"></div>
                                                    <?= $s->deskripsi_pilihan ?>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-total"><?= $s->total ?></span>
                                                <div class="progress progress-small mt-2">
                                                    <div class="progress-bar bg-primary" role="progressbar" style="width: <?= ($s->total * 5) ?>%"></div>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mengambil data dari PHP ke JS untuk Grafik
        <?php
            // Kita olah data summary agar bisa masuk ke Chart
            // Format Chart.js butuh Array Label dan Array Data
            $labels = [];
            $data_total = [];
            if(!empty($summary)){
                foreach($summary as $s){
                    // Label kita gabung: Pertanyaan (singkat) - Jawaban
                    // substr pertanyaan biar gak kepanjangan di grafik
                    $short_q = substr($s->pertanyaan, 0, 20) . '...'; 
                    $labels[] = $short_q . ' (' . $s->deskripsi_pilihan . ')';
                    $data_total[] = $s->total;
                }
            }
        ?>

        var ctx = document.getElementById('summaryChart').getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($labels) ?>,
                datasets: [{
                    label: 'Jumlah Pemilih',
                    data: <?= json_encode($data_total) ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f3f3f3' }
                    },
                    x: {
                        grid: { display: false }
                    }
                },
                plugins: {
                    legend: { display: false } // Sembunyikan legenda biar bersih
                }
            }
        });
    </script>

</body>
</html>