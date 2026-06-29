<?php
/**
 * RegistrationController - Handles registration logic, wizard forms, SAW calculations, and CSV imports.
 */
class RegistrationController {
    private $db;
    private $studentModel;

    public function __construct($db) {
        $this->db = $db;
        $this->studentModel = new StudentModel($db);
    }

    /**
     * Show Student Dashboard
     */
    public function studentDashboard() {
        $userId = $_SESSION['user_id'];
        
        // Fetch student details connected to user account
        $student = $this->studentModel->getStudentByUserId($userId);

        if (!$student) {
            // Redirect to wizard to input details if profile does not exist
            header("Location: index.php?page=wizard");
            exit();
        }

        // Show student dashboard view
        require_once __DIR__ . '/../views/dashboard_siswa.php';
    }

    /**
     * Show Admin Dashboard
     */
    public function adminDashboard() {
        // Fetch overall counts
        $stats = $this->studentModel->getStatsOverview();
        
        // Pagination logic
        $limit = 10;
        $currentPage = isset($_GET['p']) ? max(1, intval($_GET['p'])) : 1;
        $offset = ($currentPage - 1) * $limit;
        $totalPages = ceil($stats['total_students'] / $limit);

        // Fetch paginated students for table list
        $students = $this->studentModel->getStudentsPaged($limit, $offset);

        // Fetch major recommendations count for Chart.js
        $majorDistribution = $this->studentModel->getMajorDistribution();

        // Handle success/error messages from session
        $success = isset($_SESSION['success']) ? $_SESSION['success'] : null;
        $error = isset($_SESSION['error']) ? $_SESSION['error'] : null;
        unset($_SESSION['success'], $_SESSION['error']);

        // Show admin dashboard view
        require_once __DIR__ . '/../views/dashboard_admin.php';
    }

    /**
     * Show Majors Management / Breakdown page
     */
    public function majors() {
        $majors = $this->studentModel->getAllMajors();
        $students = $this->studentModel->getAllStudents();

        // Group students by recommended major ID
        $studentsByMajor = [];
        foreach ($majors as $m) {
            $studentsByMajor[$m['id']] = [];
        }
        foreach ($students as $s) {
            if ($s['recommended_major_id'] && isset($studentsByMajor[$s['recommended_major_id']])) {
                $studentsByMajor[$s['recommended_major_id']][] = $s;
            }
        }

        require_once __DIR__ . '/../views/admin_majors.php';
    }

    /**
     * Calculate SAW recommendations based on scores
     */
    public function calculateSAW($scores) {
        // Fetch all majors and their ideal weights
        $majors = $this->studentModel->getAllMajors();

        // Normalize scores: benefit attribute, score / max_score (100)
        $normalized = [];
        foreach (range(1, 8) as $i) {
            $key = 'c' . $i;
            $normalized[$key] = floatval($scores[$key]) / 100.0;
        }

        // Calculate preference values for each major
        $preferences = [];
        foreach ($majors as $major) {
            $pref = 0.0;
            $pref += $normalized['c1'] * floatval($major['c1_weight']);
            $pref += $normalized['c2'] * floatval($major['c2_weight']);
            $pref += $normalized['c3'] * floatval($major['c3_weight']);
            $pref += $normalized['c4'] * floatval($major['c4_weight']);
            $pref += $normalized['c5'] * floatval($major['c5_weight']);
            $pref += $normalized['c6'] * floatval($major['c6_weight']);
            $pref += $normalized['c7'] * floatval($major['c7_weight']);
            $pref += $normalized['c8'] * floatval($major['c8_weight']);

            $preferences[$major['code']] = $pref;
        }

        // Rank preferences from highest to lowest
        $ranked = $preferences;
        arsort($ranked);

        // Best recommended major code
        $bestCode = key($ranked);

        // Get the ID of the best major
        $recommendedMajorId = null;
        foreach ($majors as $major) {
            if ($major['code'] === $bestCode) {
                $recommendedMajorId = $major['id'];
                break;
            }
        }

        return [
            'preferences' => $preferences,
            'recommended_major_id' => $recommendedMajorId,
            'recommended_major_code' => $bestCode
        ];
    }

    /**
     * Dual-way Wizard registration form wizard handler
     */
    public function wizard() {
        $isAdmin = ($_SESSION['role'] === 'admin');
        $student = null;
        
        if (!$isAdmin) {
            // If student, check if they already have data
            $student = $this->studentModel->getStudentByUserId($_SESSION['user_id']);
        }

        // If form submitted
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = isset($_POST['name']) ? trim($_POST['name']) : '';
            $gender = isset($_POST['gender']) ? trim($_POST['gender']) : '';
            $birth_date = isset($_POST['birth_date']) ? trim($_POST['birth_date']) : '';

            // Wizard scores computation (from 80 checkbox answers)
            // Each criteria C1-C8 has 10 questions. If checkbox is checked, it counts as 10 points.
            $scores = [];
            foreach (range(1, 8) as $cNum) {
                $countChecked = 0;
                foreach (range(1, 10) as $qNum) {
                    $postKey = "q_c{$cNum}_{$qNum}";
                    if (isset($_POST[$postKey]) && $_POST[$postKey] == '1') {
                        $countChecked++;
                    }
                }
                $scores['c' . $cNum] = $countChecked * 10;
            }

            if (empty($name) || empty($gender) || empty($birth_date)) {
                $error = "Semua kolom biodata wajib diisi!";
            } else {
                try {
                    // Create or get student profile
                    $studentId = null;
                    if ($isAdmin) {
                        // Admin adds a NEW student (no user login account associated, or NULL user_id)
                        $studentId = $this->studentModel->createStudent($name, $gender, $birth_date, null);
                    } else {
                        // Student editing or creating their own profile
                        if ($student) {
                            $studentId = $student['id'];
                            // Update student name/gender/dob
                            $queryUpdate = "UPDATE students SET name = :name, gender = :gender, birth_date = :birth_date WHERE id = :id";
                            $stmt = $this->db->prepare($queryUpdate);
                            $stmt->execute([
                                ':name' => $name,
                                ':gender' => $gender,
                                ':birth_date' => $birth_date,
                                ':id' => $studentId
                            ]);
                        } else {
                            $studentId = $this->studentModel->createStudent($name, $gender, $birth_date, $_SESSION['user_id']);
                        }
                    }

                    // Calculate SAW recommendations
                    $sawResult = $this->calculateSAW($scores);

                    // Save scores and recommendation
                    $this->studentModel->saveSawScores($studentId, $scores, $sawResult['preferences'], $sawResult['recommended_major_id']);

                    if ($isAdmin) {
                        $_SESSION['success'] = "Data siswa {$name} berhasil ditambahkan melalui Form Wizard!";
                        header("Location: index.php?page=dashboard");
                    } else {
                        header("Location: index.php?page=dashboard");
                    }
                    exit();
                } catch (Exception $e) {
                    $error = "Terjadi kesalahan: " . $e->getMessage();
                }
            }
        }

        // Define the 80 questions (10 per criteria C1-C8)
        $questions = [
            'c1' => [
                'name' => 'Matematika & Logika (C1)',
                'items' => [
                    "Apakah Anda menyukai pelajaran matematika di sekolah?",
                    "Apakah Anda merasa mudah memahami materi tentang angka, rumus, dan kalkulasi?",
                    "Apakah Anda menyukai permainan asah otak seperti Sudoku atau catur?",
                    "Apakah Anda tertarik memecahkan teka-teki logika yang rumit?",
                    "Apakah Anda merasa tertantang untuk menyelesaikan soal-soal hitungan?",
                    "Apakah Anda senang menggunakan penalaran logis dalam menyelesaikan masalah sehari-hari?",
                    "Apakah Anda tertarik mempelajari konsep statistika atau probabilitas?",
                    "Apakah Anda lebih menyukai pelajaran eksak daripada hafalan?",
                    "Apakah Anda menikmati menganalisis pola bilangan atau grafik?",
                    "Apakah Anda bercita-cita mengasah kemampuan berpikir analitis secara mendalam?"
                ]
            ],
            'c2' => [
                'name' => 'Sains & IPA (C2)',
                'items' => [
                    "Apakah Anda tertarik mempelajari fenomena alam di sekitar Anda?",
                    "Apakah Anda menikmati praktikum sains di laboratorium sekolah?",
                    "Apakah Anda suka membaca berita, buku, atau menonton video dokumenter sains?",
                    "Apakah Anda penasaran tentang bagaimana hukum-hukum fisika bekerja di bumi?",
                    "Apakah Anda tertarik dengan susunan organ tubuh makhluk hidup atau biologi?",
                    "Apakah Anda suka melakukan eksperimen sederhana di rumah?",
                    "Apakah Anda tertarik mempelajari perubahan zat kimia dan reaksi-reaksinya?",
                    "Apakah Anda peduli terhadap isu-isu lingkungan dan teknologi ramah lingkungan?",
                    "Apakah Anda merasa senang saat menganalisis hubungan sebab-akibat ilmiah?",
                    "Apakah Anda ingin berkarir di bidang riset, penelitian ilmiah, atau rekayasa teknologi?"
                ]
            ],
            'c3' => [
                'name' => 'Kesenian & Estetika (C3)',
                'items' => [
                    "Apakah Anda memiliki hobi menggambar, melukis, atau membuat sketsa?",
                    "Apakah Anda senang mendengarkan musik atau bermain alat musik?",
                    "Apakah Anda sangat peduli dengan keindahan visual dan kerapian warna?",
                    "Apakah Anda suka mengunjungi pameran seni, galeri desain, atau pertunjukan seni?",
                    "Apakah Anda sering mencoba membuat kerajinan tangan yang artistik?",
                    "Apakah Anda mengagumi karya arsitektur bangunan atau instalasi seni unik?",
                    "Apakah Anda senang mengekspresikan emosi atau ide Anda melalui karya seni?",
                    "Apakah Anda tertarik dengan seni tradisional maupun modern?",
                    "Apakah Anda suka membuat hiasan dekoratif untuk memperindah ruangan?",
                    "Apakah Anda ingin mendalami estetika visual untuk menghasilkan karya kreatif?"
                ]
            ],
            'c4' => [
                'name' => 'Bahasa Inggris & Asing (C4)',
                'items' => [
                    "Apakah Anda suka menonton film atau mendengarkan lagu berbahasa Inggris tanpa teks terjemahan?",
                    "Apakah Anda aktif mempraktikkan percakapan bahasa Inggris dalam kehidupan sehari-hari?",
                    "Apakah Anda tertarik mempelajari tata bahasa (grammar) bahasa asing?",
                    "Apakah Anda senang membaca artikel, novel, atau berita berbahasa Inggris?",
                    "Apakah Anda merasa percaya diri saat berbicara dalam bahasa Inggris?",
                    "Apakah Anda tertarik mempelajari bahasa asing lainnya (seperti Jepang, Korea, Mandarin)?",
                    "Apakah Anda ingin meningkatkan kemampuan menerjemahkan teks asing ke bahasa Indonesia?",
                    "Apakah Anda sering menulis catatan harian, caption, atau tulisan dalam bahasa Inggris?",
                    "Apakah Anda mengerti istilah-istilah bahasa Inggris di internet atau perangkat digital?",
                    "Apakah Anda memiliki keinginan untuk belajar atau bekerja di lingkungan internasional?"
                ]
            ],
            'c5' => [
                'name' => 'Logika Pemrograman / Coding (C5)',
                'items' => [
                    "Apakah Anda penasaran bagaimana sistem operasi atau aplikasi web/mobile dibuat?",
                    "Apakah Anda pernah mencoba atau belajar dasar coding (seperti HTML, Javascript, Python)?",
                    "Apakah Anda senang memecahkan kesalahan (debugging) ketika ada masalah pada aplikasi?",
                    "Apakah Anda tertarik membangun aplikasi sendiri yang dapat digunakan orang banyak?",
                    "Apakah Anda menyukai konsep otomatisasi tugas menggunakan komputer?",
                    "Apakah Anda tertarik memahami cara kerja database dan penyimpanan data?",
                    "Apakah Anda senang merancang algoritma atau langkah-langkah logika pemecahan masalah?",
                    "Apakah Anda suka menghabiskan waktu berjam-jam di depan layar komputer mencari tahu cara kerja website?",
                    "Apakah Anda tertarik mempelajari teknologi AI (Kecerdasan Buatan) atau Machine Learning?",
                    "Apakah Anda bercita-cita menjadi Software Engineer atau Web Developer?"
                ]
            ],
            'c6' => [
                'name' => 'Perangkat Keras & Hardware (C6)',
                'items' => [
                    "Apakah Anda suka membongkar pasang barang elektronik yang rusak untuk melihat isinya?",
                    "Apakah Anda tertarik mempelajari bagian dalam komputer (seperti CPU, RAM, Motherboard, GPU)?",
                    "Apakah Anda tahu perbedaan fungsi penyimpanan HDD, SSD, dan RAM?",
                    "Apakah Anda berminat merakit PC desktop Anda sendiri?",
                    "Apakah Anda tertarik mempelajari cara kerja jaringan internet dan pemasangan kabel LAN?",
                    "Apakah Anda penasaran bagaimana cara kerja router, modem, dan switch?",
                    "Apakah Anda senang menginstal sistem operasi komputer (seperti Windows, Linux, macOS)?",
                    "Apakah Anda ingin tahu cara mengamankan jaringan komputer dari serangan hacker?",
                    "Apakah Anda senang melakukan troubleshooting ketika komputer tidak mau menyala?",
                    "Apakah Anda tertarik menjadi Network Administrator atau IT Support Hardware?"
                ]
            ],
            'c7' => [
                'name' => 'Desain Grafis (C7)',
                'items' => [
                    "Apakah Anda sering mengkritik estetika poster iklan, baliho, atau logo sebuah brand?",
                    "Apakah Anda senang mengedit foto atau gambar menggunakan aplikasi (Photoshop, Canva, CorelDraw)?",
                    "Apakah Anda tertarik mempelajari pembuatan desain logo yang profesional?",
                    "Apakah Anda suka bereksperimen dengan berbagai jenis huruf (tipografi) untuk tulisan?",
                    "Apakah Anda mengerti cara memadukan warna komplementer agar desain terlihat serasi?",
                    "Apakah Anda senang membuat ilustrasi digital atau karakter kartun?",
                    "Apakah Anda tertarik merancang tampilan antarmuka (UI/UX) website atau aplikasi?",
                    "Apakah Anda senang membuat tata letak (layout) majalah, brosur, atau feed Instagram?",
                    "Apakah Anda mengagumi karya desain kemasan (packaging) produk yang kreatif?",
                    "Apakah Anda bercita-cita menjadi Graphic Designer atau UI/UX Designer?"
                ]
            ],
            'c8' => [
                'name' => 'Produksi Media & Video (C8)',
                'items' => [
                    "Apakah Anda sering merekam momen-momen menarik menggunakan kamera HP atau DSLR?",
                    "Apakah Anda senang mengedit potongan-potongan video dengan transisi, musik, dan efek teks?",
                    "Apakah Anda tertarik mempelajari teknik pengambilan gambar (sinematografi) yang dramatis?",
                    "Apakah Anda senang membuat video animasi pendek atau 3D modeling?",
                    "Apakah Anda tahu dasar penggunaan software editing (Premiere, CapCut, After Effects, Blender)?",
                    "Apakah Anda tertarik mempelajari penulisan naskah (scriptwriting) untuk konten video?",
                    "Apakah Anda menyukai konsep penataan suara (sound design) dan pencahayaan (lighting)?",
                    "Apakah Anda bercita-cita menjadi Content Creator, Video Editor, atau Animator?",
                    "Apakah Anda tertarik mempelajari teknik siaran (broadcasting) atau podcasting?",
                    "Apakah Anda senang mengelola produksi konten media sosial secara menyeluruh?"
                ]
            ]
        ];

        // Load the wizard view
        require_once __DIR__ . '/../views/wizard.php';
    }

    /**
     * Handle CSV Import and run SAW in background
     */
    public function importSpreadsheet() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] == UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['csv_file']['tmp_name'];
                
                $handle = fopen($fileTmpPath, 'r');
                if ($handle !== false) {
                    // Detect delimiter: comma (,) or semicolon (;)
                    $firstLine = fgets($handle);
                    $delimiter = ',';
                    if (strpos($firstLine, ';') !== false && (strpos($firstLine, ',') === false || strpos($firstLine, ';') < strpos($firstLine, ','))) {
                        $delimiter = ';';
                    }
                    
                    // Rewind to start
                    rewind($handle);

                    // Read header row
                    $header = fgetcsv($handle, 1000, $delimiter);
                    if (!$header) {
                        $_SESSION['error'] = "File CSV tidak valid atau kosong.";
                        header("Location: index.php?page=dashboard");
                        exit();
                    }

                    // Clean header names (lowercase, trim, strip special chars)
                    $header = array_map(function($h) {
                        return strtolower(trim(preg_replace('/[\x00-\x1F\x7F-\x9F]/u', '', $h)));
                    }, $header);

                    // Determine indices
                    $nameIdx = -1;
                    $genderIdx = -1;
                    $birthIdx = -1;
                    $cIndices = ['c1' => -1, 'c2' => -1, 'c3' => -1, 'c4' => -1, 'c5' => -1, 'c6' => -1, 'c7' => -1, 'c8' => -1];

                    foreach ($header as $idx => $colName) {
                        if (strpos($colName, 'nama') !== false || strpos($colName, 'siswa') !== false) {
                            $nameIdx = $idx;
                        } elseif (strpos($colName, 'gender') !== false || strpos($colName, 'kelamin') !== false || $colName === 'jk') {
                            $genderIdx = $idx;
                        } elseif (strpos($colName, 'tanggal') !== false || strpos($colName, 'lahir') !== false || $colName === 'tgl') {
                            $birthIdx = $idx;
                        } else {
                            foreach (range(1, 8) as $cNum) {
                                if (strpos($colName, 'c' . $cNum) !== false) {
                                    $cIndices['c' . $cNum] = $idx;
                                }
                            }
                        }
                    }

                    // Fallback to position indices if header mapping failed to find columns
                    $colCount = count($header);
                    if ($nameIdx === -1) {
                        $nameIdx = ($colCount > 1) ? 1 : 0;
                    }

                    // If C1 index is still -1, apply positional fallbacks based on total columns
                    if ($cIndices['c1'] === -1) {
                        if ($colCount >= 12) {
                            // Format: No, Nama, Gender, DOB, C1, C2, C3, C4, C5, C6, C7, C8
                            if ($genderIdx === -1) $genderIdx = 2;
                            if ($birthIdx === -1) $birthIdx = 3;
                            for ($i = 1; $i <= 8; $i++) {
                                $cIndices['c' . $i] = 3 + $i;
                            }
                        } else {
                            // Format: No, Nama, C1, C2, C3, C4, C5, C6, C7, C8 (no gender & dob)
                            for ($i = 1; $i <= 8; $i++) {
                                $cIndices['c' . $i] = 1 + $i;
                            }
                        }
                    }

                    $successCount = 0;
                    $failCount = 0;

                    // Read CSV records
                    while (($row = fgetcsv($handle, 1000, $delimiter)) !== false) {
                        // Skip empty rows
                        if (empty($row) || (count($row) == 1 && empty($row[0]))) {
                            continue;
                        }

                        // Read student name
                        $studentName = isset($row[$nameIdx]) ? trim($row[$nameIdx]) : '';
                        if (empty($studentName) || strtolower($studentName) === 'nama siswa') {
                            // Skip header duplicate or empty name
                            continue;
                        }

                        // Read gender (default / random if index missing)
                        $genderVal = 'Laki-laki';
                        if ($genderIdx !== -1 && isset($row[$genderIdx]) && !empty($row[$genderIdx])) {
                            $g = strtolower(trim($row[$genderIdx]));
                            if (strpos($g, 'p') === 0 || strpos($g, 'f') === 0 || strpos($g, 'perempuan') !== false) {
                                $genderVal = 'Perempuan';
                            }
                        } else {
                            // Alternate genders for seed data if column is missing
                            $genderVal = ($successCount % 2 == 0) ? 'Laki-laki' : 'Perempuan';
                        }

                        // Read birth date (default if index missing)
                        $birthVal = date('Y-m-d', strtotime('-15 years')); // ~15 years old for SMK
                        if ($birthIdx !== -1 && isset($row[$birthIdx]) && !empty($row[$birthIdx])) {
                            $rawDate = trim($row[$birthIdx]);
                            // Parse standard formats
                            $timestamp = strtotime(str_replace('/', '-', $rawDate));
                            if ($timestamp) {
                                $birthVal = date('Y-m-d', $timestamp);
                            }
                        } else {
                            // Dynamic birthday to make it look realistic
                            $birthVal = date('Y-m-d', strtotime('-' . (14 + ($successCount % 3)) . ' years -' . ($successCount * 7) . ' days'));
                        }

                        // Read C1-C8 scores
                        $scores = [];
                        foreach (range(1, 8) as $cNum) {
                            $idx = $cIndices['c' . $cNum];
                            $val = 0;
                            if ($idx !== -1 && isset($row[$idx])) {
                                $val = floatval(trim($row[$idx]));
                            }
                            $scores['c' . $cNum] = max(0, min(100, $val));
                        }

                        try {
                            // Create Student Profile
                            $studentId = $this->studentModel->createStudent($studentName, $genderVal, $birthVal, null);

                            // Calculate SAW
                            $sawResult = $this->calculateSAW($scores);

                            // Save Scores and recommendation
                            $this->studentModel->saveSawScores($studentId, $scores, $sawResult['preferences'], $sawResult['recommended_major_id']);
                            $successCount++;
                        } catch (Exception $e) {
                            $failCount++;
                        }
                    }
                    fclose($handle);

                    $_SESSION['success'] = "Berhasil mengimpor {$successCount} data siswa dari spreadsheet! Proses SAW dijalankan otomatis.";
                    if ($failCount > 0) {
                        $_SESSION['error'] = "Gagal mengimpor {$failCount} baris data.";
                    }
                } else {
                    $_SESSION['error'] = "Gagal membaca file spreadsheet.";
                }
            } else {
                $_SESSION['error'] = "Error saat mengunggah file. Pastikan format file benar (.csv).";
            }
        }
        
        header("Location: index.php?page=dashboard");
        exit();
    }
}
