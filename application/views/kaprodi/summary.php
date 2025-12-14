<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Summary Hasil Kuesioner - Kaprodi</title>
    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body { background-color: #f8f9fc; font-family: 'Poppins', sans-serif; color: #5a5c69; }
        .card { border: none; border-radius: 1rem; box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1); }
        .btn-back { background: #eaecf4; color: #5a5c69; font-weight: 600; border-radius: 0.5rem; }
        .btn-back:hover { background: #d1d3e2; text-decoration: none; color: #5a5c69; }
        .score-box { padding: 15px; border-radius: 10px; text-align: center; color: white; }
        .bg-sb { background-color: #1cc88a; } /* Sangat Baik */
        .bg-b { background-color: #36b9cc; }  /* Baik */
        .bg-c { background-color: #f6c23e; }  /* Cukup */
        .bg-k { background-color: #e74a3b; }  /* Kurang */
    </style>
</head>
<body>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="font-weight-bold text-dark mb-1">Hasil Evaluasi Kuesioner</h4>
                <p class="text-muted mb-0">Periode: <strong><?= isset($periode->keterangan) ? $periode->keterangan : 'Detail Periode' ?></strong></p>
            </div>
            <a href="<?= base_url('index.php/kaprodi') ?>" class="btn btn-back px-4 py-2">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
            </a>
        </div>

        <div class="row mb-4">
            <div class="col-md-3 mb-2">
                <div class="card bg-primary text-white h-100 py-2">
                    <div class="card-body py-2 text-center">
                        <div class="text-xs text-uppercase font-weight-bold mb-1 opacity-75">Total Responden</div>
                        <div class="h2 mb-0 font-weight-bold">
                            <?= isset($total_responden) ? $total_responden : '0' ?> 
                            <span class="text-sm">Mhs</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-9 mb-2">
                <div class="card h-100 border-left-info">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Status Periode</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= isset($periode->status_periode) ? ucfirst($periode->status_periode) : '-' ?>
                            </div>
                        </div>
                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 font-weight-bold text-primary">Grafik Sebaran Jawaban</h6>
            </div>
            <div class="card-body">
                <div class="chart-area" style="height: 300px;">
                    <canvas id="myAreaChart"></canvas>
                </div>
                <div class="mt-4 text-center small">
                    <span class="mr-2"><i class="fas fa-circle text-success"></i> Sangat Baik</span>
                    <span class="mr-2"><i class="fas fa-circle text-info"></i> Baik</span>
                    <span class="mr-2"><i class="fas fa-circle text-warning"></i> Cukup</span>
                    <span class="mr-2"><i class="fas fa-circle text-danger"></i> Kurang</span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 font-weight-bold text-dark">Detail Per Pertanyaan</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" width="100%">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%">No</th>
                                <th>Pertanyaan</th>
                                <th width="10%" class="text-center bg-success text-white">SB</th>
                                <th width="10%" class="text-center bg-info text-white">B</th>
                                <th width="10%" class="text-center bg-warning text-white">C</th>
                                <th width="10%" class="text-center bg-danger text-white">K</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(isset($hasil_kuesioner) && !empty($hasil_kuesioner)): ?>
                                <?php $no=1; foreach($hasil_kuesioner as $row): ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td><?= $row['pertanyaan']; ?></td>
                                    <td class="text-center font-weight-bold"><?= $row['sb']; ?></td>
                                    <td class="text-center font-weight-bold"><?= $row['b']; ?></td>
                                    <td class="text-center font-weight-bold"><?= $row['c']; ?></td>
                                    <td class="text-center font-weight-bold"><?= $row['k']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada data kuesioner yang masuk.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    // Ambil data dari PHP (Jika ada, jika tidak pakai 0)
    // Ini logic sederhana: menjumlahkan total SB, B, C, K dari semua pertanyaan
    <?php 
        $total_sb = 0; $total_b = 0; $total_c = 0; $total_k = 0;
        if(isset($hasil_kuesioner)){
            foreach($hasil_kuesioner as $h){
                $total_sb += $h['sb'];
                $total_b  += $h['b'];
                $total_c  += $h['c'];
                $total_k  += $h['k'];
            }
        }
    ?>

    var ctx = document.getElementById("myAreaChart");
    var myBarChart = new Chart(ctx, {
      type: 'bar', // Bisa diganti 'pie' atau 'doughnut'
      data: {
        labels: ["Sangat Baik", "Baik", "Cukup", "Kurang"],
        datasets: [{
          label: "Jumlah Pemilih",
          backgroundColor: ["#1cc88a", "#36b9cc", "#f6c23e", "#e74a3b"],
          hoverBackgroundColor: ["#17a673", "#2c9faf", "#dda20a", "#be2617"],
          borderColor: "#4e73df",
          data: [<?= $total_sb ?>, <?= $total_b ?>, <?= $total_c ?>, <?= $total_k ?>],
        }],
      },
      options: {
        maintainAspectRatio: false,
        layout: { padding: { left: 10, right: 25, top: 25, bottom: 0 } },
        scales: {
          xAxes: [{ gridLines: { display: false, drawBorder: false }, maxBarThickness: 25, }],
          yAxes: [{ ticks: { min: 0, padding: 10, }, gridLines: { color: "rgb(234, 236, 244)", zeroLineColor: "rgb(234, 236, 244)", drawBorder: false, borderDash: [2], zeroLineBorderDash: [2] } }],
        },
        legend: { display: false },
        tooltips: {
          titleMarginBottom: 10,
          titleFontColor: '#6e707e',
          titleFontSize: 14,
          backgroundColor: "rgb(255,255,255)",
          bodyFontColor: "#858796",
          borderColor: '#dddfeb',
          borderWidth: 1,
          xPadding: 15,
          yPadding: 15,
          displayColors: false,
          caretPadding: 10,
        },
      }
    });
    </script>
</body>
</html>