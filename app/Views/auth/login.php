<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Analisis Sparepart Apriori</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* [BARU] Menyesuaikan warna default tailwind */
        .focus\:ring-primary:focus {
            --tw-ring-color: #FF7601;
        }
        .focus\:border-primary:focus {
            --tw-border-color: #FF7601;
        }
    </style>
</head>

<body class="bg-[#FCECDD] min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden border border-white/50">
        
        <div class="p-8 lg:p-12 flex flex-col justify-center">
            
            <div class="flex justify-center mb-2">
                <div class="p-3 bg-[#00809D] rounded-full shadow-lg">
                    <svg class="w-20 h-20 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>

            <div class="text-center mb-6">
                <h1 class="text-3xl font-bold text-[#00809D] mb-2">Selamat Datang</h1>
                <p class="text-[#00809D]/70 text-sm">Masuk untuk memulai analisis sparepart.</p>
            </div>

            <form action="<?= base_url('/login') ?>" method="post" class="space-y-5">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                    <input type="text" name="username" required
                           class="w-full px-4 py-3 bg-gray-50 border border-[#F3A26D]/50 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FF7601] focus:border-[#FF7601] transition"
                           placeholder="Masukkan username Anda">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-3 bg-gray-50 border border-[#F3A26D]/50 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FF7601] focus:border-[#FF7601] transition"
                           placeholder="Masukkan password Anda">
                </div>

                <button type="submit"
                        class="w-full bg-[#FF7601] text-white py-3 rounded-lg hover:bg-[#F3A26D] transition-colors duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    Masuk
                </button>

                <div class="text-center pt-3">
                    <p class="text-gray-600 text-sm">
                        Belum punya akun?
                        <a href="<?= site_url('register') ?>" class="text-[#FF7601] hover:text-[#F3A26D] font-medium">
                            Daftar di sini
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>

    <?php
    // --- SCRIPT SWEETALERT (Disesuaikan dengan Warna Baru) ---
    $successMessage = session()->getFlashdata('success');
    if ($successMessage):
    ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?= esc($successMessage, 'js') ?>',
                timer: 2000,
                showConfirmButton: false,
                background: '#fff',    // Latar belakang putih
                color: '#00809D'       // Teks Biru Teal
            });
        </script>
    <?php endif; ?>

    <?php
    $errorMessage = session()->getFlashdata('error');
    if ($errorMessage) :
    ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: '<?= esc($errorMessage, 'js') ?>',
                background: '#fff',    // Latar belakang putih
                color: '#00809D',      // Teks Biru Teal
                confirmButtonColor: '#FF7601' // Tombol Oranye
            });
        </script>
    <?php endif; ?>

</body>
</html>