<!DOCTYPE html>
<html>
<head><title>Data Responden</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"></head>
<body class="p-4">
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>Mahasiswa yang Sudah Mengisi: <?= $info_periode->keterangan ?></h3>
        <a href="<?= base_url('index.php/kaprodi') ?>" class="btn btn-secondary">Kembali</a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr><th>No</th><th>NIM</th><th>Nama Mahasiswa</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($responden as $r): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $r->nim ?></td>
                        <td><?= $r->nama_mahasiswa ?></td>
                        <td>
                            <a href="<?= base_url('index.php/kaprodi/detail_jawaban_mahasiswa/'.$id_periode.'/'.$r->nim) ?>" 
                               class="btn btn-sm btn-primary">Lihat Jawaban</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body></html>