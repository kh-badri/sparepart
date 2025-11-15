<?= $this->extend('layout/layout'); // Asumsi layout/template.php Anda sudah memuat Tailwind CSS ?>

<?= $this->section('content'); ?>

<!-- 
    Palet Warna:
    Latar: bg-[#FCECDD] (Krem)
    Primer: #00809D (Biru Teal)
    Aksen: #FF7601 (Oranye Terang)
    Aksen Muted: #F3A26D (Oranye Muda)
-->

<div class="min-h-screen bg-[#FCECDD] py-8 px-4">
    <div class="container mx-auto max-w-7xl relative z-10">

        <!-- Header -->
        <div class="bg-white rounded-2xl p-6 mb-6 shadow-lg border border-gray-200">
            <div class="flex items-center gap-5">
                <!-- Ikon Header (Primer) -->
                <div class="flex-shrink-0 p-4 bg-[#FF7601] rounded-xl shadow-md">
                    <svg class="w-10 h-10 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-[#00809D]"><?= esc($title); ?></h1>
                    <p class="text-gray-500">Jalankan proses analisis untuk menemukan aturan asosiasi.</p>
                </div>
            </div>
        </div>

        <!-- Notifikasi (Alerts) -->
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 shadow-md" role="alert">
                <div class="flex">
                    <div class="py-1"><svg class="w-6 h-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div>
                    <div><p class="font-bold">Sukses</p><p><?= session()->getFlashdata('success'); ?></p></div>
                </div>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')) : ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 shadow-md" role="alert">
                <div class="flex">
                    <div class="py-1"><svg class="w-6 h-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg></div>
                    <div><p class="font-bold">Error</p><p><?= session()->getFlashdata('error'); ?></p></div>
                </div>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('info')) : ?>
            <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 rounded-lg mb-6 shadow-md" role="alert">
                <div class="flex">
                    <div class="py-1"><svg class="w-6 h-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg></div>
                    <div><p class="font-bold">Info</p><p><?= session()->getFlashdata('info'); ?></p></div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Grid: Form Input & Tabel Hasil -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Kolom Form Input (Sebelah Kiri) -->
            <div class="lg:col-span-1">
                <form action="<?= base_url('analisis/proses') ?>" method="POST" id="form-analisis">
                    <?= csrf_field() ?>
                    <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-lg sticky top-8">
                        <div class="flex items-center gap-3 mb-5 pb-4 border-b border-gray-200">
                            <svg class="w-6 h-6 text-[#00809D]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" /></svg>
                            <h2 class="text-lg font-bold text-[#00809D]">Parameter Analisis</h2>
                        </div>
                        
                        <div class="space-y-4">
                            <div>
                                <label for="min_support" class="block mb-2 text-sm font-medium text-gray-900">Minimal Support</label>
                                <input type="number" step="0.01" min="0.01" max="1" name="min_support" id="min_support" 
                                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-[#00809D] focus:border-[#00809D] block w-full p-2.5" 
                                       placeholder="Contoh: 0.1 (10%)" value="<?= old('min_support', '0.05') ?>" required>
                                <p class="text-xs text-gray-500 mt-1">Seberapa sering item muncul (0.01 - 1).</p>
                            </div>
                            
                            <div>
                                <label for="min_confidence" class="block mb-2 text-sm font-medium text-gray-900">Minimal Confidence</label>
                                <input type="number" step="0.1" min="0.1" max="1" name="min_confidence" id="min_confidence" 
                                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-[#00809D] focus:border-[#00809D] block w-full p-2.5" 
                                       placeholder="Contoh: 0.5 (50%)" value="<?= old('min_confidence', '0.5') ?>" required>
                                <p class="text-xs text-gray-500 mt-1">Seberapa akurat aturan (0.1 - 1).</p>
                            </div>
                            
                            <div>
                                <label for="min_lift" class="block mb-2 text-sm font-medium text-gray-900">Minimal Lift</label>
                                <input type="number" step="0.1" min="0.1" name="min_lift" id="min_lift" 
                                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-[#00809D] focus:border-[#00809D] block w-full p-2.5" 
                                       placeholder="Contoh: 1.0" value="<?= old('min_lift', '1.0') ?>" required>
                                <p class="text-xs text-gray-500 mt-1">Kekuatan hubungan (disarankan > 1).</p>
                            </div>

                            <button type="submit" 
                                    class="w-full text-white bg-[#FF7601] hover:bg-[#F3A26D] focus:ring-4 focus:outline-none focus:ring-[#FCECDD] font-medium rounded-lg text-sm px-6 py-3 text-center transition-all shadow-md hover:shadow-lg"
                                    id="btn-proses">
                                <span class="flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" /></svg>
                                    Jalankan Analisis
                                </span>
                            </button>
                            <p id="loading-text" class="text-sm text-center text-[#00809D] hidden">
                                <svg class="inline w-4 h-4 mr-2 text-[#00809D] animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                Memproses... ini mungkin butuh waktu beberapa detik...
                            </p>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Kolom Tabel Hasil (Sebelah Kanan) -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden">
                    <div class="p-5 bg-white border-b border-gray-200 flex flex-wrap justify-between items-center gap-3">
                        <h2 class="text-xl font-bold text-[#00809D] flex items-center gap-3">
                            <svg class="w-6 h-6 text-[#00809D]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            Hasil Aturan Asosiasi
                        </h2>
                        <span class="px-4 py-1.5 bg-[#FCECDD] rounded-full text-sm text-[#b35b22] font-semibold">
                            Total: <?= count($aturan) ?> Aturan Ditemukan
                        </span>
                    </div>

                    <!-- [BLOK BARU DITAMBAHKAN] Kotak Ringkasan Parameter -->
                    <?php if (!empty($aturan)) : ?>
                        <div class="p-5 bg-gray-50 border-b border-gray-200">
                            <?php if (isset($last_params) && !empty($last_params)) : ?>
                                <p class="text-sm text-gray-700">
                                    Berdasarkan parameter: 
                                    <span class="font-bold text-[#00809D]">Min. Support <?= number_format($last_params['support'] * 100, 1) ?>%</span>, 
                                    <span class="font-bold text-[#FF7601]">Min. Confidence <?= number_format($last_params['confidence'] * 100, 0) ?>%</span>, 
                                    dan <span class="font-bold text-[#b35b22]">Min. Lift <?= number_format($last_params['lift'], 1) ?></span>, 
                                    ditemukan <?= count($aturan) ?> aturan sebagai berikut:
                                </p>
                            <?php else : ?>
                                <!-- Ini akan muncul jika Anda me-refresh halaman setelah analisis -->
                                <p class="text-sm text-gray-700 italic">
                                    Menampilkan hasil analisis yang tersimpan sebelumnya. Jalankan analisis baru di sebelah kiri untuk memperbarui.
                                </p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <!-- [AKHIR BLOK BARU] -->


                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-100 text-[#00809D] text-xs uppercase">
                                <tr>
                                    <th class="px-4 py-3 text-left">Jika Kerusakan (Antecedent)</th>
                                    <th class="px-4 py-3 text-left">Sparepart Diganti (Consequent)</th>
                                    <th class="px-4 py-3 text-left">Support</th>
                                    <th class="px-4 py-3 text-left">Confidence</th>
                                    <th class="px-4 py-3 text-left">Lift</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-800">
                                <?php if (empty($aturan)) : ?>
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                            <div class="flex flex-col items-center">
                                                <svg class="w-16 h-16 text-gray-300 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" /></svg>
                                                <h3 class="text-lg font-semibold text-gray-400">Belum Ada Hasil</h3>
                                                <p class="text-sm">Jalankan analisis untuk melihat hasil di sini.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else : ?>
                                    <?php foreach ($aturan as $i => $rule) : ?>
                                        <tr class="border-b border-gray-200 hover:bg-[#FCECDD]/60 transition-colors duration-150">
                                            <td class="px-4 py-3 font-medium text-gray-900">
                                                <span class="px-3 py-1 bg-gray-200 text-gray-800 rounded-full font-mono">
                                                    <?= esc(ucwords(str_replace('_', ' ', $rule['antecedents']))) ?>
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 font-medium text-gray-900">
                                                <span class="px-3 py-1 bg-[#F3A26D]/50 text-[#b35b22] rounded-full font-mono">
                                                    <?= esc(ucwords(str_replace('_', ' ', $rule['consequents']))) ?>
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 font-mono"><?= number_format($rule['support'] * 100, 2) ?>%</td>
                                            <td class="px-4 py-3 font-mono font-bold"><?= number_format($rule['confidence'] * 100, 2) ?>%</td>
                                            <td class="px-4 py-3 font-mono"><?= number_format($rule['lift'], 3) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div> <!-- end grid -->
    </div>
</div>

<!-- JS untuk menampilkan loading saat form disubmit -->
<script>
    document.getElementById('form-analisis').addEventListener('submit', function() {
        // Tampilkan teks loading
        document.getElementById('loading-text').classList.remove('hidden');
        // Nonaktifkan tombol
        const button = document.getElementById('btn-proses');
        button.disabled = true;
        button.classList.add('opacity-50', 'cursor-not-allowed');
        button.innerHTML = '<span class="flex items-center justify-center gap-2">Sedang Memproses...</span>';
    });
</script>

<?= $this->endSection(); ?>