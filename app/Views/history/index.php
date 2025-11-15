<?= $this->extend('layout/layout'); // Asumsi layout/template.php Anda sudah memuat Tailwind CSS ?>

<?= $this->section('content'); ?>

<div class="min-h-screen bg-[#FCECDD] py-8 px-4">
    <div class="container mx-auto max-w-5xl relative z-10">

        <!-- Header -->
        <div class="bg-white rounded-2xl p-6 mb-6 shadow-lg border border-gray-200">
            <div class="flex items-center gap-5">
                <div class="flex-shrink-0 p-4 bg-[#F3A26D] rounded-xl shadow-md">
                    <svg class="w-10 h-10 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18c-2.305 0-4.408.867-6 2.292m0-14.25v14.25" /></svg>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-[#00809D]"><?= esc($title); ?></h1>
                    <p class="text-gray-500">Daftar rekomendasi yang telah disimpan oleh admin.</p>
                </div>
            </div>
        </div>

                <!-- Kartu Tabel History -->
        <div class="bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden">
            <div class="p-5 bg-white border-b border-gray-200 flex flex-wrap justify-between items-center gap-3">
                <h2 class="text-xl font-bold text-[#00809D]">Daftar Tersimpan</h2>
                
                <div class="flex items-center gap-3">
                    <span class="px-4 py-1.5 bg-[#FCECDD] rounded-full text-sm text-[#b35b22] font-semibold">
                        Total: <?= count($history) ?> Data
                    </span>
                    <!-- [BARU] Tombol Hapus Semua -->
                    <form action="<?= base_url('/history/hapusSemua'); ?>" method="POST" class="inline" onsubmit="return confirm('PERINGATAN! Ini akan menghapus SEMUA data history. Anda yakin?')">
                        <?= csrf_field(); ?>
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-2 px-3 rounded-lg transition shadow-sm flex items-center gap-1">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12.576 0c-.342.052-.682.107-1.022.166m11.022 0L12 5.25m-3.75 0L12 5.25m0 0V3m0 1.875L12 3m0 0L12 3" /></svg>
                        </Hapus>
                    </form>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-[#00809D] text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 text-left">Waktu Simpan</th>
                            <th class="px-4 py-3 text-left">Jenis Kerusakan</th>    
                            <th class="px-4 py-3 text-left">Sparepart Diganti</th>
                            <th class="px-4 py-3 text-left">Confidence</th>
                            <th class="px-4 py-3 text-left">Lift</th>
                            <th class="px-4 py-3 text-left">Aksi</th> <!-- [BARU] Kolom Aksi -->
                        </tr>
                    </thead>
                    <tbody class="text-gray-800">
                        <?php if (empty($history)) : ?>
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500"> <!-- Colspan jadi 6 -->
                                    <p>Belum ada history yang disimpan.</p>
                                </td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($history as $item) : ?>
                                <tr class="border-b border-gray-200 hover:bg-[#FCECDD]/60">
                                    <td class="px-4 py-3 text-gray-600 whitespace-nowrap"><?= date('d-m-Y H:i', strtotime($item['created_at'])) ?></td>
                                    <td class="px-4 py-3 font-medium">
                                        <span class="px-3 py-1 bg-gray-200 text-gray-800 rounded-full font-mono">
                                            <?= esc(ucwords(str_replace('_', ' ', $item['sparepart_dicari']))) ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 font-medium">
                                        <span class="px-3 py-1 bg-[#F3A26D]/50 text-[#b35b22] rounded-full font-mono">
                                            <?= esc(ucwords(str_replace('_', ' ', $item['rekomendasi_diberikan']))) ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 font-mono font-bold"><?= number_format($item['confidence'] * 100, 1) ?>%</td>
                                    <td class="px-4 py-3 font-mono"><?= number_format($item['lift'], 2) ?>x</td>
                                    
                                    <!-- [BARU] Tombol Hapus per Baris -->
                                    <td class="px-4 py-3">
                                        <form action="<?= base_url('/history/delete/' . $item['id']); ?>" method="POST" class="inline" onsubmit="return confirm('Anda yakin ingin menghapus history ini?')">
                                            <?= csrf_field(); ?>
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-1.5 px-3 rounded-md transition shadow-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>