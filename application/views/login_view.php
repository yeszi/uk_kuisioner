<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Ujian Kompetensi</title>
    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); /* Gradient Ungu-Biru */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-login {
            width: 100%;
            max-width: 400px;
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        .card-header {
            background-color: #fff;
            border-bottom: none;
            padding-top: 30px;
            padding-bottom: 0;
        }

        .card-header h4 {
            color: #4a4a4a;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .sub-text {
            color: #888;
            font-size: 14px;
        }

        .card-body {
            padding: 30px;
        }

        .input-group-text {
            background: #f1f3f5;
            border: none;
            border-radius: 30px 0 0 30px;
            padding-left: 20px;
            color: #667eea;
        }

        .form-control {
            background: #f1f3f5;
            border: none;
            border-radius: 0 30px 30px 0;
            height: 50px;
            box-shadow: none !important; /* Hilangkan highlight biru default */
        }

        .btn-login {
            background: linear-gradient(to right, #667eea, #764ba2);
            border: none;
            border-radius: 30px;
            height: 50px;
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }

        .card-footer {
            background-color: #fff;
            border: none;
            padding-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="card card-login">
        <div class="card-header text-center">
            <i class="fas fa-graduation-cap fa-3x" style="color: #667eea;"></i>
            <h4 class="mt-3">UK KUISIONER</h4>
            <p class="sub-text">Silakan login untuk megisi kuisioner</p>
        </div>
        
        <div class="card-body">
            
            <?php if($this->input->get('pesan') == 'gagal'): ?>
                <div class="alert alert-danger text-center shadow-sm" style="border-radius: 10px; font-size: 14px;">
                    <i class="fas fa-exclamation-circle mr-1"></i> Username atau Password Salah!
                </div>
            <?php endif; ?>

            <form action="<?= base_url('index.php/auth/login_process') ?>" method="post">
                
                <div class="form-group mb-4">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                        </div>
                        <input type="text" name="username" class="form-control" placeholder="Username" required autofocus>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        </div>
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-login text-white mt-4">
                    MASUK SEKARANG
                </button>
            </form>
        </div>
        
        <div class="card-footer text-center">
            <small class="text-muted">
                &copy; 2025 Ujian Kompetensi Semester Ganjil<br>
                Fakultas Teknik & Teknologi Kemaritiman
            </small>
        </div>
    </div>

</body>
</html>