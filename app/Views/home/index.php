<?= $this->extend('layout/layout'); // Asumsi layout/template.php Anda sudah memuat Tailwind CSS ?>
<?= $this->section('content'); ?>

<style>
    /* Animasi gambar naik-turun */
    @keyframes float {
        0% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-15px);
        }
        100% {
            transform: translateY(0px);
        }
    }
    .animate-float {
        animation: float 6s ease-in-out infinite;
    }

    /* [BARU] Style untuk kursor TypewriterJS */
    .Typewriter__cursor {
        color: #FF7601; /* Disesuaikan dengan palet warna Anda */
        font-weight: bold;
        animation: blink 0.7s infinite;
    }

    @keyframes blink {
        0% { opacity: 1; }
        50% { opacity: 0; }
        100% { opacity: 1; }
    }
</style>

<div class="min-h-screen bg-[#FCECDD] py-8 px-4 overflow-x-hidden">
    <div class="container mx-auto max-w-7xl relative z-10">

        <section class="py-16 md:py-20">
            <div class="grid lg:grid-cols-2 gap-12 items-center">

                <div>
                    <div>
                        <h1 id="typewriter-h1" class="text-4xl md:text-5xl font-extrabold text-[#00809D] leading-tight min-h-[140px] md:min-h-[160px]">
                            </h1>
                        <p class="mt-4 text-lg md:text-xl text-[#00809D]/70 max-w-2xl">
                            Sebuah alat bantu berbasis <span class="font-bold">Algoritma Apriori</span> untuk mempermudah Admin Bengkel menganalisis kebutuhan servis.
                        </p>
                        <a href="<?= base_url('/rekomendasi') ?>" 
                           class="mt-8 inline-block bg-[#FF7601] hover:bg-[#F3A26D] text-white font-bold py-3 px-8 rounded-full transition duration-300 shadow-lg text-lg transform hover:scale-105">
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                                Mulai Rekomendasi
                            </span>
                        </a>
                    </div>
                </div>

                <div>
                    <div class="flex justify-center items-center">
                         <img src="<?= base_url('public/sparepart.png') ?>" 
                             alt="Ilustrasi Sparepart" 
                             class="w-full max-w-sm md:max-w-md animate-float"
                             onerror="this.src='https://placehold.co/400x400/FCECDD/00809D?text=Gambar+Hero'; this.onerror=null;">
                    </div>
                </div>
            </div>
        </section>

        <section class="pb-16">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-lg flex items-center gap-5">
                    <div class="flex-shrink-0 p-3 bg-[#00809D] rounded-lg shadow-md">
                        <svg class="w-8 h-8 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125v-12.75c0-.621.504-1.125 1.125-1.125h17.25c.621 0 1.125.504 1.125 1.125v12.75c0 .621-.504 1.125-1.125 1.125m-17.25 0h17.25" /></svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Data Transaksi</p>
                        <p class="text-3xl font-bold text-[#00809D]"><?= $total_dataset ?? 0 ?></p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-lg flex items-center gap-5">
                    <div class="flex-shrink-0 p-3 bg-[#FF7601] rounded-lg shadow-md">
                        <svg class="w-8 h-8 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Aturan Ditemukan</p>
                        <p class="text-3xl font-bold text-[#FF7601]"><?= $total_aturan ?? 0 ?></p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-lg flex items-center gap-5">
                    <div class="flex-shrink-0 p-3 bg-[#F3A26D] rounded-lg shadow-md">
                        <svg class="w-8 h-8 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18c-2.305 0-4.408.867-6 2.292m0-14.25v14.25" /></svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">History Disimpan</p>
                        <p class="text-3xl font-bold text-[#b35b22]"><?= $total_history ?? 0 ?></p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-16 text-center">
            <div>
                <h2 class="text-3xl font-bold text-[#00809D] mb-4">Alur Kerja Aplikasi</h2>
                <p class="text-gray-600 max-w-3xl mx-auto mb-12">
                     Aplikasi ini dibagi menjadi dua, alur kerja utama: Analisis (backend) Dijalankan Dilatar Belakang Oleh Python dan Rekomendasi (hasil) dari Pola Analisi.
                </p>
            </div>
            
            

            <div class="grid sm:grid-cols-1 md:grid-cols-2 gap-8">
                
                <div class="bg-white p-8 rounded-lg shadow-xl hover:shadow-[#00809D]/20 hover:-translate-y-2 transition-all duration-300">
                    <div class="text-[#00809D] mb-4">
                        <svg class="w-16 h-16 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" /></svg>
                    </div>
                     <h3 class="text-2xl font-bold mb-2 text-[#00809D]">Tahap 1: Analisis (Back-End)</h3>
                    <p class="text-gray-500 mb-4 text-sm uppercase font-semibold">Tugas: Menjalankan Python</p>
                    <p class="text-gray-600">
                        Admin membuka halaman <b class="text-[#00809D]">Dataset</b> untuk meng-upload data transaksi 1 tahun. Kemudian, di halaman <b class="text-[#00809D]">Analisis</b>, sistem (Python) akan memproses data itu untuk menemukan semua "Aturan Emas" (pola) dan menyimpannya ke database.
                    </p>
                    <a href="<?= base_url('/analisis') ?>" class="mt-6 inline-block bg-gray-100 hover:bg-gray-200 text-[#00809D] font-semibold py-2 px-5 rounded-lg transition">
                        Pergi ke Analisis
                    </a>
                </div>
                
                <div class="bg-white p-8 rounded-lg shadow-xl hover:shadow-[#FF7601]/20 hover:-translate-y-2 transition-all duration-300">
                    <div class="text-[#FF7601] mb-4">
                        <svg class="w-16 h-16 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                     <h3 class="text-2xl font-bold mb-2 text-[#FF7601]">Tahap 2: Rekomendasi (Front-End)</h3>
                    <p class="text-gray-500 mb-4 text-sm uppercase font-semibold">Tugas: Melayani Pelanggan</p>
                    <p class="text-gray-600">
                        Admin di meja depan membuka halaman <b class="text-[#FF7601]">Rekomendasi</b>. Saat pelanggan datang (misal: ganti 'Busi'), admin memilih 'Busi' dan sistem akan langsung mencari di "Aturan Emas" yang sudah disimpan untuk memberi rekomendasi (misal: 'Tawarkan Oli!').
                    </p>
                    <a href="<?= base_url('/rekomendasi') ?>" class="mt-6 inline-block bg-[#FF7601] hover:bg-[#F3A26D] text-white font-semibold py-2 px-5 rounded-lg transition">
                        Pergi ke Rekomendasi
                    </a>
                </div>
            </div>
        </section>

        <section class="py-16">
            <div>
                <div class="bg-white/80 border border-[#F3A26D]/50 rounded-lg shadow-2xl text-center p-8 md:p-12">
                    <div class="text-[#FF7601] mb-4">
                        <svg class="w-12 h-12 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-[#00809D] mb-4">Tujuan Aplikasi</h2>
                    <p class="text-gray-600 max-w-3xl mx-auto">
                        Tujuan utama sistem ini adalah sebagai **Alat Bantu Keputusan (Decision Support System)**, bukan pengganti mekanik. Ini membantu admin memberikan pelayanan yang lebih baik dan standar berdasarkan pola data historis, serta membantu manajemen stok.
                    </p>
                </div>
            </div>
        </section>

    </div>
</div>

<script src="https://unpkg.com/typewriter-effect@latest/dist/core.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typewriterElement = document.getElementById('typewriter-h1');

        if (typewriterElement) {
            const typewriter = new Typewriter(typewriterElement, {
                loop: true, // Agar animasi berulang
                delay: 75, // Kecepatan mengetik (ms)
                deleteSpeed: 50 // Kecepatan menghapus (ms)
            });

            // [DIUBAH] Teks disesuaikan dengan Proyek Analisis Bengkel
            typewriter
                .typeString('Analisa Kebutuhan Sparepart ')
                .pauseFor(2500) // Jeda sebelum menghapus
                .deleteAll() // Hapus semua teks
                .typeString('Kendaraan Roda Dua')
                .pauseFor(2500)
                .deleteAll() // Hapus semua teks
                .typeString('Mempermudah Analisis Admin Bengkel') // Teks alternatif
                .pauseFor(2500)
                .deleteAll()
                .typeString('Penerapan Algoritma Apriori') // Teks alternatif lain
                .pauseFor(2500)
                .start();
        }
    });
</script>

<?= $this->endSection(); ?>
```eof