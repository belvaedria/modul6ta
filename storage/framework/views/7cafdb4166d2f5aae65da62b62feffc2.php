<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Ngangkot'); ?></title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- GANTI baris link CSS Anda dengan ini -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/style_dashboard_ngangkot.css')); ?>">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-gradient-to-r from-blue-100 to-blue-50 min-h-screen font-sans">
    <div class="app-layout">
        <header class="app-header">
            <div class="header-brand">
                <i class="fas fa-bus-alt logo-icon"></i>
                <h1 class="app-name">Ngangkot</h1>
            </div>
        
            <!-- Bagian ini yang diubah -->
            <div class="header-user-menu">
                <?php if(auth()->guard()->check()): ?>
                    
                    <button class="notification-icon"><i class="fas fa-bell"></i><span class="badge">2</span></button>
                    <div class="user-avatar-container">
                        <img src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBxIHBhIQEBMTEhMVFQ8VEBYQDw8QEBUVFRIWFhgWFhUYHSggGBolGxYXITEiJSkrLy4uFyAzODMsNygtLisBCgoKDQ0NDg0NDysZFRkrLS0rKys3LS03LSs3KysrKy0tLSsrKysrKysrKysrKzcrKysrKysrKysrKysrKysrK//AABEIANgA6QMBIgACEQEDEQH/xAAbAAEAAgMBAQAAAAAAAAAAAAAABQYBAwQCB//EADUQAQABAwEFBQcDAwUAAAAAAAABAgMEMQUREiFRE0FhcZEiMoGhscHRQnLhFILwIzM0YqL/xAAVAQEBAAAAAAAAAAAAAAAAAAAAAf/EABYRAQEBAAAAAAAAAAAAAAAAAAABEf/aAAwDAQACEQMRAD8A+tgKgAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAMcUdWQAAAAAAAAAAAAAAAAAAAAAAAAGrIyKcejfVO7p1nyhpz82MSjrVOkfefBX712q9c4qp3yCQyNsVVTuojhjrPOfxDhuZFd2faqqn4zu9GoVB7ouVUaTMeUzDwA7rG1blvX2o8dfWEtiZ9GVyjlV0nX4dVbZid0gtoitm7R7SYor1/TPXwnxSqKAAAAAAAAAAAAAAAAAANWTfjHszVPdp4z0bUHtrI47/BGlOvnP8A4L12b1yaqtZeAVAAAAAABP7KzP6i1w1e9T846oBuxL/wDT5EVdNfLvBaBiJ3xvZRQAAAAAAAAAAAAAAAGKp4aZme7n6Kpcr7Suap1mZn1WTaFXDhV/tn58lZWJQAAAAAAAAAFi2Vc7TCp8N8emny3OxFbBq/0q48Yn1j+EqigAAAAAAAAAAAAAAAOXaX/Ar8vvCtrTlUdpjVU9aZ+irLEoAAAAAAAAACY2DpX/AG/dLI3YdHDizPWr6QkkUAAAAAAAAAAAAAAAAVjOs9hlVU92/fHlOizo3bWN2lrjjWnXy/gEGAqAAAAAADOrDv2RjdtkcU6U8/Oe78gmcS12GNTT0jn56z824EUAAAAAAAAAAAAAAAANQBX9pYX9Nc4qfcnTw8HCtlVMV07pjfE670Nm7Km3PFb9qOn6o/KpiMGZ5SwAAADrw8CvKnfpT1n7dQacbHnJu8NPxnuiOsrJj2Yx7UU06R8/FjGxqca3up+M98+bcigAAAAAAAAAAAAAAAAAAOS/tG3Z7989Kef8A6xDXdszPuUxHjVO/wCUOW5tG7X+rd+3dBgnL+HRke9Tz6xyn1R93ZFMTyr3fu3T+EXXdqr1qmfOZl4VEhOy+f8AuUerbb2RE63I/tiPyigFisbNt2ee7inrVz+WjsVOmuadJmPKZhvt59yjSufjz+phqyiEtbZqp96mKvL2Zdtnalu7rM0z/wBtPVFdwxTMVRvjnHhzhkAAAAAAAAAAAAAGu/fpx7fFVO6PnPkDYj8vatNnlT7U/wDmPj3o3N2hVkzuj2aekd/m41xNdGRmV5E+1PLpHKn0c4AAAAAAAAAAA22b9VirfTMx9PRKYu14q5XI3eMafGO5DALbTVFdO+J3x3THOGVZxcurFq9meXfE6SnsPLpy6OXKe+J1j+EV0AAAAAAAAA81VRRTMzyiOcg15ORGNa4qvhHfM9FdysmrJu8VXwjuh7zsqcq9v7o5Ux4flzKgAAAAAAAAAAAAAAAA927k2q4qpndMaPACx4GZGXb6VR70fePB1qrZuzYuxVTrH+bllxr8ZFmKo79fCeiK2gAAAAAIrbeTw0xbjv51eXdH+dEqq+Xd7fJqq6zy8o5QFaQFQAAAAAAAAAAAAAAAAAASGxsjssjgnSr69349EezE8M741jQFtGuxc7WzTV1iJbEUAAABqyq+DGrnpTV9FWBYlAAAAAAAAAAAAAAAAAAAAAAWDY9XFgx4TVHz3/d3AigAP//Z" alt="User Avatar" class="user-avatar">
                        <span class="user-name"><?php echo e(Auth::user()->namapeng); ?></span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                        <div class="dropdown-menu">
                            <a href="<?php echo e(route('profil')); ?>">Profil Saya</a>
                            <a href="#">Riwayat Perjalanan</a>
                            <a href="#">Pengaturan</a>
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <a href="<?php echo e(route('logout')); ?>" onclick="event.preventDefault(); this.closest('form').submit();">
                                    Logout
                                </a>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    
                    <div class="guest-menu">
                        <a href="<?php echo e(route('login')); ?>" class="guest-link login-btn">Login</a>
                        <a href="<?php echo e(route('register')); ?>" class="guest-link register-btn">Daftar</a>
                    </div>
                <?php endif; ?>
            </div>
        </header>

        <main class="main-content">
            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <footer class="app-footer">
            <p>&copy; <?php echo e(date('Y')); ?> Ngangkot - Solusi Transportasi Anda. Hak Cipta Dilindungi.</p>
            <div class="footer-links">
                <a href="#">Tentang Kami</a> |
                <a href="#">Kebijakan Privasi</a> |
                <a href="#">Kontak</a>
            </div>
        </footer>
    </div>

<script>
    const userAvatarContainer = document.querySelector('.user-avatar-container');
    if (userAvatarContainer) {
        userAvatarContainer.addEventListener('click', function(e) {
            e.stopPropagation(); // Mencegah event sampai ke document
            this.classList.toggle('active');
        });
        document.addEventListener('click', function(event) {
            if (userAvatarContainer.classList.contains('active')) {
                userAvatarContainer.classList.remove('active');
            }
        });
    }
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\Laravel\ngangkot\resources\views/layouts/app.blade.php ENDPATH**/ ?>