<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Analisis Sparepart Apriori</title>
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
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.5 21c-2.305 0-4.408-.867-6-2.295z" />
                    </svg>
                </div>
            </div>

            <div class="text-center mb-6">
                <h1 class="text-3xl font-bold text-[#00809D] mb-2">Buat Akun Baru</h1>
                <p class="text-[#00809D]/70 text-sm">Isi data di bawah untuk mendaftar.</p>
            </div>

            <?php $validation = \Config\Services::validation(); ?>
            <?php if (session()->getFlashdata('error') || $validation->getErrors()) : ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-lg relative mb-4 text-sm" role="alert">
                    <strong class="font-bold">Terjadi Kesalahan:</strong>
                    <ul class="list-disc list-inside mt-1">
                        <?php if (session()->getFlashdata('error')) : ?>
                            <li><?= session()->getFlashdata('error') ?></li>
                        <?php else : ?>
                            <?php foreach ($validation->getErrors() as $error) : ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach ?>
                        <?php endif; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('register') ?>" method="post" class="space-y-4">
                <?= csrf_field() ?>
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                    <input type="text" name="username" id="username" required value="<?= old('username') ?>" 
                           class="w-full px-4 py-3 bg-gray-50 border border-[#F3A26D]/50 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FF7601] focus:border-[#FF7601] transition">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" id="password" required 
                           class="w-full px-4 py-3 bg-gray-50 border border-[#F3A26D]/50 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FF7601] focus:border-[#FF7601] transition">
                </div>

                <div>
                    <label for="password_confirm" class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password</label>
                    <input type="password" name="password_confirm" id="password_confirm" required 
                           class="w-full px-4 py-3 bg-gray-50 border border-[#F3A26D]/50 text-gray-900 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FF7601] focus:border-[#FF7601] transition">
                </div>

                <button type="submit" 
                        class="w-full bg-[#FF7601] text-white py-3 mt-2 rounded-lg hover:bg-[#F3A26D] transition-colors duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    Daftar
                </button>

                <div class="text-center pt-3">
                    <p class="text-gray-600 text-sm">
                        Sudah punya akun?
                        <a href="<?= site_url('login') ?>" class="text-[#FF7601] hover:text-[#F3A26D] font-medium">
                            Login di sini
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
