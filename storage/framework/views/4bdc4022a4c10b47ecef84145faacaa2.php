<?php
// BAGIAN 1: KODE PHP UNTUK PROSES FORM DAN DATABASE


// Inisialisasi variabel pesan
$message = '';
$message_type = ''; // 'success' atau 'error'

// Konfigurasi Database
$db_host = "127.0.0.1"; 
$db_user = "root";     
$db_pass = "";         
$db_name = "app_ngangkot";

// Membuat koneksi ke database
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Cek koneksi
if ($conn->connect_error) {
    // Untuk produksi, catat error ini ke log server, jangan tampilkan detail ke pengguna.
    // error_log("Koneksi database gagal: " . $conn->connect_error);
    $message = "Terjadi masalah dengan koneksi ke sistem kami. Silakan coba lagi nanti.";
    $message_type = "error";
    // Pada kasus ini, kita tetap akan menampilkan HTML di bawah agar pengguna tahu ada masalah.
    // Jika ini adalah API atau proses backend murni, Anda bisa menggunakan die() atau exit().
}

// Fungsi untuk menghasilkan ID Pengguna unik
function generateUniquePenggunaID($connection) {
    $prefix = "PG";
    if (!$connection || $connection->connect_error) {
        // Fallback jika koneksi bermasalah saat fungsi dipanggil (meskipun sudah dicek sebelumnya)
        return $prefix . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT); // ID acak sebagai fallback ekstrem
    }
    
    $query = "SELECT idpeng FROM pengguna WHERE idpeng LIKE ? ORDER BY idpeng DESC LIMIT 1";
    $stmt_gen_id = $connection->prepare($query);
    if (!$stmt_gen_id) { // Periksa apakah prepare statement berhasil
        // error_log("Prepare statement gagal di generateUniquePenggunaID: " . $connection->error);
        return $prefix . "ERR"; // Indikasi error
    }

    $like_pattern = $prefix . '%';
    $stmt_gen_id->bind_param("s", $like_pattern);
    
    if (!$stmt_gen_id->execute()) { // Periksa apakah execute berhasil
        // error_log("Execute statement gagal di generateUniquePenggunaID: " . $stmt_gen_id->error);
        $stmt_gen_id->close();
        return $prefix . "EXE"; // Indikasi error eksekusi
    }
    
    $result = $stmt_gen_id->get_result();

    $newID = $prefix . "001"; // Default jika tidak ada data atau query gagal
    if ($result && $result->num_rows > 0) {
        $lastID_row = $result->fetch_assoc();
        if ($lastID_row && isset($lastID_row['idpeng'])) {
            $lastID = $lastID_row['idpeng'];
            $number_part = substr($lastID, strlen($prefix));
            if (is_numeric($number_part)) {
                $number = (int)$number_part;
                $newNumber = $number + 1;
                $newID = $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
            }
        }
    }
    $stmt_gen_id->close();
    return $newID;
}


// Hanya proses form jika koneksi DB berhasil DAN form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    if ($conn && !$conn->connect_error) {
        $namapeng = trim($_POST['namapeng']);
        $email_peng = trim($_POST['email']);
        $password_peng_plain = trim($_POST['password']); // passwoard belum di ubah 
        $pekerjaan_peng = trim($_POST['pekerjaan']);

        // Validasi sisi server (penting meskipun ada validasi sisi klien)
        if (empty($namapeng) || empty($email_peng) || empty($password_peng_plain) || empty($pekerjaan_peng)) {
            $message = "Semua field yang bertanda (*) wajib diisi.";
            $message_type = "error";
        } elseif (strlen($password_peng_plain) < 6) {
            $message = "Password minimal harus 6 karakter.";
            $message_type = "error";
        } elseif (!filter_var($email_peng, FILTER_VALIDATE_EMAIL)) {
            $message = "Format email tidak valid.";
            $message_type = "error";
        } elseif (!isset($_POST['agree'])) {
            $message = "Anda harus menyetujui Syarat dan Ketentuan serta Kebijakan Privasi.";
            $message_type = "error";
        } else {
            // Membersihkan input untuk keamanan sebelum query
            // Meskipun menggunakan prepared statements, real_escape_string baik untuk data yang akan ditampilkan kembali atau digunakan di konteks lain
            $namapeng_safe = $conn->real_escape_string($namapeng);
            $email_peng_safe = $conn->real_escape_string($email_peng);
            $pekerjaan_peng_safe = $conn->real_escape_string($pekerjaan_peng);

            // Cek apakah email sudah terdaftar
            $check_email_query = "SELECT email_peng FROM pengguna WHERE email_peng = ?";
            $stmt_check = $conn->prepare($check_email_query);
            if ($stmt_check) { // Pastikan prepare berhasil
                $stmt_check->bind_param("s", $email_peng_safe);
                $stmt_check->execute();
                $stmt_check->store_result();

                if ($stmt_check->num_rows > 0) {
                    $message = "Email sudah terdaftar. Silakan gunakan email lain atau login.";
                    $message_type = "error";
                } else {
                    // Email belum terdaftar, lanjutkan proses pendaftaran
                    $idpeng = generateUniquePenggunaID($conn);

                    $password_to_save = password_hash($password_peng_plain, PASSWORD_DEFAULT);

                    // OPSI 2 (Sementara, SESUAI STRUKTUR SAAT INI - TIDAK AMAN!):
                    if (strlen($password_peng_plain) > 15) {
                         $message = "Password terlalu panjang (maksimal 15 karakter). Harap perpendek.";
                         $message_type = "error";
                    } else {
                        $password_to_save = $password_peng_plain; // Menyimpan plain text.

                        // Siapkan query SQL untuk insert data
                        $sql_insert = "INSERT INTO pengguna (idpeng, namapeng, email_peng, password_peng, pekerjaan_peng) VALUES (?, ?, ?, ?, ?)";
                        $stmt_insert = $conn->prepare($sql_insert);
                        if ($stmt_insert) { // Pastikan prepare berhasil
                            $stmt_insert->bind_param("sssss", $idpeng, $namapeng_safe, $email_peng_safe, $password_to_save, $pekerjaan_peng_safe);

                            if ($stmt_insert->execute()) {
                                $message = "Pendaftaran berhasil! ID Pengguna Anda: " . htmlspecialchars($idpeng) . ". Anda akan diarahkan ke halaman login dalam 3 detik. <a href='login.php'>Login Sekarang</a>";
                                $message_type = "success";
                                echo '<script type="text/javascript">
                                        setTimeout(function () {
                                            window.location.href = "login.php";
                                        }, 3000);
                                      </script>';
                                $_POST = array(); // Kosongkan POST agar form tidak terisi lagi setelah sukses
                            } else {
                                // error_log("Insert gagal: " . $stmt_insert->error);
                                $message = "Pendaftaran gagal. Terjadi kesalahan internal. Silakan coba lagi.";
                                $message_type = "error";
                            }
                            $stmt_insert->close();
                        } else {
                            // error_log("Prepare statement insert gagal: " . $conn->error);
                            $message = "Terjadi kesalahan saat menyiapkan pendaftaran. Silakan coba lagi.";
                            $message_type = "error";
                        }
                    }
                }
                $stmt_check->close();
            } else {
                 // error_log("Prepare statement check email gagal: " . $conn->error);
                 $message = "Terjadi kesalahan saat memeriksa data. Silakan coba lagi.";
                 $message_type = "error";
            }
        }
    } else if ($conn && $conn->connect_error) { // Jika koneksi error saat form disubmit
        // Pesan sudah di-set di awal saat cek koneksi
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Daftar - Ngangkot</title>
  <style>
    /* BAGIAN 2: KODE CSS (Tidak ada perubahan signifikan, asumsikan sudah baik) */
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
    }

    body, html {
      min-height: 100%; 
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
      display: flex; 
      align-items: center; 
      justify-content: center; 
      padding: 20px 0; 
    }

    .container {
      display: flex;
      max-width: 900px;
      width: 90%; 
      background-color: white;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.15);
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
      max-width: 280px;
      line-height: 1.6;
    }

    .right {
      flex: 1;
      padding: 40px;
      overflow-y: auto; 
      max-height: calc(100vh - 40px); /* Batasi tinggi .right agar container tidak terlalu panjang jika viewport pendek */
    }

    .right h2 {
      font-size: 24px;
      margin-bottom: 10px;
      color: #333;
    }

    .right p.subtitle-form {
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
      font-weight: 500;
      color: #444;
    }

    .form-group input,
    .form-group select {
      width: 100%;
      padding: 10px 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 14px;
      transition: border-color 0.3s ease;
    }
    .form-group input:focus,
    .form-group select:focus {
        border-color: #2575fc;
        outline: none;
        box-shadow: 0 0 0 2px rgba(37, 117, 252, 0.2);
    }

    .form-group small {
      color: #777;
      font-size: 12px;
      display: block;
      margin-top: 4px;
    }

    .checkbox-group {
      display: flex;
      align-items: flex-start; 
      gap: 10px;
      margin-top: 12px; 
      margin-bottom: 20px; 
      font-size: 14px;
    }

    .checkbox-group input[type="checkbox"] {
      margin-top: 3px; 
      flex-shrink: 0; 
    }
    .checkbox-group label {
        font-weight: normal; 
        color: #555;
        line-height: 1.5;
    }

    .checkbox-group a {
      color: #2a5298;
      text-decoration: none;
      font-weight: 500;
    }

    .checkbox-group a:hover {
      text-decoration: underline;
    }

    .submit-btn {
      background-color: #2a5298;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      font-size: 16px;
      cursor: pointer;
      width: 100%;
      margin-top: 20px;
      transition: background-color 0.3s ease;
    }

    .submit-btn:hover {
      background-color: #1e3c72;
    }

    .message {
        padding: 12px 15px;
        margin-bottom: 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        text-align: center;
    }
    .success {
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
          /* padding-top: 20px; -> sudah diatur global */
      }
      .container {
        flex-direction: column;
        width: 95%; 
        margin-top: 0; 
        max-height: none; /* Hapus max-height untuk container di mobile */
      }

      .left, .right {
        flex: none;
        width: 100%;
        padding: 30px 25px; 
        max-height: none; /* Hapus max-height untuk .right di mobile */
      }
      .left h1 {
          font-size: 30px;
      }
      .left p {
          font-size: 15px;
      }
      .right h2 {
          font-size: 20px;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="left">
      <h1>NGANGKOT</h1>
      <p>Sistem Informasi Angkutan Kota<br/>Bergabunglah dengan layanan transportasi modern untuk kota Anda</p>
    </div>
    
    <div class="right">
    <h2>Lengkapi data diri anda</h2>
    <p class="subtitle-form">untuk mendaftar akun Ngangkot</p>

    <?php if($errors->any()): ?>
        <div class="message error">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p><?php echo e($error); ?></p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('register.submit')); ?>">
        <?php echo csrf_field(); ?> <div class="form-group">
        <label for="namapeng">Nama Lengkap *</label>
        <input type="text" id="namapeng" name="namapeng" value="<?php echo e(old('namapeng')); ?>" required>
        </div>

        <div class="form-group">
        <label for="email">Email *</label>
        <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" required>
        </div>

        <div class="form-group">
        <label for="password">Password *</label>
        <input type="password" id="password" name="password" required>
        </div>

        <div class="form-group">
        <label for="pekerjaan">Pekerjaan *</label>
        <select id="pekerjaan" name="pekerjaan" required>
            <option value="">Pilih Pekerjaan Anda</option>
            <?php $pekerjaan_options = ["Pelajar", "Mahasiswa", "Pegawai", "Wirausaha", "Lainnya"]; ?>
            <?php $__currentLoopData = $pekerjaan_options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($option); ?>" <?php echo e(old('pekerjaan') == $option ? 'selected' : ''); ?>><?php echo e($option); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        </div>

        <div class="checkbox-group">
        <input type="checkbox" id="agree" name="agree" required>
        <label for="agree">
            Saya setuju dengan <a href="#">Syarat dan Ketentuan</a> serta <a href="#">Kebijakan Privasi</a> NGANGKOT
        </label>
        </div>

        <button type="submit" name="submit" class="submit-btn">Daftar Sekarang</button>
    </form>
    </div>
  </div>

<?php
// BAGIAN 5: TUTUP KONEKSI DATABASE
if ($conn && property_exists($conn, 'connect_error') && !$conn->connect_error) { 
    $conn->close();
}
?>
</body>
</html><?php /**PATH C:\xampp\htdocs\Laravel\ngangkot\resources\views/auth/register.blade.php ENDPATH**/ ?>