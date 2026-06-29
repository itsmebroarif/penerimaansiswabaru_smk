<?php
/**
 * Dual-Way Multi-Step Form Wizard (Biodata + 80 Questions)
 */
require_once __DIR__ . '/layout/header.php';

// Prepare pre-filled values for students
$studentName = '';
$studentGender = '';
$studentBirth = '';

if ($student) {
    $studentName = $student['name'];
    $studentGender = $student['gender'];
    $studentBirth = $student['birth_date'];
}
?>

<div class="max-w-4xl mx-auto px-4">
    <!-- Wizard Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden transition-all duration-300">
        
        <!-- Header / Progress Bar Section -->
        <div class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700 px-6 py-5">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">
                        <?php echo $isAdmin ? 'Wizard Entri Calon Siswa (Oleh Admin)' : 'Form Evaluasi Minat Mandiri'; ?>
                    </h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                        Harap isi seluruh langkah kuesioner untuk mendapatkan rekomendasi jurusan terbaik.
                    </p>
                </div>
                <!-- Step Indicator Text -->
                <div class="mt-2 sm:mt-0">
                    <span class="text-xs font-semibold uppercase tracking-wider text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-950/40 px-3 py-1.5 rounded-full" id="step-indicator">
                        Langkah 1 dari 9
                    </span>
                </div>
            </div>
            
            <!-- Visual Progress Bar -->
            <div class="w-full bg-slate-200 dark:bg-slate-700 h-2.5 rounded-full mt-4 overflow-hidden">
                <div id="progress-bar-fill" class="bg-gradient-to-r from-indigo-500 to-violet-600 h-full rounded-full transition-all duration-300" style="width: 11.11%;"></div>
            </div>
        </div>

        <form id="wizard-form" method="POST" action="index.php?page=wizard" class="p-6 sm:p-8 space-y-8">
            
            <!-- STEP 1: BIODATA -->
            <div class="wizard-step space-y-6" data-step="1">
                <div class="border-b border-slate-200 dark:border-slate-700 pb-4">
                    <h3 class="text-lg font-semibold text-indigo-600 dark:text-indigo-400 flex items-center space-x-2">
                        <span class="bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 w-7 h-7 rounded-full flex items-center justify-center font-bold text-sm">1</span>
                        <span>Biodata Calon Siswa</span>
                    </h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div class="md:col-span-2">
                        <label for="student-name" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Nama Lengkap Siswa</label>
                        <input type="text" id="student-name" name="name" value="<?php echo htmlspecialchars($studentName); ?>" required
                               class="mt-1 block w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition sm:text-sm"
                               placeholder="Contoh: Muhammad Reza">
                    </div>

                    <!-- Gender -->
                    <div>
                        <label for="student-gender" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Jenis Kelamin</label>
                        <select id="student-gender" name="gender" required
                                class="mt-1 block w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition sm:text-sm">
                            <option value="" disabled <?php echo empty($studentGender) ? 'selected' : ''; ?>>Pilih jenis kelamin</option>
                            <option value="Laki-laki" <?php echo $studentGender === 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="Perempuan" <?php echo $studentGender === 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>

                    <!-- Birth Date -->
                    <div>
                        <label for="student-birth" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Tanggal Lahir</label>
                        <input type="date" id="student-birth" name="birth_date" value="<?php echo htmlspecialchars($studentBirth); ?>" required
                               class="mt-1 block w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition sm:text-sm">
                    </div>
                </div>
            </div>

            <!-- STEPS 2-9: QUESTIONNAIRE (C1-C8) -->
            <?php 
            $stepCounter = 2;
            foreach ($questions as $cKey => $cData): 
                $cNum = substr($cKey, 1); // Get number, e.g. 1 from c1
            ?>
                <div class="wizard-step space-y-6 hidden" data-step="<?php echo $stepCounter; ?>">
                    <div class="border-b border-slate-200 dark:border-slate-700 pb-4">
                        <h3 class="text-lg font-semibold text-indigo-600 dark:text-indigo-400 flex items-center space-x-2">
                            <span class="bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 w-7 h-7 rounded-full flex items-center justify-center font-bold text-sm"><?php echo $stepCounter; ?></span>
                            <span>Kriteria: <?php echo htmlspecialchars($cData['name']); ?></span>
                        </h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                            Pilih "Ya" jika pernyataan berikut sesuai dengan minat, hobi, atau kelebihan Anda.
                        </p>
                    </div>

                    <!-- Questions Grid -->
                    <div class="space-y-3">
                        <?php foreach ($cData['items'] as $qIdx => $qText): 
                            $qNum = $qIdx + 1;
                            $inputId = "q_{$cKey}_{$qNum}";
                        ?>
                            <!-- Question Row Box -->
                            <label for="<?php echo $inputId; ?>" 
                                   class="flex items-start p-4 bg-slate-50 dark:bg-slate-900/50 hover:bg-indigo-50/50 dark:hover:bg-slate-700/30 rounded-xl border border-slate-200 dark:border-slate-700 cursor-pointer select-none transition duration-150">
                                
                                <div class="flex items-center h-5 mt-0.5">
                                    <input type="checkbox" id="<?php echo $inputId; ?>" name="<?php echo $inputId; ?>" value="1"
                                           class="h-5 w-5 text-indigo-600 border-slate-300 dark:border-slate-700 rounded focus:ring-indigo-500 cursor-pointer">
                                </div>
                                
                                <div class="ml-3 text-sm">
                                    <span class="font-medium text-slate-800 dark:text-slate-200">
                                        <?php echo $qNum; ?>. <?php echo htmlspecialchars($qText); ?>
                                    </span>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php 
                $stepCounter++;
            endforeach; 
            ?>

            <!-- Buttons Section -->
            <div class="flex justify-between items-center border-t border-slate-200 dark:border-slate-700 pt-6">
                <!-- Back Button -->
                <button type="button" id="prev-btn" class="hidden px-5 py-2.5 border border-slate-300 dark:border-slate-700 rounded-xl text-sm font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-850 hover:bg-slate-100 dark:hover:bg-slate-700 focus:outline-none transition active:scale-95">
                    Kembali
                </button>
                <div class="flex-grow"></div>
                <!-- Next / Submit Button -->
                <button type="button" id="next-btn" class="px-6 py-2.5 bg-gradient-to-r from-indigo-500 to-violet-600 hover:from-indigo-600 hover:to-violet-700 text-white rounded-xl text-sm font-semibold shadow-lg shadow-indigo-500/20 focus:outline-none transition transform active:scale-95">
                    Lanjut
                </button>
                <button type="submit" id="submit-btn" class="hidden px-6 py-2.5 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white rounded-xl text-sm font-semibold shadow-lg shadow-emerald-500/20 focus:outline-none transition transform active:scale-95">
                    Selesai & Proses SAW
                </button>
            </div>

        </form>
    </div>
</div>

<!-- Wizard Frontend Handler -->
<script>
    let currentStep = 1;
    const totalSteps = 9;

    const steps = document.querySelectorAll('.wizard-step');
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const submitBtn = document.getElementById('submit-btn');
    const stepIndicator = document.getElementById('step-indicator');
    const progressBarFill = document.getElementById('progress-bar-fill');

    // Input fields for Step 1 validation
    const studentNameInput = document.getElementById('student-name');
    const studentGenderInput = document.getElementById('student-gender');
    const studentBirthInput = document.getElementById('student-birth');

    function updateWizardUI() {
        // Show/hide steps
        steps.forEach((step, idx) => {
            if (parseInt(step.dataset.step) === currentStep) {
                step.classList.remove('hidden');
            } else {
                step.classList.add('hidden');
            }
        });

        // Update indicators
        stepIndicator.innerText = `Langkah ${currentStep} dari ${totalSteps}`;
        progressBarFill.style.width = `${(currentStep / totalSteps) * 100}%`;

        // Update buttons
        if (currentStep === 1) {
            prevBtn.classList.add('hidden');
            nextBtn.classList.remove('hidden');
            submitBtn.classList.add('hidden');
        } else if (currentStep === totalSteps) {
            prevBtn.classList.remove('hidden');
            nextBtn.classList.add('hidden');
            submitBtn.classList.remove('hidden');
        } else {
            prevBtn.classList.remove('hidden');
            nextBtn.classList.remove('hidden');
            submitBtn.classList.add('hidden');
        }

        // Scroll page slightly to top of card for smooth UX
        document.querySelector('.max-w-4xl').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    nextBtn.addEventListener('click', () => {
        // Step 1 validation
        if (currentStep === 1) {
            if (!studentNameInput.value.trim()) {
                alert("Harap masukkan nama lengkap!");
                studentNameInput.focus();
                return;
            }
            if (!studentGenderInput.value) {
                alert("Harap pilih jenis kelamin!");
                studentGenderInput.focus();
                return;
            }
            if (!studentBirthInput.value) {
                alert("Harap pilih tanggal lahir!");
                studentBirthInput.focus();
                return;
            }
        }

        if (currentStep < totalSteps) {
            currentStep++;
            updateWizardUI();
        }
    });

    prevBtn.addEventListener('click', () => {
        if (currentStep > 1) {
            currentStep--;
            updateWizardUI();
        }
    });

    // Handle interactive styling on checkbox checked
    const checkboxes = document.querySelectorAll('input[type="checkbox"]');
    checkboxes.forEach(cb => {
        // On change
        cb.addEventListener('change', function() {
            const container = this.closest('label');
            if (this.checked) {
                container.classList.add('border-indigo-500', 'bg-indigo-50/70', 'dark:bg-indigo-950/20');
                container.classList.remove('bg-slate-50', 'dark:bg-slate-900/50');
            } else {
                container.classList.remove('border-indigo-500', 'bg-indigo-50/70', 'dark:bg-indigo-950/20');
                container.classList.add('bg-slate-50', 'dark:bg-slate-900/50');
            }
        });

        // Initialize state (for browser caching during refresh if any)
        if (cb.checked) {
            const container = cb.closest('label');
            container.classList.add('border-indigo-500', 'bg-indigo-50/70', 'dark:bg-indigo-950/20');
            container.classList.remove('bg-slate-50', 'dark:bg-slate-900/50');
        }
    });
</script>

<?php
require_once __DIR__ . '/layout/footer.php';
?>
