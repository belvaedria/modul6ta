<?php
// profil.php
session_start(); // Mulai sesi

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Path diperbaiki
    exit();
}

include 'config/database.php'; // Sertakan file koneksi database utama

// Kelas Profil untuk menangani data pengguna dan keluhan
class Profil {
    private $conn; // Koneksi database
    private $userId; // ID pengguna yang login

    public function __construct($conn, $userId) {
        $this->conn = $conn; // Menyimpan koneksi database
        $this->userId = $userId; // Menyimpan ID pengguna
    }

    // Mengambil data pengguna berdasarkan ID
    public function getUserData() {
        $stmt = $this->conn->prepare("SELECT idpeng, namapeng, email_peng, pekerjaan_peng FROM pengguna WHERE idpeng = ?");
        $stmt->bind_param("s", $this->userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        $stmt->close();

        return [
            'idpeng' => htmlspecialchars($data['idpeng'] ?? 'Tidak ditemukan'),
            'namapeng' => htmlspecialchars($data['namapeng'] ?? 'Tidak ditemukan'),
            'email_peng' => htmlspecialchars($data['email_peng'] ?? 'Tidak ditemukan'),
            'pekerjaan_peng' => htmlspecialchars($data['pekerjaan_peng'] ?? 'Tidak ditemukan')
        ];
    }
}

$pageTitle = "Profil";

// Ambil data dari sesi
$idPengguna = $_SESSION['user_id'];

// Buat instance kelas Profil
$profil = new Profil($conn, $idPengguna);

// Ambil data profil pengguna dari database
$userData = $profil->getUserData();
$namaPengguna = $userData['namapeng'];
$emailPengguna = $userData['email_peng'];
$pekerjaanPengguna = $userData['pekerjaan_peng'];

$conn->close(); // Menutup koneksi database
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* CSS kustom untuk konsistensi kartu */
        .card {
            background-color: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
        }
        .icon-text-row {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        .icon-text-row svg {
            margin-right: 0.5rem;
            color: #6b7280;
        }
        .profile-header {
            background-color: #4C6EF5;
            color: white;
            padding: 2rem 1rem;
            border-radius: 0.75rem;
            text-align: center;
        }
        .profile-header h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        .profile-header p {
            font-size: 1rem;
            font-weight: 500;
        }
        .edit-profile-btn {
            background-color: #dbeafe;
            color: #2563eb;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            transition: background-color 0.2s ease-in-out;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            border: 1px solid #bfdbfe;
        }
        .edit-profile-btn:hover {
            background-color: #bfdbfe;
        }
    </style>
</head>
<body class="bg-gradient-to-r from-blue-100 to-blue-50 min-h-screen font-sans">
    <header class="profile-header text-semi-bold">
        <h1>Profil Pengguna</h1>
        {{-- Menggunakan data dari controller --}}
        <p>Selamat datang, {{ $user->namapeng }}!</p>
    </header>

    <main class="max-w-4xl mx-auto p-4 space-y-6">
        <section class="card flex items-center justify-between p-6">
            <div>
                <h2 class="text-2xl font-semibold text-gray-800">{{ $user->namapeng }}</h2>
                <p class="text-sm text-gray-900">{{ $user->email_peng }}</p>
                <p class="text-xs text-gray-900">{{ $user->pekerjaan_peng }}</p>
            </div>
        </section>

        <section class="flex justify-center space-x-8 mt-8 mb-6">
            <a href="{{ url('/') }}" class="px-8 py-3 bg-blue-600 ...">
                Dashboard
            </a>
            {{-- Form untuk logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a href="{{ route('logout') }}"
                onclick="event.preventDefault(); this.closest('form').submit();"
                class="px-8 py-3 bg-blue-600 ...">
                    Logout
                </a>
            </form>
        </section>
    </main>
</body>
</html>
