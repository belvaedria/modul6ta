<?php
// Mulai session PHP untuk menyimpan status login
session_start();

// Jika pengguna sudah login, arahkan ke dashboard atau halaman utama


// Inisialisasi variabel pesan error
$login_error_message = '';

// Konfigurasi Database (sama seperti di register.php)
$db_host = "127.0.0.1";
$db_user = "root";
$db_pass = "";
$db_name = "app_ngangkot";

// Membuat koneksi (hanya jika form disubmit, untuk efisiensi)
$conn = null;

if (isset($_POST['login_submit'])) {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

    // Cek koneksi
    if ($conn->connect_error) {
        $login_error_message = "Koneksi database gagal. Silakan coba lagi nanti.";
    } else {
        // Ambil data dari form
        $email = trim($_POST['email']);
        $password_plain = trim($_POST['password']);

        // Validasi dasar
        if (empty($email) || empty($password_plain)) {
            $login_error_message = "Email dan Password wajib diisi.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $login_error_message = "Format email tidak valid.";
        } else {
            // Membersihkan input
            $email_safe = $conn->real_escape_string($email);

            // Cari pengguna berdasarkan email
            $sql = "SELECT idpeng, namapeng, email_peng, password_peng, pekerjaan_peng FROM pengguna WHERE email_peng = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $email_safe);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();

                // Verifikasi password
                // PENTING: Jika Anda menyimpan password yang di-hash di register.php,
                // gunakan password_verify() di sini.
                // if (password_verify($password_plain, $user['password_peng'])) {

                // Sesuai struktur DB saat ini VARCHAR(15) (Membandingkan plain text - TIDAK AMAN)
                if ($password_plain === $user['password_peng']) {
                    // Password cocok, login berhasil

                    // Simpan informasi pengguna ke session
                    $_SESSION['user_id'] = $user['idpeng'];
                    $_SESSION['user_name'] = $user['namapeng'];
                    $_SESSION['user_email'] = $user['email_peng'];
                    $_SESSION['user_job'] = $user['pekerjaan_peng'];
                    $_SESSION['loggedin_time'] = time();


                    // Arahkan ke halaman dashboard atau halaman utama setelah login
                    header("Location: index.php"); // Ganti dengan halaman tujuan Anda
                    exit();
                } else {
                    // Password tidak cocok
                    $login_error_message = "Email atau Password salah.";
                }
            } else {
                // Pengguna tidak ditemukan
                $login_error_message = "Email atau Password salah.";
            }
            $stmt->close();
        }
    }
    if ($conn && !$conn->connect_error) {
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - Ngangkot</title>
  <style>
    /* CSS Anda tetap di sini, tidak saya ulangi untuk keringkasan */
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
    }

    body, html {
      height: 100%;
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
      display: flex; /* Untuk menengahkan container */
      align-items: center; /* Vertikal tengah */
      justify-content: center; /* Horizontal tengah */
    }

    .container {
      display: flex;
      /* height: 100vh; Dihapus agar bisa menyesuaikan konten jika lebih pendek */
      max-height: 90vh; /* Batasi tinggi agar tidak terlalu besar di layar besar */
      background-color: white;
      max-width: 900px;
      width: 90%; /* Agar responsif di layar kecil */
      /* margin: auto; Dihapus karena body sudah menengahkan */
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .left {
      background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
      color: white;
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 40px;
      text-align: center;
    }

    .left h1 {
      font-size: 36px;
      font-weight: bold;
      margin-bottom: 20px;
    }

    .left p {
      font-size: 16px;
      max-width: 300px;
      line-height: 1.6;
    }

    .right {
      flex: 1;
      padding: 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .right h2 {
      font-size: 28px;
      margin-bottom: 10px;
      font-weight: 600;
      color: #333;
    }

    .right p.subtitle-form { /* Tambahkan kelas untuk subjudul form */
      font-size: 14px;
      color: #666;
      margin-bottom: 20px;
    }

    .form-group {
      margin-bottom: 16px;
    }

    .form-group label {
      display: block;
      margin-bottom: 6px;
      font-size: 14px;
      color: #444;
    }

    .form-group input {
      width: 100%;
      padding: 10px 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 14px;
      transition: border-color 0.3s ease;
    }
    .form-group input:focus {
        border-color: #2575fc;
        outline: none;
        box-shadow: 0 0 0 2px rgba(37, 117, 252, 0.2);
    }

    .login-btn {
      background-color: #2a5298;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      font-size: 16px;
      cursor: pointer;
      width: 100%;
      margin-top: 10px;
      transition: background-color 0.3s ease;
    }

    .login-btn:hover {
      background-color: #1e3c72;
    }

    .signup-link {
      text-align: center;
      margin-top: 20px;
      font-size: 14px;
      color: #555;
    }

    .signup-link a {
      color: #2a5298;
      text-decoration: none;
      font-weight: bold;
    }

    .signup-link a:hover {
      text-decoration: underline;
    }
    
    /* CSS untuk Pesan Error/Sukses (Sama seperti di register) */
    .message {
        padding: 12px 15px;
        margin-bottom: 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        text-align: center;
    }
    .success { /* Mungkin tidak dipakai di login, tapi jaga-jaga */
        background-color: #d1e7dd;
        color: #0f5132;
        border: 1px solid #badbcc;
    }
    .error {
        background-color: #f8d7da;
        color: #842029;
        border: 1px solid #f5c2c7;
    }


    @media (max-width: 768px) {
      body, html {
          align-items: flex-start;
          padding-top: 20px;
      }
      .container {
        flex-direction: column;
        height: auto;
        border-radius: 0; /* Atau biarkan rounded jika preferensi */
        max-height: none;
        width: 100%; /* Full width di mobile */
        margin-top: 0;
      }

      .left, .right {
        flex: none;
        width: 100%;
        padding: 32px 25px;
        text-align: center; /* Untuk .left */
      }
      .right {
          text-align: left; /* Form tetap rata kiri */
      }

      .left h1 {
        font-size: 30px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="left">
      <h1>NGANGKOT</h1>
      <p>Sistem Informasi Angkutan Kota<br/>Solusi transportasi modern untuk kota Anda</p>
    </div>
    
    <div class="right">
        <h2>Login</h2>
        <p class="subtitle-form">Selamat datang kembali! Silakan masuk ke akun Anda.</p>

        <?php if(session('success')): ?>
            <div class="message success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="message error">
                <?php echo e($message); ?>

            </div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <form method="POST" action="<?php echo e(route('login.submit')); ?>">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button class="login-btn" type="submit" name="login_submit">Masuk</button>
        </form>
        <div class="signup-link">
            Belum punya akun? <a href="<?php echo e(route('register')); ?>">Daftar Sekarang</a>
        </div>
    </div>
  </div>
</body>
</html><?php /**PATH C:\xampp\htdocs\Laravel\ngangkot\resources\views/auth/login.blade.php ENDPATH**/ ?>