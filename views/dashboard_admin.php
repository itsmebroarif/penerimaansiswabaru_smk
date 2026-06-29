<?php
/**
 * Admin Dashboard View
 */
require_once __DIR__ . '/layout/header.php';

// Prepare data for Chart.js
$labels = [];
$counts = [];
$colors = [
    'RPL' => '#6366f1', // Indigo
    'TKJ' => '#0ea5e9', // Sky
    'DKV' => '#ec4899', // Pink
    'MM'  => '#f59e0b'  // Amber
];
$chartColors = [];

foreach ($majorDistribution as $dist) {
    $labels[] = $dist['code'];
    $counts[] = $dist['count'];
    $chartColors[] = $colors[$dist['code']] ?? '#8b5cf6';
}
?>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="space-y-8">
    
    <!-- Header Page Title -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Dashboard Rekap Admin</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Mengelola data pendaftaran siswa baru dan memantau hasil rekomendasi jurusan (SAW).</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <!-- Add via Wizard Button -->
            <a href="index.php?page=wizard" class="inline-flex items-center justify-center px-5 py-2.5 bg-gradient-to-r from-indigo-500 to-violet-600 hover:from-indigo-600 hover:to-violet-700 text-white rounded-xl text-sm font-semibold shadow-lg shadow-indigo-500/20 focus:outline-none transition transform active:scale-95">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Tambah Siswa via Wizard
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    <?php if ($success): ?>
        <div class="bg-emerald-50 dark:bg-emerald-950/30 border-l-4 border-emerald-500 p-4 rounded-xl shadow-sm text-emerald-850 dark:text-emerald-450 text-sm">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span><?php echo htmlspecialchars($success); ?></span>
            </div>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="bg-rose-50 dark:bg-rose-950/30 border-l-4 border-rose-500 p-4 rounded-xl shadow-sm text-rose-850 dark:text-rose-450 text-sm">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-rose-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        </div>
    <?php endif; ?>

    <!-- Overview Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <!-- Total Students -->
        <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm flex items-center space-x-4 transition-all duration-300">
            <div class="p-3 bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Total Calon Siswa</p>
                <h4 class="text-2xl font-extrabold text-slate-850 dark:text-white mt-1"><?php echo $stats['total_students']; ?></h4>
            </div>
        </div>
        <!-- Male Students -->
        <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm flex items-center space-x-4 transition-all duration-300">
            <div class="p-3 bg-sky-50 dark:bg-sky-950/40 text-sky-600 dark:text-sky-400 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Laki-laki</p>
                <h4 class="text-2xl font-extrabold text-slate-850 dark:text-white mt-1"><?php echo $stats['male_students']; ?></h4>
            </div>
        </div>
        <!-- Female Students -->
        <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm flex items-center space-x-4 transition-all duration-300">
            <div class="p-3 bg-pink-50 dark:bg-pink-950/40 text-pink-600 dark:text-pink-400 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Perempuan</p>
                <h4 class="text-2xl font-extrabold text-slate-850 dark:text-white mt-1"><?php echo $stats['female_students']; ?></h4>
            </div>
        </div>
        <!-- Total Majors -->
        <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm flex items-center space-x-4 transition-all duration-300">
            <div class="p-3 bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Total Jurusan</p>
                <h4 class="text-2xl font-extrabold text-slate-850 dark:text-white mt-1"><?php echo $stats['total_majors']; ?></h4>
            </div>
        </div>
    </div>

    <!-- Graphics and Spreadsheet Import grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Chart.js distribution panel (Left 2 cols on lg) -->
        <div class="lg:col-span-2 bg-white dark:bg-slate-800 p-6 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm transition-all duration-300">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white border-b border-slate-100 dark:border-slate-700 pb-4 mb-4">
                Sebaran Hasil Rekomendasi Jurusan
            </h3>
            <div class="h-64 flex items-center justify-center relative">
                <?php if ($stats['total_students'] == 0): ?>
                    <span class="text-sm text-slate-400">Belum ada data siswa untuk divisualisasikan.</span>
                <?php else: ?>
                    <canvas id="majorChart" class="max-h-full"></canvas>
                <?php endif; ?>
            </div>
        </div>

        <!-- Import CSV Panel (Right 1 col on lg) -->
        <div class="bg-white dark:bg-slate-800 p-6 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm transition-all duration-300">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white border-b border-slate-100 dark:border-slate-700 pb-4 mb-4">
                Import Spreadsheet
            </h3>
            
            <form action="index.php?page=import" method="POST" enctype="multipart/form-data" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Upload File (.csv)</label>
                    <div class="border-2 border-dashed border-slate-350 dark:border-slate-700 hover:border-indigo-500 rounded-2xl p-4 transition-all duration-150 flex flex-col items-center justify-center text-center cursor-pointer relative" id="drop-zone">
                        <input type="file" name="csv_file" id="csv-file-input" accept=".csv" required class="absolute inset-0 opacity-0 cursor-pointer">
                        <svg class="w-8 h-8 text-indigo-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        <span class="text-xs font-bold text-slate-700 dark:text-slate-300" id="file-name-text">Pilih File CSV</span>
                        <span class="text-[10px] text-slate-400 mt-1">Seret & taruh file di sini</span>
                    </div>
                </div>
                
                <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-xl shadow text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 focus:outline-none transition transform active:scale-95">
                    Proses Import & SAW
                </button>
            </form>

            <div class="mt-4 bg-slate-50 dark:bg-slate-900/40 p-4 rounded-xl border border-slate-200 dark:border-slate-700 text-xs text-slate-500 leading-relaxed">
                <span class="font-bold text-slate-700 dark:text-slate-300 block mb-1">Panduan CSV:</span>
                <p class="mb-2">Struktur Kolom Header:</p>
                <div class="bg-white dark:bg-slate-800 p-2 rounded border border-slate-200 dark:border-slate-700 text-[10px] select-all font-mono overflow-x-auto whitespace-nowrap">
                    No,Nama Siswa,Gender,Tanggal Lahir,C1_MTK,C2_IPA,C3_Seni,C4_Inggris,C5_Koding,C6_Hardware,C7_Desain,C8_Media
                </div>
                <p class="mt-2 text-[10px] text-slate-400">* Sistem cerdas secara otomatis mendukung CSV 10 kolom tanpa Gender dan Tanggal Lahir (akan diisi nilai default).</p>
            </div>
        </div>
    </div>

    <!-- Responsive Data Table -->
    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden transition-all duration-300">
        <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center flex-wrap gap-4">
            <div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Rekapitulasi Hasil Pendaftaran</h3>
                <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Daftar calon siswa yang dievaluasi beserta keputusan rekomendasi SAW.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-900/50 text-slate-450 dark:text-slate-400 text-xs font-bold uppercase tracking-wider border-b border-slate-250 dark:border-slate-700/80">
                        <!-- Desktop View Columns -->
                        <th class="py-4 px-6 hidden md:table-cell">No. Reg</th>
                        <th class="py-4 px-6">Nama Siswa</th>
                        <th class="py-4 px-6 hidden sm:table-cell">Gender</th>
                        <th class="py-4 px-6 hidden lg:table-cell">Tgl Lahir</th>
                        
                        <!-- Desktop Criteria Column details -->
                        <th class="py-4 px-2 hidden lg:table-cell text-center font-semibold">C1</th>
                        <th class="py-4 px-2 hidden lg:table-cell text-center font-semibold">C2</th>
                        <th class="py-4 px-2 hidden lg:table-cell text-center font-semibold">C3</th>
                        <th class="py-4 px-2 hidden lg:table-cell text-center font-semibold">C4</th>
                        <th class="py-4 px-2 hidden lg:table-cell text-center font-semibold">C5</th>
                        <th class="py-4 px-2 hidden lg:table-cell text-center font-semibold">C6</th>
                        <th class="py-4 px-2 hidden lg:table-cell text-center font-semibold">C7</th>
                        <th class="py-4 px-2 hidden lg:table-cell text-center font-semibold">C8</th>
                        
                        <th class="py-4 px-6 text-center">Rekomendasi</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/85">
                    <?php if (empty($students)): ?>
                        <tr>
                            <td colspan="15" class="py-8 px-6 text-center text-slate-400 dark:text-slate-500">
                                Belum ada data calon siswa terdaftar.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($students as $student): ?>
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition-all duration-150">
                                <!-- No Reg -->
                                <td class="py-4 px-6 font-semibold text-slate-500 dark:text-slate-400 hidden md:table-cell">
                                    <?php echo htmlspecialchars($student['registration_number']); ?>
                                </td>
                                <!-- Name -->
                                <td class="py-4 px-6 font-bold text-slate-900 dark:text-white">
                                    <?php echo htmlspecialchars($student['name']); ?>
                                    <!-- Mobile mini indicators -->
                                    <div class="block sm:hidden text-[10px] text-slate-450 dark:text-slate-500 font-medium mt-0.5">
                                        <?php echo htmlspecialchars($student['registration_number']); ?> | <?php echo htmlspecialchars($student['gender']); ?>
                                    </div>
                                </td>
                                <!-- Gender -->
                                <td class="py-4 px-6 text-slate-650 dark:text-slate-300 hidden sm:table-cell">
                                    <?php echo htmlspecialchars($student['gender']); ?>
                                </td>
                                <!-- Birth Date -->
                                <td class="py-4 px-6 text-slate-500 dark:text-slate-400 hidden lg:table-cell">
                                    <?php echo date("d-m-Y", strtotime($student['birth_date'])); ?>
                                </td>
                                
                                <!-- Scores (Desktop details) -->
                                <td class="py-4 px-2 hidden lg:table-cell text-center font-medium"><?php echo intval($student['c1_score'] ?? 0); ?></td>
                                <td class="py-4 px-2 hidden lg:table-cell text-center font-medium"><?php echo intval($student['c2_score'] ?? 0); ?></td>
                                <td class="py-4 px-2 hidden lg:table-cell text-center font-medium"><?php echo intval($student['c3_score'] ?? 0); ?></td>
                                <td class="py-4 px-2 hidden lg:table-cell text-center font-medium"><?php echo intval($student['c4_score'] ?? 0); ?></td>
                                <td class="py-4 px-2 hidden lg:table-cell text-center font-medium"><?php echo intval($student['c5_score'] ?? 0); ?></td>
                                <td class="py-4 px-2 hidden lg:table-cell text-center font-medium"><?php echo intval($student['c6_score'] ?? 0); ?></td>
                                <td class="py-4 px-2 hidden lg:table-cell text-center font-medium"><?php echo intval($student['c7_score'] ?? 0); ?></td>
                                <td class="py-4 px-2 hidden lg:table-cell text-center font-medium"><?php echo intval($student['c8_score'] ?? 0); ?></td>
                                
                                <!-- Recommended Major -->
                                <td class="py-4 px-6 text-center">
                                    <?php if ($student['recommended_major_code']): ?>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold bg-indigo-100 text-indigo-800 dark:bg-indigo-950/30 dark:text-indigo-400">
                                            <?php echo htmlspecialchars($student['recommended_major_code']); ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 dark:bg-amber-950/30 dark:text-amber-400">
                                            Wizard Belum Diisi
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <!-- Action (Modal trigger) -->
                                <td class="py-4 px-6 text-right">
                                    <?php if ($student['recommended_major_code']): ?>
                                        <button onclick="openDetailModal(this)" data-student='<?php echo json_encode($student); ?>'
                                                class="px-3.5 py-1.5 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-650 text-slate-800 dark:text-slate-100 rounded-lg text-xs font-bold transition shadow-sm">
                                            Detail
                                        </button>
                                    <?php else: ?>
                                        <span class="text-xs text-slate-400">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Controls -->
        <?php if ($totalPages > 1): ?>
            <div class="px-6 py-4 bg-slate-50 dark:bg-slate-900/50 border-t border-slate-150 dark:border-slate-700/80 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-xs text-slate-500 dark:text-slate-400">
                    Menampilkan <span class="font-semibold text-slate-700 dark:text-slate-200"><?php echo $offset + 1; ?></span> 
                    sampai <span class="font-semibold text-slate-700 dark:text-slate-200"><?php echo min($offset + $limit, $stats['total_students']); ?></span> 
                    dari <span class="font-semibold text-slate-700 dark:text-slate-200"><?php echo $stats['total_students']; ?></span> calon siswa
                </div>
                
                <nav class="flex items-center space-x-1" aria-label="Pagination">
                    <!-- Previous Button -->
                    <?php if ($currentPage > 1): ?>
                        <a href="index.php?page=dashboard&p=<?php echo $currentPage - 1; ?>" class="px-3 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 rounded-xl text-xs font-semibold shadow-sm transition">
                            Sebelumnya
                        </a>
                    <?php else: ?>
                        <button disabled class="px-3 py-2 bg-slate-100 dark:bg-slate-850 border border-slate-250 dark:border-slate-750 text-slate-450 dark:text-slate-500 rounded-xl text-xs font-semibold cursor-not-allowed">
                            Sebelumnya
                        </button>
                    <?php endif; ?>

                    <!-- Page Numbers -->
                    <?php for ($i = 1; $i <= $totalPages; $i++): 
                        $isActive = ($i == $currentPage);
                    ?>
                        <a href="index.php?page=dashboard&p=<?php echo $i; ?>" class="w-8 h-8 flex items-center justify-center rounded-xl text-xs font-semibold transition <?php echo $isActive ? 'bg-indigo-600 text-white shadow-md' : 'bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-250 shadow-sm'; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>

                    <!-- Next Button -->
                    <?php if ($currentPage < $totalPages): ?>
                        <a href="index.php?page=dashboard&p=<?php echo $currentPage + 1; ?>" class="px-3 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 rounded-xl text-xs font-semibold shadow-sm transition">
                            Selanjutnya
                        </a>
                    <?php else: ?>
                        <button disabled class="px-3 py-2 bg-slate-100 dark:bg-slate-850 border border-slate-250 dark:border-slate-750 text-slate-450 dark:text-slate-500 rounded-xl text-xs font-semibold cursor-not-allowed">
                            Selanjutnya
                        </button>
                    <?php endif; ?>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- STUDENT DETAIL MODAL POPUP -->
<div id="detail-modal" class="fixed inset-0 z-50 hidden overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-all duration-300">
    <div class="bg-white dark:bg-slate-800 rounded-3xl max-w-2xl w-full border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden transition-all transform scale-95 duration-300">
        
        <!-- Header -->
        <div class="px-6 py-5 bg-slate-50 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Profil & Hasil SAW Lengkap</h3>
                <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5" id="modal-reg-num"></p>
            </div>
            <button onclick="closeDetailModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="p-6 space-y-6 max-h-[70vh] overflow-y-auto">
            <!-- Biodata Section -->
            <div class="grid grid-cols-2 gap-4 bg-slate-50 dark:bg-slate-900/40 p-4 rounded-2xl border border-slate-200 dark:border-slate-700">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Lengkap</span>
                    <p class="font-bold text-slate-950 dark:text-white mt-0.5" id="modal-name"></p>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jenis Kelamin</span>
                    <p class="font-semibold text-slate-800 dark:text-slate-200 mt-0.5" id="modal-gender"></p>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal Lahir</span>
                    <p class="font-semibold text-slate-800 dark:text-slate-200 mt-0.5" id="modal-birth-date"></p>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Rekomendasi Jurusan</span>
                    <p class="font-bold text-indigo-600 dark:text-indigo-400 mt-0.5" id="modal-major"></p>
                </div>
            </div>

            <!-- Scores details (C1-C8 Grid) -->
            <div>
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Nilai Kriteria Kuesioner (C1 - C8)</h4>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <?php foreach (['c1'=>'MTK', 'c2'=>'IPA', 'c3'=>'Seni', 'c4'=>'Inggris', 'c5'=>'Koding', 'c6'=>'Hardware', 'c7'=>'Desain', 'c8'=>'Media'] as $cKey => $cLabel): ?>
                        <div class="bg-white dark:bg-slate-750 p-3 rounded-xl border border-slate-150 dark:border-slate-700 text-center">
                            <span class="text-xs font-bold text-slate-400 block"><?php echo $cLabel; ?></span>
                            <span class="text-lg font-black text-slate-850 dark:text-white block mt-1" id="modal-score-<?php echo $cKey; ?>"></span>
                            <div class="w-full bg-slate-100 dark:bg-slate-850 h-1.5 rounded-full overflow-hidden mt-2">
                                <div class="bg-indigo-500 h-full rounded-full" id="modal-bar-<?php echo $cKey; ?>" style="width: 0%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Preference rankings -->
            <div>
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Nilai Preferensi Metode SAW</h4>
                <div class="space-y-3">
                    <?php foreach (['rpl'=>'RPL - Rekayasa Perangkat Lunak', 'tkj'=>'TKJ - Teknik Komputer & Jaringan', 'dkv'=>'DKV - Desain Komunikasi Visual', 'mm'=>'MM - Multimedia'] as $pKey => $pLabel): ?>
                        <div>
                            <div class="flex justify-between items-center text-xs mb-1">
                                <span class="font-semibold text-slate-700 dark:text-slate-300"><?php echo $pLabel; ?></span>
                                <span class="font-bold text-indigo-650 dark:text-indigo-400" id="modal-pref-val-<?php echo $pKey; ?>"></span>
                            </div>
                            <div class="w-full bg-slate-100 dark:bg-slate-900 h-2.5 rounded-full overflow-hidden">
                                <div class="bg-gradient-to-r from-indigo-500 to-violet-600 h-full rounded-full transition-all duration-300" id="modal-pref-bar-<?php echo $pKey; ?>" style="width: 0%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 bg-slate-50 dark:bg-slate-900 border-t border-slate-200 dark:border-slate-700 flex justify-end">
            <button onclick="closeDetailModal()" class="px-5 py-2.5 bg-slate-250 hover:bg-slate-300 dark:bg-slate-750 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-100 rounded-xl text-sm font-semibold transition active:scale-95">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    // CSV Drag and Drop styling
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('csv-file-input');
    const fileNameText = document.getElementById('file-name-text');

    if (fileInput) {
        fileInput.addEventListener('change', function() {
            if (this.files && this.files.length > 0) {
                fileNameText.innerText = this.files[0].name;
                dropZone.classList.add('border-indigo-500', 'bg-indigo-50/20', 'dark:bg-indigo-950/10');
            } else {
                fileNameText.innerText = "Pilih File CSV";
                dropZone.classList.remove('border-indigo-500', 'bg-indigo-50/20', 'dark:bg-indigo-950/10');
            }
        });
    }

    // Modal Operations
    function openDetailModal(button) {
        const student = JSON.parse(button.getAttribute('data-student'));
        
        // Fill text elements
        document.getElementById('modal-name').innerText = student.name;
        document.getElementById('modal-reg-num').innerText = student.registration_number;
        document.getElementById('modal-gender').innerText = student.gender;
        
        // Formatting DOB
        const dateObj = new Date(student.birth_date);
        const options = { day: '2-digit', month: 'short', year: 'numeric' };
        document.getElementById('modal-birth-date').innerText = dateObj.toLocaleDateString('id-ID', options);
        
        document.getElementById('modal-major').innerText = student.recommended_major_name + ' (' + student.recommended_major_code + ')';

        // Fill C1-C8 scores
        document.getElementById('modal-score-c1').innerText = parseInt(student.c1_score || 0);
        document.getElementById('modal-score-c2').innerText = parseInt(student.c2_score || 0);
        document.getElementById('modal-score-c3').innerText = parseInt(student.c3_score || 0);
        document.getElementById('modal-score-c4').innerText = parseInt(student.c4_score || 0);
        document.getElementById('modal-score-c5').innerText = parseInt(student.c5_score || 0);
        document.getElementById('modal-score-c6').innerText = parseInt(student.c6_score || 0);
        document.getElementById('modal-score-c7').innerText = parseInt(student.c7_score || 0);
        document.getElementById('modal-score-c8').innerText = parseInt(student.c8_score || 0);

        // Update score bars
        document.getElementById('modal-bar-c1').style.width = (student.c1_score || 0) + '%';
        document.getElementById('modal-bar-c2').style.width = (student.c2_score || 0) + '%';
        document.getElementById('modal-bar-c3').style.width = (student.c3_score || 0) + '%';
        document.getElementById('modal-bar-c4').style.width = (student.c4_score || 0) + '%';
        document.getElementById('modal-bar-c5').style.width = (student.c5_score || 0) + '%';
        document.getElementById('modal-bar-c6').style.width = (student.c6_score || 0) + '%';
        document.getElementById('modal-bar-c7').style.width = (student.c7_score || 0) + '%';
        document.getElementById('modal-bar-c8').style.width = (student.c8_score || 0) + '%';

        // Fill SAW Preference numbers
        const rplPref = parseFloat(student.rpl_preference || 0);
        const tkjPref = parseFloat(student.tkj_preference || 0);
        const dkvPref = parseFloat(student.dkv_preference || 0);
        const mmPref  = parseFloat(student.mm_preference || 0);

        document.getElementById('modal-pref-val-rpl').innerText = 'V = ' + rplPref.toFixed(4);
        document.getElementById('modal-pref-val-tkj').innerText = 'V = ' + tkjPref.toFixed(4);
        document.getElementById('modal-pref-val-dkv').innerText = 'V = ' + dkvPref.toFixed(4);
        document.getElementById('modal-pref-val-mm').innerText  = 'V = ' + mmPref.toFixed(4);

        // Update preference bars
        document.getElementById('modal-pref-bar-rpl').style.width = (rplPref * 100) + '%';
        document.getElementById('modal-pref-bar-tkj').style.width = (tkjPref * 100) + '%';
        document.getElementById('modal-pref-bar-dkv').style.width = (dkvPref * 100) + '%';
        document.getElementById('modal-pref-bar-mm').style.width  = (mmPref * 100) + '%';

        // Show Modal
        const modal = document.getElementById('detail-modal');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.querySelector('.max-w-2xl').classList.remove('scale-95');
            modal.querySelector('.max-w-2xl').classList.add('scale-100');
        }, 50);
    }

    function closeDetailModal() {
        const modal = document.getElementById('detail-modal');
        modal.querySelector('.max-w-2xl').classList.remove('scale-100');
        modal.querySelector('.max-w-2xl').classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 200);
    }

    // Chart.js render & responsive theme adjustment
    <?php if ($stats['total_students'] > 0): ?>
    const ctx = document.getElementById('majorChart');
    
    // Theme configurations
    const getChartThemeColors = () => {
        const isDark = document.documentElement.classList.contains('dark');
        return {
            text: isDark ? '#f1f5f9' : '#334155', // Slate 100 vs 700
            grid: isDark ? '#475569' : '#cbd5e1'  // Slate 600 vs 300
        };
    };

    let themeColors = getChartThemeColors();

    const chartConfig = {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [{
                data: <?php echo json_encode($counts); ?>,
                backgroundColor: <?php echo json_encode($chartColors); ?>,
                borderWidth: 0,
                hoverOffset: 12
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        color: themeColors.text,
                        font: {
                            family: 'Outfit',
                            size: 13,
                            weight: '500'
                        },
                        padding: 18
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            if (label) {
                                label += ': ';
                            }
                            label += context.raw + ' siswa';
                            return label;
                        }
                    }
                }
            },
            cutout: '65%'
        }
    };

    let myChart = new Chart(ctx, chartConfig);

    // Watch for theme-changed event and refresh colors
    window.addEventListener('theme-changed', function() {
        const freshColors = getChartThemeColors();
        myChart.options.plugins.legend.labels.color = freshColors.text;
        myChart.update();
    });
    <?php endif; ?>
</script>

<?php
require_once __DIR__ . '/layout/footer.php';
?>
