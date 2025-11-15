<?php
// Helper function PHP untuk membersihkan string kotor di view
// Ini hanya untuk TAMPILAN, pembersihan data asli ada di controller
function clean_string_view($str) {
    // Hapus semua karakter yang tidak diinginkan
    // [PERBAIKAN] Disederhanakan untuk menangani string 'oli, filter_udara'
    return str_replace(["'", "_"], ["", " "], $str);
}
?>

<?= $this->extend('layout/layout'); ?>
<?= $this->section('content'); ?>

<div class="min-h-screen bg-[#FCECDD] py-8 px-4">
    <div class="container mx-auto max-w-4xl relative z-10">

        <div class="bg-white rounded-2xl p-6 mb-6 shadow-lg border border-gray-200">
            <div class="flex items-center gap-5">
                <div class="flex-shrink-0 p-4 bg-[#00809D] rounded-xl shadow-md">
                    <svg class="w-10 h-10 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                         <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-[#00809D]"><?= esc($title); ?></h1>
                    <p class="text-gray-500">Cari rekomendasi sparepart berdasarkan Jenis Kerusakan.</p>    
                </div>
            </div>
        </div>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 shadow-md" role="alert">
                <div class="flex">
                    <div class="py-1"><svg class="w-6 h-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg></div>
                    <div><p class="font-bold">Error</p><p><?= session()->getFlashdata('error'); ?></p></div>
                </div>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 shadow-md" role="alert">
                <div class="flex">
                    <div class="py-1"><svg class="w-6 h-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div>
                    <div><p class="font-bold">Sukses</p><p><?= session()->getFlashdata('success'); ?></p></div>
                </div>
            </div>
        <?php endif; ?>


        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-lg mb-6">
            <form action="<?= base_url('rekomendasi') ?>" method="POST" id="form-rekomendasi">
                <?= csrf_field() ?>
                <label for="gejala_input" class="block mb-3 text-lg font-bold text-[#00809D]">
                    Pilih Jenis Kerusakan :
                </label>
                <div class="flex flex-col md:flex-row gap-3">
                    
                    <select name="gejala_input" id="gejala_input" 
                            class="block w-full p-3 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-[#00809D] focus:border-[#00809D]">
                        <option value="">-- Pilih Gejala --</option>
                        
                        <?php if (isset($gejala_list) && is_array($gejala_list)) : ?>
                            <?php foreach ($gejala_list as $item) : ?>
                                <?php $gejala = $item['antecedents']; // Ambil nilai dari array ?>
                                <option value="<?= esc($gejala); ?>" <?= ($gejala_terpilih == $gejala) ? 'selected' : ''; ?>>
                                    <?= esc(ucwords(str_replace('_', ' ', $gejala))); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>

                    </select>

                    <button type="submit" 
                            class="flex-shrink-0 text-white bg-[#FF7601] hover:bg-[#F3A26D] focus:ring-4 focus:outline-none focus:ring-[#FCECDD] font-medium rounded-lg text-sm px-6 py-3 text-center transition-all shadow-md">
                        <span class="flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                            Cari Rekomendasi
                        </span>
                    </button>
                </div>
            </form>
        </div>
        
        <?php if ($gejala_terpilih) : // Tampilkan blok ini HANYA jika form sudah disubmit ?>
            <div class="bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="p-5 bg-white border-b border-gray-200">
                    <h2 class="text-xl font-bold text-[#00809D]">
                        Hasil Rekomendasi untuk Kerusakan : 
                        <span class="text-[#FF7601]"><?= esc(ucwords(str_replace('_', ' ', $gejala_terpilih))); ?></span>
                    </h2>
                </div>

                <?php if (empty($hasil_rekomendasi)) : ?>
                    <div class="p-12 text-center text-gray-500">
                         <div class="flex flex-col items-center">
                            <svg class="w-16 h-16 text-gray-300 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" /></svg>
                            <h3 class="text-lg font-semibold text-gray-400">Tidak Ditemukan</h3>
                            <p class="text-sm">Tidak ada aturan rekomendasi yang kuat untuk gejala ini.</p>
                        </div>
                    </div>
                <?php else : ?>
                    <div class="divide-y divide-gray-200">
                        <?php foreach ($hasil_rekomendasi as $aturan) : ?>
                            <?php
                                // Bersihkan string 'oli, filter_udara'
                                $consequent_bersih = clean_string_view($aturan['consequents']);
                            ?>
                            <div class="p-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 hover:bg-[#FCECDD]/60 transition-colors">
                                
                                <div class="flex-1">
                                    <div>
                                        <p class="text-sm text-gray-500">Sparepart Diganti:</p>
                                        <p class="text-2xl font-bold text-[#00809D]">
                                            <?= esc(ucwords($consequent_bersih)) ?>
                                        </p>
                                    </div>
                                    
                                    <div class="flex flex-wrap gap-x-6 gap-y-2 mt-2">
                                        <div>
                                            <span class="text-lg font-bold text-[#FF7601]">
                                                <?= number_format($aturan['confidence'] * 100, 1) ?>%
                                            </span>
                                            <span class="text-sm text-gray-500">Peluang</span>
                                        </div>
                                        <div>
                                            <span class="text-lg font-bold text-[#b35b22]">
                                                <?= number_format($aturan['lift'], 2) ?>x
                                            </span>
                                            <span class="text-sm text-gray-500">Kekuatan</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flex-shrink-0">
                                    <form action="<?= base_url('rekomendasi/save_to_history') ?>" method="POST">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="gejala_dicari" value="<?= esc($aturan['antecedents']) ?>">
                                        
                                        <input type="hidden" name="rekomendasi_diberikan" value="<?= esc($aturan['consequents']) ?>">
                                        
                                        <input type="hidden" name="confidence" value="<?= esc($aturan['confidence']) ?>">
                                        <input type="hidden" name="lift" value="<?= esc($aturan['lift']) ?>">
                                        <button type="submit" class="bg-[#00809D] hover:bg-opacity-80 text-white font-medium py-2 px-4 rounded-lg transition shadow-sm">
                                            Simpan ke History
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
    </div>
</div>

<?= $this->endSection(); ?>