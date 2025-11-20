<?php helper('form'); ?>
<?= $this->extend('layout/layout'); ?>

<?= $this->section('content'); ?>

<div class="min-h-screen bg-[#FCECDD] py-8 px-4">
    <div class="container mx-auto max-w-[95%] relative z-10"> <div class="bg-white rounded-2xl p-6 mb-6 shadow-lg border border-gray-200">
            <div class="flex items-center gap-5">
                <div class="flex-shrink-0 p-4 bg-[#00809D] rounded-xl shadow-md">
                    <svg class="w-10 h-10 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125v-12.75c0-.621.504-1.125 1.125-1.125h17.25c.621 0 1.125.504 1.125 1.125v12.75c0 .621-.504 1.125-1.125 1.125m-17.25 0h17.25M6 4.125c0-.621.504-1.125 1.125-1.125h9.75c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125h-9.75A1.125 1.125 0 016 5.625v-1.5z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-[#00809D]"><?= esc($title); ?></h1>
                    <p class="text-gray-500">Kelola data transaksi untuk analisis Apriori</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            
            <button class="bg-white p-6 rounded-xl border border-gray-200 shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all text-left group" data-modal-toggle="modalTambah" id="btnTambahBaru">
                <div class="p-3 bg-[#00809D] rounded-lg shadow-md inline-block group-hover:bg-[#006b85] transition-colors">
                    <svg class="w-8 h-8 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                </div>
                <h3 class="font-bold text-lg text-[#00809D] mt-4 group-hover:text-[#006b85]">Tambah Data</h3>
                <p class="text-sm text-gray-500">Input data transaksi baru secara manual.</p>
            </button>

            <button class="bg-white p-6 rounded-xl border border-gray-200 shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all text-left group" data-modal-toggle="modalImport">
                <div class="p-3 bg-[#FF7601] rounded-lg shadow-md inline-block group-hover:bg-[#e56a00] transition-colors">
                    <svg class="w-8 h-8 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z" /></svg>
                </div>
                <h3 class="font-bold text-lg text-[#FF7601] mt-4 group-hover:text-[#e56a00]">Import CSV</h3>
                <p class="text-sm text-gray-500">Upload & ganti semua data dengan file.</p>
            </button>
            
            <form action="<?= base_url('/dataset/hapusSemua'); ?>" method="POST" class="inline" onsubmit="return confirm('PERINGATAN! Ini akan menghapus SEMUA data di tabel. Anda yakin?')">
                <?= csrf_field(); ?>
                <button type="submit" class="bg-white p-6 rounded-xl border border-red-200 shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all block w-full text-left group">
                    <div class="p-3 bg-red-600 rounded-lg shadow-md inline-block group-hover:bg-red-700 transition-colors">
                        <svg class="w-8 h-8 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12.576 0c-.342.052-.682.107-1.022.166m11.022 0L12 5.25m-3.75 0L12 5.25m0 0V3m0 1.875L12 3m0 0L12 3" /></svg>
                    </div>
                    <h3 class="font-bold text-lg text-red-600 mt-4 group-hover:text-red-700">Hapus Semua Data</h3>
                    <p class="text-sm text-gray-500">Kosongkan seluruh tabel data secara permanen.</p>
                </button>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden flex flex-col">
            
            <div class="p-5 bg-white border-b border-gray-200 flex flex-wrap justify-between items-center gap-3 flex-shrink-0">
                <h2 class="text-xl font-bold text-[#00809D] flex items-center gap-3">
                    <svg class="w-6 h-6 text-[#00809D]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125v-12.75c0-.621.504-1.125 1.125-1.125h17.25c.621 0 1.125.504 1.125 1.125v12.75c0 .621-.504 1.125-1.125 1.125m-17.25 0h17.25" /></svg>
                    Data Transaksi Sparepart
                </h2>
                <span class="px-4 py-1.5 bg-[#FCECDD] rounded-full text-sm text-[#b35b22] font-semibold shadow-sm">
                    Total: <?= (!empty($dataset) && is_array($dataset)) ? count($dataset) : 0 ?> Baris
                </span>
            </div>

            <div class="overflow-auto max-h-[75vh] relative w-full bg-gray-50">
                
                <table class="w-full text-sm border-collapse"> 
                    <thead class="bg-gray-100 text-[#00809D] text-xs uppercase shadow-sm sticky top-0 z-30">
                        <tr>
                            <th class="px-4 py-4 text-center font-bold bg-gray-100 border-b border-gray-300 sticky top-0 z-30 w-16">No</th>
                            
                            <th class="px-4 py-4 text-center font-bold border-b border-gray-300 sticky left-0 top-0 z-40 bg-gray-100 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.1)]">Aksi</th>
                            
                            <th class="px-4 py-4 text-left font-bold border-b border-gray-300 sticky left-[100px] top-0 z-40 bg-gray-100 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.1)]">Tanggal</th>
                            
                            <?php foreach ($gejala_fields as $field) : ?>
                                <th class="px-4 py-4 text-left bg-sky-50 text-sky-800 border-b border-sky-200 whitespace-nowrap"><?= ucwords(str_replace('_', ' ', $field)); ?></th>
                            <?php endforeach; ?>
                            
                            <?php foreach ($sparepart_fields as $field) : ?>
                                <th class="px-4 py-4 text-left bg-green-50 text-green-800 border-b border-green-200 whitespace-nowrap"><?= ucwords(str_replace('_', ' ', $field)); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    
                    <tbody class="text-gray-800 divide-y divide-gray-200 bg-white">
                        <?php if (empty($dataset)) : ?>
                            <tr>
                                <?php $total_cols = 3 + count($gejala_fields) + count($sparepart_fields); ?>
                                <td colspan="<?= $total_cols; ?>" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-16 h-16 text-gray-300 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" /></svg>
                                        <h3 class="text-lg font-semibold text-gray-400">Belum Ada Data</h3>
                                        <p class="text-sm">Tambah data secara manual atau import file CSV.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else : ?>
                            <?php $no = 1; ?>
                            <?php foreach ($dataset as $i => $data) : ?>
                                <tr class="hover:bg-[#FCECDD]/30 transition-colors duration-150 group">
                                    <td class="px-4 py-3 font-medium text-gray-500 text-center bg-white group-hover:bg-[#FCECDD]/30"><?= $no++; ?></td>
                                    
                                    <td class="px-4 py-2 sticky left-0 z-20 bg-white group-hover:bg-[#FCECDD] shadow-[2px_0_5px_-2px_rgba(0,0,0,0.1)]">
                                        <div class="flex gap-2 justify-center">
                                            <button class="bg-[#F3A26D] hover:bg-[#FF7601] text-white p-1.5 rounded-md transition btn-edit shadow-sm" 
                                                title="Edit Data"
                                                data-modal-toggle="modalTambah"
                                                data-id="<?= $data['id']; ?>"
                                                data-tanggal="<?= $data['tanggal']; ?>"
                                                <?php foreach ($field_names as $field) : ?>
                                                    <?php if (isset($data[$field])) : ?>
                                                        data-<?= $field; ?>="<?= $data[$field]; ?>"
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                                                  <path d="M5.433 13.917l1.262-3.155A4 4 0 017.58 9.42l6.92-6.918a2.121 2.121 0 013 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 01-.65-.65z" />
                                                  <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0010 3H4.75A2.75 2.75 0 002 5.75v9.5A2.75 2.75 0 004.75 18h9.5A2.75 2.75 0 0017 15.25V10a.75.75 0 00-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5z" />
                                                </svg>
                                            </button>
                                            
                                            <form action="<?= base_url('/dataset/delete/' . $data['id']); ?>" method="POST" class="inline" onsubmit="return confirm('Hapus baris data tanggal <?= $data['tanggal']; ?>?')">
                                                <?= csrf_field(); ?>
                                                <button type="submit" class="bg-red-100 hover:bg-red-600 text-red-600 hover:text-white p-1.5 rounded-md transition shadow-sm" title="Hapus Data">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                                                      <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 006 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 10.23 1.482l.149-1.22a2.75 2.75 0 002.75-2.75V1zm6.111 5.28a20.775 20.775 0 01-4.267-.62 6.285 6.285 0 00-1.194-.06 6.287 6.287 0 00-5.417.163c-1.38.565-2.786 1.06-4.22 1.475a.75.75 0 00.416 1.442l.257-1.8a20.77 20.77 0 013.575-1.2l.62-.154a.75.75 0 11.364 1.456l-.62.155a19.27 19.27 0 00-3.317 1.113 22.59 22.59 0 00-2.58 1.174.75.75 0 00.75 1.298 24.09 24.09 0 012.783-1.265 20.776 20.776 0 013.99-.618c1.58.022 3.158.26 4.69.71a.75.75 0 00.422-1.44 19.276 19.276 0 00-4.48-.78z" clip-rule="evenodd" />
                                                      <path fill-rule="evenodd" d="M5 10a.75.75 0 01.75.75v6.5a.75.75 0 01-1.5 0v-6.5A.75.75 0 015 10zm5 0a.75.75 0 01.75.75v6.5a.75.75 0 01-1.5 0v-6.5A.75.75 0 0110 10zm5 0a.75.75 0 01.75.75v6.5a.75.75 0 01-1.5 0v-6.5A.75.75 0 0115 10z" clip-rule="evenodd" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    
                                    <td class="px-4 py-3 text-gray-900 font-medium whitespace-nowrap sticky left-[100px] z-20 bg-white group-hover:bg-[#FCECDD] shadow-[2px_0_5px_-2px_rgba(0,0,0,0.1)] border-r border-gray-100">
                                        <?= date('d-m-Y', strtotime($data['tanggal'])); ?>
                                    </td>
                                    
                                    <?php foreach ($gejala_fields as $field) : ?>
                                        <td class="px-4 py-3 text-center bg-white group-hover:bg-[#FCECDD]/30">
                                            <?php if (isset($data[$field]) && $data[$field] == 1) : ?>
                                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-sky-100 text-sky-700">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                                                      <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                                                    </svg>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-gray-300">-</span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                    
                                    <?php foreach ($sparepart_fields as $field) : ?>
                                        <td class="px-4 py-3 text-center bg-white group-hover:bg-[#FCECDD]/30">
                                            <?php if (isset($data[$field]) && $data[$field] == 1) : ?>
                                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold rounded-full bg-green-100 text-green-700">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                                                      <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                                                    </svg>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-gray-300">-</span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div id="modalTambah" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-60 hidden backdrop-blur-sm transition-opacity">
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-3xl max-h-[90vh] flex flex-col">
        <div class="flex items-start justify-between p-5 border-b border-gray-100 rounded-t bg-gray-50">
            <h3 class="text-xl font-bold text-[#00809D]" id="modalTambahLabel">
                Form Data Transaksi
            </h3>
            <button type="button" class="text-gray-400 bg-transparent hover:bg-red-50 hover:text-red-600 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center transition-colors" data-modal-hide="modalTambah">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </button>
        </div>
        
        <form action="<?= base_url('/dataset/save'); ?>" method="POST" id="form-dataset" class="flex flex-col flex-grow overflow-hidden">
            <?= csrf_field(); ?>
            <input type="hidden" name="id" id="edit-id">

            <div class="p-6 space-y-6 overflow-y-auto flex-grow custom-scrollbar">
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
                    <label for="tanggal" class="block mb-2 text-sm font-bold text-gray-700">Tanggal Transaksi</label>
                    <input type="date" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-[#00809D] focus:border-[#00809D] block w-full p-2.5" id="edit-tanggal" name="tanggal" required>
                </div>

                <div>
                    <h4 class="text-sm font-bold text-[#00809D] uppercase tracking-wide mb-3 border-b border-gray-200 pb-2">Daftar Kerusakan</h4>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        <?php foreach ($gejala_fields as $field) : ?>
                        <label class="flex items-center p-3 rounded-lg border border-gray-200 hover:bg-sky-50 cursor-pointer transition-colors group">
                            <input class="w-4 h-4 text-[#00809D] bg-gray-100 border-gray-300 rounded focus:ring-[#00809D] focus:ring-2" type="checkbox" value="1" id="edit-<?= $field; ?>" name="<?= $field; ?>">
                            <span class="ml-2 text-sm font-medium text-gray-600 group-hover:text-gray-900">
                                <?= ucwords(str_replace('_', ' ', $field)); ?>
                            </span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-bold text-[#FF7601] uppercase tracking-wide mb-3 border-b border-gray-200 pb-2">Daftar Sparepart</h4>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        <?php foreach ($sparepart_fields as $field) : ?>
                        <label class="flex items-center p-3 rounded-lg border border-gray-200 hover:bg-orange-50 cursor-pointer transition-colors group">
                            <input class="w-4 h-4 text-[#FF7601] bg-gray-100 border-gray-300 rounded focus:ring-[#FF7601] focus:ring-2" type="checkbox" value="1" id="edit-<?= $field; ?>" name="<?= $field; ?>">
                            <span class="ml-2 text-sm font-medium text-gray-600 group-hover:text-gray-900">
                                <?= ucwords(str_replace('_', ' ', $field)); ?>
                            </span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <div class="flex items-center p-6 space-x-3 border-t border-gray-200 bg-gray-50 rounded-b">
                <button type="submit" class="text-white bg-[#FF7601] hover:bg-[#e56a00] focus:ring-4 focus:outline-none focus:ring-orange-200 font-bold rounded-lg text-sm px-6 py-2.5 text-center transition-all shadow-md hover:shadow-lg">
                    Simpan Data
                </button>
                <button type="button" class="text-gray-600 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-300 text-sm font-medium px-5 py-2.5 hover:text-gray-900 transition-colors" data-modal-hide="modalTambah">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<div id="modalImport" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-60 hidden backdrop-blur-sm transition-opacity">
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md">
        <div class="flex items-start justify-between p-5 border-b border-gray-100 rounded-t bg-gray-50">
            <h3 class="text-xl font-bold text-[#00809D]">
                Import Dataset
            </h3>
            <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-hide="modalImport">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </button>
        </div>
        
        <form action="<?= base_url('/dataset/upload'); ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field(); ?>
            <div class="p-6 space-y-4">
                <div class="bg-amber-50 border-l-4 border-amber-500 text-amber-800 p-4 rounded-r-lg text-sm" role="alert">
                    <p class="font-bold flex items-center"><svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg> Perhatian</p>
                    <p class="mt-1">Data baru akan <strong>DITAMBAHKAN</strong> ke data yang sudah ada (Append).</p>
                </div>
                
                <div class="mb-3">
                    <label class="block mb-2 text-sm font-bold text-gray-700">Pilih File CSV</label>
                    <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none file:bg-[#00809D] file:text-white file:border-0 file:py-2.5 file:px-4 file:mr-4 file:font-semibold hover:file:bg-[#006b85] transition-colors" 
                        type="file" id="dataset_csv" name="dataset_csv" 
                        accept=".csv, text/csv, application/csv" required>
                </div>
                <p class="text-xs text-gray-500">Format: Delimiter titik-koma (;), Tanggal YYYY-MM-DD.</p>
            </div>
            
            <div class="flex items-center p-6 space-x-2 border-t border-gray-200 rounded-b bg-gray-50">
                <button type="submit" class="text-white bg-[#00809D] hover:bg-[#006b85] focus:ring-4 focus:outline-none focus:ring-blue-200 font-medium rounded-lg text-sm px-6 py-2.5 text-center transition-all shadow-sm w-full">
                    Upload Data
                </button>
            </div>
        </form>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Toggle Modal
        const modals = ['modalTambah', 'modalImport'];
        
        modals.forEach(id => {
            const modal = document.getElementById(id);
            const toggles = document.querySelectorAll(`[data-modal-toggle="${id}"]`);
            const hides = document.querySelectorAll(`[data-modal-hide="${id}"]`);

            toggles.forEach(btn => {
                btn.addEventListener('click', () => modal.classList.remove('hidden'));
            });

            hides.forEach(btn => {
                btn.addEventListener('click', () => modal.classList.add('hidden'));
            });
            
            // Klik luar modal untuk menutup
            modal.addEventListener('click', (e) => {
                if(e.target === modal) modal.classList.add('hidden');
            });
        });

        // 2. Logika Form
        const fields = <?= json_encode($field_names); ?>;
        const modalLabel = document.getElementById('modalTambahLabel');
        const form = document.getElementById('form-dataset');
        const idInput = document.getElementById('edit-id');
        const tanggalInput = document.getElementById('edit-tanggal');

        // Reset Form (Tambah)
        document.getElementById('btnTambahBaru').addEventListener('click', () => {
            modalLabel.innerText = 'Tambah Data Baru';
            form.action = "<?= base_url('/dataset/save'); ?>"; 
            idInput.value = '';
            tanggalInput.value = '';
            fields.forEach(field => {
                const checkbox = document.getElementById('edit-' + field);
                if(checkbox) checkbox.checked = false;
            });
        });

        // Isi Form (Edit)
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function () {
                modalLabel.innerText = 'Edit Data Transaksi';
                form.action = "<?= base_url('/dataset/save'); ?>"; 
                idInput.value = this.getAttribute('data-id');
                tanggalInput.value = this.getAttribute('data-tanggal');

                fields.forEach(field => {
                    const val = this.getAttribute('data-' + field);
                    const checkbox = document.getElementById('edit-' + field);
                    if(checkbox) checkbox.checked = (val == 1);
                });
            });
        });
    });
</script>

<?= $this->endSection(); ?>