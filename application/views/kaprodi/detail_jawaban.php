<!DOCTYPE html>
<html>
<head><title>Detail Jawaban</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"></head>
<body class="p-4">
<div class="container">
    <div class="alert alert-info">
        <h5>Detail Jawaban Mahasiswa</h5>
        <strong>Nama:</strong> <?= $mahasiswa->nama_mahasiswa ?> <br>
        <strong>NIM:</strong> <?= $mahasiswa->nim ?>
    </div>
    <a href="javascript:history.back()" class="btn btn-secondary mb-3">Kembali</a>

    <ul class="list-group">
        <?php foreach($detail as $d): ?>
        <li class="list-group-item">
            <h6 class="mb-1"><?= $d->pertanyaan ?></h6>
            <p class="mb-1 text-success font-weight-bold">Jawaban: <?= $d->deskripsi_pilihan ?></p>
        </li>
        <?php endforeach; ?>
    </ul>
</div>
</body></html>