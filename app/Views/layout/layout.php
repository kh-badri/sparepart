<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Analisis Apriori') ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@alpinejs/intersect@3.x.x/dist/cdn.min.js" defer></script>
    <script src="//unpkg.com/alpinejs" defer></script>

    <style>
        #page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #FCECDD; /* Latar belakang Krem Muda */
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: opacity 0.5s, visibility 0.5s;
        }

        #page-loader.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .spinner {
            border: 8px solid #F3A26D; /* Border Oranye Muda */
            border-top: 8px solid #FF7601; /* Spinner Oranye Terang */
            border-radius: 50%;
            width: 80px;
            height: 80px;
            animation: spin 1.5s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        /* Mencegah 'flickering' saat Alpine.js memuat */
        [x-cloak] {
            display: none !important;
        }

        /* Style kursor (opsional) */
        .Typewriter__cursor {
            color: #FF7601;
            font-weight: bold;
            animation: blink 0.7s infinite;
        }

        @keyframes blink {
            0% { opacity: 1; }
            50% { opacity: 0; }
            100% { opacity: 1; }
        }
    </style>
</head>

<body class="bg-[#FCECDD] text-[#00809D] antialiased">

    <div id="page-loader">
        <div class="spinner"></div>
    </div>

    <div class="min-h-screen flex flex-col">

        <nav x-data="{ mobileMenuOpen: false, profileMenuOpen: false }" class="bg-white shadow-md sticky top-0 z-50 border-b-2 border-[#F3A26D]/50">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
<div class="flex items-center">
    <a href="<?= base_url('/') ?>" class="flex-shrink-0 flex items-center gap-3">
        
        <span class="text-3xl leading-none">🛵</span>
        
        <span class="text-[#00809D] text-xl font-bold tracking-wider hidden sm:block">Analisis Sparepart Motor</span>
    </a>
</div>

                    <div class="flex items-center">
                        
                        <div class="hidden md:block">
                            <div class="ml-10 flex items-baseline space-x-4">
                                <a href="<?= base_url('/') ?>" class="transition duration-300 px-3 py-2 rounded-md text-sm font-medium <?= ($active_menu ?? '') === 'home' ? 'bg-[#00809D] text-white' : 'text-gray-700 hover:bg-[#FCECDD] hover:text-[#00809D]' ?>">Home</a>
                                <a href="<?= base_url('/dataset') ?>" class="transition duration-300 px-3 py-2 rounded-md text-sm font-medium <?= ($active_menu ?? '') === 'dataset' ? 'bg-[#00809D] text-white' : 'text-gray-700 hover:bg-[#FCECDD] hover:text-[#00809D]' ?>">Dataset</a>
                                <a href="<?= base_url('/analisis') ?>" class="transition duration-300 px-3 py-2 rounded-md text-sm font-medium <?= ($active_menu ?? '') === 'analisis' ? 'bg-[#00809D] text-white' : 'text-gray-700 hover:bg-[#FCECDD] hover:text-[#00809D]' ?>">Analisis</a>
                                <a href="<?= base_url('/rekomendasi') ?>" class="transition duration-300 px-3 py-2 rounded-md text-sm font-medium <?= ($active_menu ?? '') === 'rekomendasi' ? 'bg-[#00809D] text-white' : 'text-gray-700 hover:bg-[#FCECDD] hover:text-[#00809D]' ?>">Rekomendasi</a>
                                <a href="<?= base_url('/history') ?>" class="transition duration-300 px-3 py-2 rounded-md text-sm font-medium <?= ($active_menu ?? '') === 'history' ? 'bg-[#00809D] text-white' : 'text-gray-700 hover:bg-[#FCECDD] hover:text-[#00809D]' ?>">History</a>
                            </div>
                        </div>

                        <div class="hidden md:block ml-4">
                            <div class="relative">
                                <button @click="profileMenuOpen = !profileMenuOpen" type="button" class="max-w-xs bg-[#FCECDD] rounded-full flex items-center text-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white focus:ring-[#00809D]">
                                    <span class="sr-only">Buka menu pengguna</span>
                                    <img class="h-8 w-8 rounded-full object-cover" 
                                         src="<?= base_url('uploads/foto_profil/' . esc(session()->get('foto'))) ?>" 
                                         alt="Foto Profil"
                                         onerror="this.src='https://placehold.co/32x32/00809D/FCECDD?text=User'; this.onerror=null;">
                                </button>
                                <div x-show="profileMenuOpen" @click.away="profileMenuOpen = false" x-transition class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none" x-cloak>
                                    <div class="px-4 py-2 border-b border-[#F3A26D]/50">
                                        <p class="text-sm font-semibold text-gray-800"><?= esc(session()->get('username')) ?></p>
                                        <p class="text-xs text-gray-500">User</p>
                                    </div>
                                    <a href="<?= base_url('/akun') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Pengaturan Akun</a>
                                    <a href="<?= site_url('logout') ?>" class="block px-4 py-2 text-sm text-[#FF7601] hover:bg-gray-100">Logout</a>
                                </div>
                            </div>
                        </div>

                        <div class="ml-4 -mr-2 flex md:hidden">
                            <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="bg-[#FCECDD] inline-flex items-center justify-center p-2 rounded-md text-[#00809D] hover:text-[#FF7601] hover:bg-[#F3A26D]/50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white focus:ring-[#00809D]">
                                <span class="sr-only">Buka menu utama</span>
                                <svg class="h-6 w-6" :class="{'hidden': mobileMenuOpen, 'block': !mobileMenuOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                                <svg class="h-6 w-6" :class="{'block': mobileMenuOpen, 'hidden': !mobileMenuOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>

                </div>
            </div>

            <div x-show="mobileMenuOpen" class="md:hidden bg-white shadow-lg" x-cloak>
                <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                    <a href="<?= base_url('/') ?>" class="transition duration-300 block px-3 py-2 rounded-md text-base font-medium <?= ($active_menu ?? '') === 'home' ? 'bg-[#00809D] text-white' : 'text-gray-700 hover:bg-[#FCECDD] hover:text-[#00809D]' ?>">Home</a>
                    <a href="<?= base_url('/dataset') ?>" class="transition duration-300 block px-3 py-2 rounded-md text-base font-medium <?= ($active_menu ?? '') === 'dataset' ? 'bg-[#00809D] text-white' : 'text-gray-700 hover:bg-[#FCECDD] hover:text-[#00809D]' ?>">Dataset</a>
                    <a href="<?= base_url('/analisis') ?>" class="transition duration-300 block px-3 py-2 rounded-md text-base font-medium <?= ($active_menu ?? '') === 'analisis' ? 'bg-[#00809D] text-white' : 'text-gray-700 hover:bg-[#FCECDD] hover:text-[#00809D]' ?>">Analisis</a>
                    <a href="<?= base_url('/rekomendasi') ?>" class="transition duration-300 block px-3 py-2 rounded-md text-base font-medium <?= ($active_menu ?? '') === 'rekomendasi' ? 'bg-[#00809D] text-white' : 'text-gray-700 hover:bg-[#FCECDD] hover:text-[#00809D]' ?>">Rekomendasi</a>
                    <a href="<?= base_url('/history') ?>" class="transition duration-300 block px-3 py-2 rounded-md text-base font-medium <?= ($active_menu ?? '') === 'history' ? 'bg-[#00809D] text-white' : 'text-gray-700 hover:bg-[#FCECDD] hover:text-[#00809D]' ?>">History</a>
                </div>
                <div class="pt-4 pb-3 border-t border-[#F3A26D]/50">
                    <div class="flex items-center px-5">
                        <div class="flex-shrink-0">
                            <img class="h-10 w-10 rounded-full object-cover" 
                                 src="<?= base_url('uploads/foto_profil/' . esc(session()->get('foto'))) ?>" 
                                 alt="Foto Profil"
                                 onerror="this.src='https://placehold.co/40x40/00809D/FCECDD?text=User'; this.onerror=null;">
                        </div>
                        <div class="ml-3">
                            <div class="text-base font-medium leading-none text-[#00809D]"><?= esc(session()->get('username')) ?></div>
                            <div class="text-sm font-medium leading-none text-gray-500">User</div>
                        </div>
                    </div>
                    <div class="mt-3 px-2 space-y-1">
                        <a href="<?= base_url('/akun') ?>" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 hover:text-[#00809D] hover:bg-[#FCECDD]">Pengaturan Akun</a>
                        <a href="<?= site_url('logout') ?>" class="block px-3 py-2 rounded-md text-base font-medium text-[#FF7601] hover:text-[#FF7601] hover:bg-[#FCECDD]">Logout</a>
                    </div>
                </div>
            </div>
        </nav>
        <main class="flex-1 w-full">
            <?= $this->renderSection('content') ?>
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.addEventListener('load', function() {
            document.getElementById('page-loader').classList.add('hidden');
        });

        <?php if ($success = session()->getFlashdata('success')) : ?>
            Swal.fire({
                icon: 'success',
                title: 'Sukses!',
                text: '<?= esc($success, 'js') ?>',
                timer: 2500,
                showConfirmButton: false,
                background: '#fff', // Latar belakang putih
                color: '#00809D'    // Teks Teal
            });
        <?php endif; ?>
    </script>

</body>

</html>