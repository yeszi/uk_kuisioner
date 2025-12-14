<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Jawaban Saya</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #f8f9fc; font-family: sans-serif; }
        .card { border: none; border-radius: 1rem; box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1); }
    </style>
</head>
<body class="p-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="font-weight-bold text-dark">Riwayat Jawaban: <?= $periode->keterangan ?></h4>
            <a href="<?= base_url('mahasiswa') ?>" class="btn btn-secondary rounded-pill px-4">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="65%">Pertanyaan</th>
                            <th width="30%">Jawaban Anda</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($list_pertanyaan)): ?>
                            <tr><td colspan="3" class="text-center py-4">Belum ada data.</td></tr>
                        <?php else: ?>
                            <?php $no = 1; foreach($list_pertanyaan as $item): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= $item['teks'] ?></td>
                                <td class="font-weight-bold text-primary">
                                    <?= $item['jawaban_mhs'] ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="mt-4 text-center">
            <a href="<?= base_url('mahasiswa/isi_kuesioner/'.$periode->id_periode) ?>" class="btn btn-warning text-white rounded-pill px-4 shadow">
                <i class="fas fa-edit mr-2"></i> Ubah Jawaban
            </a>
        </div>
    </div>
</body>
</html>