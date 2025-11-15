<?php helper('form'); ?>
<?= $this->extend('layout/layout'); // Asumsi layout Anda sudah memuat Tailwind CSS ?>

<?= $this->section('content'); ?>

<div class="min-h-screen bg-[#FCECDD] py-8 px-4">
    <div class="container mx-auto max-w-7xl relative z-10">

        <div class="bg-white rounded-2xl p-6 mb-6 shadow-lg border border-gray-200">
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

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
            
            <button class="bg-white p-6 rounded-xl border border-gray-200 shadow-lg hover:shadow-xl hover:scale-105 transition-all text-left" data-modal-toggle="modalTambah" id="btnTambahBaru">
                <div class="p-3 bg-[#00809D] rounded-lg shadow-md inline-block">
                    <svg class="w-8 h-8 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                </div>
                <h3 class="font-bold text-lg text-[#00809D] mt-4">Tambah Data</h3>
                <p class="text-sm text-gray-500">Input data transaksi baru secara manual.</p>
            </button>

            <button class="bg-white p-6 rounded-xl border border-gray-200 shadow-lg hover:shadow-xl hover:scale-105 transition-all text-left" data-modal-toggle="modalImport">
                <div class="p-3 bg-[#FF7601] rounded-lg shadow-md inline-block">
                    <svg class="w-8 h-8 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z" /></svg>
                </div>
                <h3 class="font-bold text-lg text-[#FF7601] mt-4">Import CSV (.csv)</h3>
                <p class="text-sm text-gray-500">Upload & ganti semua data dengan file.</p>
            </button>
            
            <form action="<?= base_url('/dataset/hapusSemua'); ?>" method="POST" class="inline" onsubmit="return confirm('PERINGATAN! Ini akan menghapus SEMUA data di tabel. Anda yakin?')">
                <?= csrf_field(); ?>
                <button type="submit" class="bg-white p-6 rounded-xl border border-red-200 shadow-lg hover:shadow-xl hover:scale-105 transition-all block w-full text-left">
                    <div class="p-3 bg-red-600 rounded-lg shadow-md inline-block">
                        <svg class="w-8 h-8 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12.576 0c-.342.052-.682.107-1.022.166m11.022 0L12 5.25m-3.75 0L12 5.25m0 0V3m0 1.875L12 3m0 0L12 3" /></svg>
                    </div>
                    <h3 class="font-bold text-lg text-red-600 mt-4">Hapus Semua Data</h3>
                    <p class="text-sm text-gray-500">Kosongkan seluruh tabel data secara permanen.</p>
                </button>
            </form>

        </div>

        <div class="bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden">

            <div class="p-5 bg-white border-b border-gray-200 flex flex-wrap justify-between items-center gap-3">
                <h2 class="text-xl font-bold text-[#00809D] flex items-center gap-3">
                    <svg class="w-6 h-6 text-[#00809D]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125v-12.75c0-.621.504-1.125 1.125-1.125h17.25c.621 0 1.125.504 1.125 1.125v12.75c0 .621-.504 1.125-1.125 1.125m-17.25 0h17.25" /></svg>
                    Data Transaksi Sparepart
                </h2>
                <span class="px-4 py-1.5 bg-[#FCECDD] rounded-full text-sm text-[#b35b22] font-semibold">
                    Total: <?= (!empty($dataset) && is_array($dataset)) ? count($dataset) : 0 ?> Baris
                </span>
            </div>

            <div class="overflow-x-auto overflow-y-auto max-h-[70vh] relative">
                
                <table class="w-full text-sm min-w-[3000px]"> 
                    <thead class="sticky top-0 bg-gray-100 text-[#00809D] text-xs uppercase z-10">
                        <tr>
                            <th class="px-4 py-3 text-left">No</th>
                            <th class="px-4 py-3 text-left sticky left-0 bg-gray-100 z-20">Aksi</th>
                            <th class="px-4 py-3 text-left sticky left-[130px] bg-gray-100 z-20">Tanggal</th>
                            
                            <?php foreach ($gejala_fields as $field) : ?>
                                <th class="px-4 py-3 text-left bg-sky-100 text-sky-800"><?= ucwords(str_replace('_', ' ', $field)); ?></th>
                            <?php endforeach; ?>
                            
                            <?php foreach ($sparepart_fields as $field) : ?>
                                <th class="px-4 py-3 text-left bg-green-100 text-green-800"><?= ucwords(str_replace('_', ' ', $field)); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    
                    <tbody class="text-gray-800">
                        <?php if (empty($dataset)) : ?>
                            <tr>
                                <?php 
                                $total_cols = 3 + count($gejala_fields) + count($sparepart_fields); 
                                ?>
                                <td colspan="<?= $total_cols; ?>" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-16 h-16 text-gray-300 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" /></svg>
                                        <h3 class="text-lg font-semibold text-gray-400">Belum Ada Data</h3>
                                        <p class="text-sm">Tambah data secara manual atau import file CSV.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else : ?>
                            <?php $no = 1; ?>
                            <?php foreach ($dataset as $i => $data) : ?>
                                <tr class="border-b border-gray-200 hover:bg-[#FCECDD]/60 transition-colors duration-150">
                                    <td class="px-4 py-3 font-medium text-gray-600"><?= $no++; ?></td>
                                    
                                    <td class="px-4 py-3 sticky left-0 z-10 <?= ($i % 2 == 0) ? 'bg-white' : 'bg-gray-50' ?> hover:bg-[#FCECDD]/60">
                                        <div class="flex gap-2">
                                            <button class="bg-[#F3A26D] hover:bg-[#FF7601] text-white text-xs font-bold py-1.5 px-3 rounded-md transition btn-edit shadow-sm" 
                                                data-modal-toggle="modalTambah"
                                                data-id="<?= $data['id']; ?>"
                                                data-tanggal="<?= $data['tanggal']; ?>"
                                                
                                                <?php foreach ($field_names as $field) : ?>
                                                    <?php if (isset($data[$field])) : // Pencegahan error jika kolom tdk ada ?>
                                                        data-<?= $field; ?>="<?= $data[$field]; ?>"
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                                >
                                                Edit
                                            </button>
                                            
                                            <form action="<?= base_url('/dataset/delete/' . $data['id']); ?>" method="POST" class="inline" onsubmit="return confirm('Anda yakin ingin menghapus data ini?')">
                                                <?= csrf_field(); ?>
                                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-1.5 px-3 rounded-md transition shadow-sm">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    
                                    <td class="px-4 py-3 text-gray-900 font-medium whitespace-nowrap sticky left-[130px] z-10 <?= ($i % 2 == 0) ? 'bg-white' : 'bg-gray-50' ?> hover:bg-[#FCECDD]/60">
                                        <?= date('d-m-Y', strtotime($data['tanggal'])); ?>
                                    </td>
                                    
                                    <?php foreach ($gejala_fields as $field) : ?>
                                        <td class="px-4 py-3 text-center bg-sky-50/50">
                                            <?php if (isset($data[$field]) && $data[$field] == 1) : ?>
                                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-sky-100 text-sky-800">1</span>
                                            <?php else: ?>
                                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-500">0</span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                    
                                    <?php foreach ($sparepart_fields as $field) : ?>
                                        <td class="px-4 py-3 text-center">
                                            <?php if (isset($data[$field]) && $data[$field] == 1) : ?>
                                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-800">1</span>
                                            <?php else: ?>
                                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-500">0</span>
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

<div id="modalTambah" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-60 hidden">
    <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-3xl max-h-[90vh] flex flex-col">
        <div class="flex items-start justify-between p-5 border-b rounded-t">
            <h3 class="text-xl font-bold text-[#00809D]" id="modalTambahLabel">
                Form Data Transaksi
            </h3>
            <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-hide="modalTambah">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </button>
        </div>
        
        <form action="<?= base_url('/dataset/save'); ?>" method="POST" id="form-dataset">
            <?= csrf_field(); ?>
            <input type="hidden" name="id" id="edit-id">

            <div class="p-6 space-y-6 overflow-y-auto max-h-[70vh]">
                <div class="mb-3">
                    <label for="tanggal" class="block mb-2 text-sm font-medium text-gray-900">Tanggal Transaksi</label>
                    <input type="date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-[#00809D] focus:border-[#00809D] block w-full p-2.5" id="edit-tanggal" name="tanggal" required>
                </div>

                <hr>
                <label class="block mb-2 text-sm font-medium text-gray-900 text-sky-800">Daftar Gejala (Ceklis jika = 1)</label>
                
                <div class="grid grid-cols-2 md:grid-cols-3 gap-x-4 gap-y-3">
                    <?php foreach ($gejala_fields as $field) : ?>
                    <div>
                        <div class="flex items-center p-2 rounded hover:bg-sky-50">
                            <input class="w-4 h-4 text-[#00809D] bg-gray-100 border-gray-300 rounded focus:ring-[#00809D] focus:ring-2" type="checkbox" value="1" id="edit-<?= $field; ?>" name="<?= $field; ?>">
                            <label class="w-full ml-2 text-sm font-medium text-gray-700" for="edit-<?= $field; ?>">
                                <?= ucwords(str_replace('_', ' ', $field)); ?>
                            </label>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <hr>
                <label class="block mb-2 text-sm font-medium text-gray-900 text-green-800">Daftar Sparepart (Ceklis jika = 1)</label>
                
                <div class="grid grid-cols-2 md:grid-cols-3 gap-x-4 gap-y-3">
                    <?php foreach ($sparepart_fields as $field) : ?>
                    <div>
                        <div class="flex items-center p-2 rounded hover:bg-green-50">
                            <input class="w-4 h-4 text-[#FF7601] bg-gray-100 border-gray-300 rounded focus:ring-[#FF7601] focus:ring-2" type="checkbox" value="1" id="edit-<?= $field; ?>" name="<?= $field; ?>">
                            <label class="w-full ml-2 text-sm font-medium text-gray-700" for="edit-<?= $field; ?>">
                                <?= ucwords(str_replace('_', ' ', $field)); ?>
                            </label>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

            </div>
            
            <div class="flex items-center p-6 space-x-2 border-t border-gray-200 rounded-b">
                <button type="submit" class="text-white bg-[#FF7601] hover:bg-[#F3A26D] focus:ring-4 focus:outline-none focus:ring-[#FCECDD] font-medium rounded-lg text-sm px-6 py-2.5 text-center transition-all shadow-sm">
                    Simpan Data
                </button>
                <button type="button" class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10" data-modal-hide="modalTambah">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<div id="modalImport" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-60 hidden">
    <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-lg">
        <div class="flex items-start justify-between p-5 border-b rounded-t">
            <h3 class="text-xl font-bold text-[#00809D]">
                Import Dataset dari CSV
            </h3>
            <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" data-modal-hide="modalImport">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </button>
        </div>
        
        <form action="<?= base_url('/dataset/upload'); ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field(); ?>
            <div class="p-6 space-y-4">
                <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded-lg" role="alert">
                    <div class="flex">
                        <div class="py-1"><svg class="w-6 h-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z" /></svg></div>
                        <div>
                            <p class="font-bold">Perhatian!</p>
                            <p>Mengimpor data baru akan <strong class="uppercase">Menambahkan</strong> data ke yang sudah ada.</p>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="dataset_csv" class="block mb-2 text-sm font-medium text-gray-900">Pilih File (.csv)</label>
                    <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none file:bg-gray-100 file:border-0 file:py-3 file:px-4 file:mr-4 file:font-semibold file:text-[#00809D] hover:file:bg-[#FCECDD]" 
                        type="file" id="dataset_csv" name="dataset_csv" 
                        accept=".csv, text/csv, application/csv" required>
                </div>
                <p class="text-xs text-gray-500">Gunakan file CSV (.csv) dengan delimiter titik-koma (;) dan format tanggal YYYY-MM-DD.</p>
            </div>
            
            <div class="flex items-center p-6 space-x-2 border-t border-gray-200 rounded-b">
                <button type="submit" class="text-white bg-[#FF7601] hover:bg-[#F3A26D] focus:ring-4 focus:outline-none focus:ring-[#FCECDD] font-medium rounded-lg text-sm px-6 py-2.5 text-center transition-all shadow-sm">
                    Upload dan Tambah Data
                </button>
                <button type="button" class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10" data-modal-hide="modalImport">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        
        // --- 1. Logika Buka/Tutup Modal ---
        
        const modalToggleButtons = document.querySelectorAll('[data-modal-toggle]');
        modalToggleButtons.forEach(button => {
            button.addEventListener('click', function () {
                const targetModalId = this.getAttribute('data-modal-toggle');
                const targetModal = document.getElementById(targetModalId);
                if (targetModal) {
                    targetModal.classList.remove('hidden');
                }
            });
        });

        const modalHideButtons = document.querySelectorAll('[data-modal-hide]');
        modalHideButtons.forEach(button => {
            button.addEventListener('click', function () {
                const targetModalId = this.getAttribute('data-modal-hide');
                const targetModal = document.getElementById(targetModalId);
                if (targetModal) {
                    targetModal.classList.add('hidden');
                }
            });
        });

        document.querySelectorAll('.fixed.inset-0.z-50').forEach(modal => {
            modal.addEventListener('click', function(event) {
                if (event.target === this) {
                    this.classList.add('hidden');
                }
            });
        });


        // --- 2. Logika Form Tambah / Edit ---
        
        const fields = <?= json_encode($field_names); ?>;
        const modalTambah = document.getElementById('modalTambah');
        const modalLabel = document.getElementById('modalTambahLabel');
        const form = document.getElementById('form-dataset');
        const idInput = document.getElementById('edit-id');
        const tanggalInput = document.getElementById('edit-tanggal');

        // Fungsi untuk membersihkan form (Mode Tambah)
        function clearForm() {
            modalLabel.innerText = 'Form Data Sparepart Baru';
            form.action = "<?= base_url('/dataset/save'); ?>"; 
            idInput.value = '';
            tanggalInput.value = '';
            
            fields.forEach(field => {
                const checkbox = document.getElementById('edit-' + field);
                if(checkbox) checkbox.checked = false;
            });
        }

        // Fungsi untuk mengisi form (Mode Edit)
        function populateForm(button) {
            modalLabel.innerText = 'Edit Data Transaksi';
            form.action = "<?= base_url('/dataset/save'); ?>"; 
            idInput.value = button.getAttribute('data-id');
            tanggalInput.value = button.getAttribute('data-tanggal');

            // [PERBAIKAN BUG FUNGSI]
            // Menggunakan getAttribute() karena .dataset tidak
            // mendukung nama dengan underscore (garis bawah)
            fields.forEach(field => {
                // Gunakan getAttribute untuk mengambil data-nama_field
                const value = button.getAttribute('data-' + field);
                const checkbox = document.getElementById('edit-' + field);
                if(checkbox) checkbox.checked = (value == 1);
            });
        }
        
        // Pasang listener ke tombol "Tambah Data"
        const btnTambahBaru = document.getElementById('btnTambahBaru');
        if (btnTambahBaru) {
            btnTambahBaru.addEventListener('click', clearForm);
        }

        // Pasang listener ke semua tombol "Edit"
        const editButtons = document.querySelectorAll('.btn-edit');
        editButtons.forEach(button => {
            button.addEventListener('click', function () {
                populateForm(this);
            });
        });
    });
</script>

<?= $this->endSection(); ?>