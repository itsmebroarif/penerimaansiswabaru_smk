<?php
/**
 * Student Dashboard View - Displays final recommendation scores, preferences, and progress bars.
 */
require_once __DIR__ . '/layout/header.php';

// Prepare variables from $student row
$recCode = $student['recommended_major_code'];
$recName = $student['recommended_major_name'];
$regNum = $student['registration_number'];
$name = $student['name'];
$gender = $student['gender'];
$birthDate = date("d-M-Y", strtotime($student['birth_date']));

// Raw scores
$cScores = [
    'c1' => ['name' => 'Matematika & Logika (C1)', 'val' => floatval($student['c1_score'] ?? 0)],
    'c2' => ['name' => 'Sains & IPA (C2)', 'val' => floatval($student['c2_score'] ?? 0)],
    'c3' => ['name' => 'Kesenian & Estetika (C3)', 'val' => floatval($student['c3_score'] ?? 0)],
    'c4' => ['name' => 'Bahasa Inggris & Asing (C4)', 'val' => floatval($student['c4_score'] ?? 0)],
    'c5' => ['name' => 'Logika Pemrograman / Coding (C5)', 'val' => floatval($student['c5_score'] ?? 0)],
    'c6' => ['name' => 'Perangkat Keras & Hardware (C6)', 'val' => floatval($student['c6_score'] ?? 0)],
    'c7' => ['name' => 'Desain Grafis (C7)', 'val' => floatval($student['c7_score'] ?? 0)],
    'c8' => ['name' => 'Produksi Media & Video (C8)', 'val' => floatval($student['c8_score'] ?? 0)]
];

// Preference values from SAW calculation
$preferences = [
    'RPL' => ['name' => 'Rekayasa Perangkat Lunak (RPL)', 'val' => floatval($student['rpl_preference'] ?? 0)],
    'TKJ' => ['name' => 'Teknik Komputer & Jaringan (TKJ)', 'val' => floatval($student['tkj_preference'] ?? 0)],
    'DKV' => ['name' => 'Desain Komunikasi Visual (DKV)', 'val' => floatval($student['dkv_preference'] ?? 0)],
    'MM'  => ['name' => 'Multimedia (MM)', 'val' => floatval($student['mm_preference'] ?? 0)]
];

// Sort preferences to display ranking
uasort($preferences, function($a, $b) {
    return $b['val'] <=> $a['val'];
});
?>

<div class="space-y-8 animate-fade-in">
    <!-- Welcome Header Card -->
    <div class="bg-gradient-to-r from-indigo-600 via-violet-600 to-indigo-700 text-white rounded-3xl p-6 sm:p-8 shadow-xl relative overflow-hidden">
        <!-- Decorative SVG Pattern -->
        <div class="absolute right-0 top-0 opacity-10 transform translate-x-12 -translate-y-12">
            <svg width="400" height="400" viewBox="0 0 100 100" fill="currentColor">
                <circle cx="50" cy="50" r="40" />
            </svg>
        </div>
        
        <div class="relative z-10 space-y-4">
            <div class="inline-block bg-white/20 backdrop-blur-md px-3 py-1 rounded-full text-xs font-semibold tracking-wider uppercase">
                Status Kelulusan Rekomendasi
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Selamat Datang, <?php echo htmlspecialchars($name); ?>!</h1>
            <p class="text-indigo-100 max-w-xl text-sm sm:text-base">
                Evaluasi minat mandiri Anda telah selesai dihitung oleh sistem. Rekomendasi jurusan SMK Anda siap dilihat di bawah ini.
            </p>
            
            <div class="pt-4 flex flex-wrap gap-4 border-t border-white/20 text-xs sm:text-sm">
                <div>No. Registrasi: <span class="font-bold"><?php echo htmlspecialchars($regNum); ?></span></div>
                <div class="hidden sm:block text-white/40">|</div>
                <div>Gender: <span class="font-bold"><?php echo htmlspecialchars($gender); ?></span></div>
                <div class="hidden sm:block text-white/40">|</div>
                <div>Tanggal Lahir: <span class="font-bold"><?php echo htmlspecialchars($birthDate); ?></span></div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recommended Major Banner (Left 2 cols on lg) -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Recommendation Badge Card -->
            <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 sm:p-8 shadow-xl border border-slate-200 dark:border-slate-700 relative overflow-hidden transition-all duration-300">
                <div class="absolute top-0 right-0 w-24 h-24 bg-indigo-500/10 dark:bg-indigo-500/5 rounded-bl-full flex items-center justify-center">
                    <svg class="w-8 h-8 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                </div>
                
                <h3 class="text-sm font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Rekomendasi Utama Jurusan</h3>
                
                <!-- Major highlight -->
                <div class="mt-4 flex items-center space-x-4">
                    <div class="bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 font-extrabold text-3xl sm:text-5xl px-5 py-3 rounded-2xl">
                        <?php echo htmlspecialchars($recCode); ?>
                    </div>
                    <div>
                        <h4 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white"><?php echo htmlspecialchars($recName); ?></h4>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/30 dark:text-emerald-400 mt-1">
                            Akurasi SAW Tertinggi
                        </span>
                    </div>
                </div>

                <!-- Descriptive text based on recommended major -->
                <div class="mt-6 text-sm text-slate-600 dark:text-slate-300 leading-relaxed border-t border-slate-100 dark:border-slate-700 pt-6">
                    <p class="font-medium text-slate-800 dark:text-slate-200 mb-2">Mengapa Anda direkomendasikan jurusan ini?</p>
                    <?php if ($recCode === 'RPL'): ?>
                        Berdasarkan hasil kuesioner, Anda memiliki kecenderungan logika berpikir matematis yang sangat kuat serta minat yang mendalam pada pemrograman perangkat lunak, coding, dan pemecahan masalah algoritma komputer. Jurusan RPL akan melatih Anda menjadi web developer, software engineer, atau data scientist masa depan.
                    <?php elseif ($recCode === 'TKJ'): ?>
                        Hasil analisis menunjukkan Anda memiliki keahlian dan minat tinggi pada perakitan perangkat keras komputer, konfigurasi infrastruktur jaringan (hardware), sistem operasi, serta administrasi server. Jurusan TKJ akan melatih Anda menjadi network engineer, administrator server, dan IT network security consultant.
                    <?php elseif ($recCode === 'DKV'): ?>
                        Evaluasi minat Anda menunjukkan skor estetika kesenian yang tinggi dan ketertarikan kuat dalam elemen komunikasi visual, desain grafis, ilustrasi, layout, dan branding produk. Jurusan DKV sangat cocok melatih keahlian visual Anda untuk karir sebagai Graphic Designer, UI/UX Designer, atau Illustrator.
                    <?php else: ?>
                        Hasil kuesioner menunjukkan kelebihan Anda di bidang produksi media audio-visual, pengeditan video, animasi 2D/3D, dan penyiaran (broadcasting). Jurusan Multimedia akan melatih potensi kreatif Anda untuk menjadi Content Creator profesional, Video Editor, Animator, atau Broadcasting specialist.
                    <?php endif; ?>
                </div>

                <div class="mt-8 flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4">
                    <a href="index.php?page=wizard" class="inline-flex items-center justify-center px-6 py-3 border border-slate-300 dark:border-slate-700 rounded-xl text-sm font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-850 hover:bg-slate-100 dark:hover:bg-slate-700 focus:outline-none transition-all duration-150 transform active:scale-95">
                        Evaluasi Ulang Minat
                    </a>
                </div>
            </div>

            <!-- Criteria Scores Breakdown -->
            <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 sm:p-8 shadow-xl border border-slate-200 dark:border-slate-700 transition-all duration-300">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white border-b border-slate-100 dark:border-slate-700 pb-4 mb-6">
                    Rincian Nilai Kriteria Evaluasi (C1-C8)
                </h3>
                
                <div class="space-y-6">
                    <?php foreach ($cScores as $cId => $cData): ?>
                        <div>
                            <div class="flex justify-between items-center text-sm mb-1.5">
                                <span class="font-semibold text-slate-700 dark:text-slate-300"><?php echo htmlspecialchars($cData['name']); ?></span>
                                <span class="font-bold text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-950/40 px-2 py-0.5 rounded text-xs"><?php echo $cData['val']; ?> / 100</span>
                            </div>
                            <!-- Bar -->
                            <div class="w-full bg-slate-100 dark:bg-slate-750 h-3 rounded-full overflow-hidden">
                                <div class="bg-indigo-500 h-full rounded-full transition-all duration-1000" style="width: <?php echo $cData['val']; ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Preference Rankings (Right 1 col on lg) -->
        <div class="space-y-8">
            <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 sm:p-8 shadow-xl border border-slate-200 dark:border-slate-700 transition-all duration-300">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white border-b border-slate-100 dark:border-slate-700 pb-4 mb-6">
                    Hasil Ranking Preferensi SAW
                </h3>
                
                <div class="space-y-6">
                    <?php 
                    $rank = 1;
                    foreach ($preferences as $pCode => $pData): 
                        $isWinner = ($pCode === $recCode);
                    ?>
                        <div class="relative p-4 rounded-2xl border <?php echo $isWinner ? 'border-indigo-500 bg-indigo-50/30 dark:bg-indigo-950/15' : 'border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/20'; ?> transition">
                            
                            <!-- Winner Badge -->
                            <?php if ($isWinner): ?>
                                <span class="absolute -top-2.5 right-3 bg-indigo-600 text-white text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full tracking-wider shadow">
                                    Peringkat 1
                                </span>
                            <?php else: ?>
                                <span class="absolute -top-2.5 right-3 bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-400 text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full tracking-wider">
                                    Peringkat <?php echo $rank; ?>
                                </span>
                            <?php endif; ?>

                            <div class="flex justify-between items-center mb-1">
                                <span class="text-sm font-bold <?php echo $isWinner ? 'text-indigo-600 dark:text-indigo-400' : 'text-slate-700 dark:text-slate-350'; ?>">
                                    <?php echo htmlspecialchars($pCode); ?>
                                </span>
                                <span class="text-xs font-black <?php echo $isWinner ? 'text-indigo-600 dark:text-indigo-400' : 'text-slate-500 dark:text-slate-400'; ?>">
                                    V = <?php echo number_format($pData['val'], 4); ?>
                                </span>
                            </div>
                            
                            <!-- Mini Progress Bar -->
                            <div class="w-full bg-slate-200 dark:bg-slate-750 h-2 rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-1000 <?php echo $isWinner ? 'bg-gradient-to-r from-indigo-500 to-violet-600' : 'bg-slate-400 dark:bg-slate-500'; ?>" 
                                     style="width: <?php echo ($pData['val'] * 100); ?>%;"></div>
                            </div>
                        </div>
                    <?php 
                        $rank++;
                    endforeach; 
                    ?>
                </div>

                <div class="mt-6 bg-slate-50 dark:bg-slate-900/40 border border-slate-200 dark:border-slate-700 p-4 rounded-2xl text-xs text-slate-500 dark:text-slate-400 leading-relaxed space-y-2">
                    <p class="font-semibold text-slate-700 dark:text-slate-300">Catatan Perhitungan:</p>
                    <p>Metode SAW menormalisasi nilai benefit siswa dengan membagi skor perolehan terhadap nilai maksimal 100.</p>
                    <p>Hasil normalisasi kemudian dikalikan dengan bobot ideal kriteria jurusan dan dijumlahkan untuk memperoleh nilai preferensi (V).</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/layout/footer.php';
?>
