<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Isi Kuesioner</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body class="bg-light p-4">

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Form Kuesioner: <?= $periode->keterangan ?></h4>
            <a href="<?= base_url('mahasiswa') ?>" class="btn btn-secondary">Kembali</a>
        </div>

        <form action="<?= base_url('mahasiswa/simpan_kuesioner') ?>" method="post">
            <input type="hidden" name="id_periode" value="<?= $periode->id_periode ?>">

            <?php $no = 1; foreach($list_pertanyaan as $item): ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-dark">
                        <span class="badge badge-primary mr-2"><?= $no++ ?></span> 
                        <?= $item['teks'] ?>
                    </h5>
                    
                    <div class="mt-3 ml-4">
                        <?php foreach($item['opsi'] as $opsi): ?>
                            
                            <?php 
                                // --- LOGIC KUNCI: MENAMPILKAN JAWABAN LAMA ---
                                // Kita cek: Apakah pertanyaan ini (item[id]) ada di daftar jawaban lama?
                                // DAN Apakah opsi ini sama dengan yang dulu dipilih?
                                $cek = '';
                                if(isset($existing_answers[$item['id']]) && 
                                   $existing_answers[$item['id']] == $opsi->id_pilihan_jawaban){
                                    $cek = 'checked'; // Tambahkan atribut checked
                                }
                            ?>

                            <div class="custom-control custom-radio mb-2">
                                <input type="radio" 
                                       id="opt_<?= $item['id'] ?>_<?= $opsi->id_pilihan_jawaban ?>" 
                                       name="jawaban[<?= $item['id'] ?>]" 
                                       value="<?= $opsi->id_pilihan_jawaban ?>" 
                                       class="custom-control-input"
                                       <?= $cek ?> required> <label class="custom-control-label" for="opt_<?= $item['id'] ?>_<?= $opsi->id_pilihan_jawaban ?>">
                                    <?= $opsi->deskripsi_pilihan ?>
                                </label>
                            </div>

                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

            <button type="submit" class="btn btn-success btn-lg btn-block shadow mt-4 mb-5">
                <i class="fas fa-save mr-2"></i> Simpan Jawaban
            </button>
        </form>
    </div>

</body>
</html>