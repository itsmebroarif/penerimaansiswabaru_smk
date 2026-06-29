<?php
/**
 * Login & Registration Page
 */
require_once __DIR__ . '/layout/header.php';
?>

<div class="flex flex-col items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        
        <!-- School Branding Intro -->
        <div class="text-center">
            <h2 class="mt-6 text-center text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                Penerimaan Siswa Baru
            </h2>
            <p class="mt-2 text-center text-sm text-slate-600 dark:text-slate-400">
                Sistem Rekomendasi Jurusan Berbasis Metode SAW
            </p>
        </div>

        <!-- Notification Alerts -->
        <?php if ($error): ?>
            <div class="bg-rose-50 dark:bg-rose-950/30 border-l-4 border-rose-500 p-4 rounded-xl shadow-sm text-rose-800 dark:text-rose-400 text-sm" role="alert">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 flex-shrink-0 text-rose-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            </div>
        <?php endif; ?>

        <!-- Form Card Container -->
        <div class="bg-white dark:bg-slate-800 py-8 px-6 shadow-xl rounded-2xl border border-slate-200 dark:border-slate-700 transition-all duration-300">
            
            <!-- Tab Buttons -->
            <div class="flex border-b border-slate-200 dark:border-slate-700 pb-4 mb-6">
                <button id="tab-login" class="w-1/2 text-center pb-2 text-sm font-semibold border-b-2 border-indigo-500 text-indigo-600 dark:text-indigo-400 focus:outline-none transition">
                    Masuk Akun
                </button>
                <button id="tab-register" class="w-1/2 text-center pb-2 text-sm font-semibold border-b-2 border-transparent text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 focus:outline-none transition">
                    Daftar Baru
                </button>
            </div>

            <!-- LOGIN FORM -->
            <form id="form-login" class="space-y-6" action="index.php?page=login" method="POST">
                <input type="hidden" name="action" value="login">
                
                <div>
                    <label for="login-username" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Username</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="h-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input id="login-username" name="username" type="text" required class="block w-full pl-10 pr-3 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition sm:text-sm" placeholder="Masukkan username">
                    </div>
                </div>

                <div>
                    <label for="login-password" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Password</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="h-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input id="login-password" name="password" type="password" required class="block w-full pl-10 pr-3 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition sm:text-sm" placeholder="••••••••">
                    </div>
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 bg-slate-50 dark:bg-slate-900/50 p-3 rounded-xl border border-slate-200 dark:border-slate-700">
                    <button type="button" onclick="autofill('admin', 'admin123')" class="flex items-center text-left text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 transition">
                        <span class="bg-indigo-100 dark:bg-indigo-900/40 px-2 py-1 rounded-md mr-1.5 font-bold">Autofill Admin</span>
                        <span class="hidden sm:inline">admin / admin123</span>
                    </button>
                    <button type="button" onclick="autofill('siswa', 'siswa123')" class="flex items-center text-left text-xs font-medium text-violet-600 dark:text-violet-400 hover:text-violet-800 dark:hover:text-violet-300 transition">
                        <span class="bg-violet-100 dark:bg-violet-900/40 px-2 py-1 rounded-md mr-1.5 font-bold">Autofill Siswa</span>
                        <span class="hidden sm:inline">siswa / siswa123</span>
                    </button>
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-lg text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transform active:scale-95 transition-all">
                        Masuk Sistem
                    </button>
                </div>
            </form>

            <!-- REGISTER FORM -->
            <form id="form-register" class="space-y-6 hidden" action="index.php?page=login" method="POST">
                <input type="hidden" name="action" value="register">
                
                <div>
                    <label for="reg-username" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Username Pilihan</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="h-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input id="reg-username" name="username" type="text" class="block w-full pl-10 pr-3 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition sm:text-sm" placeholder="Buat username baru">
                    </div>
                </div>

                <div>
                    <label for="reg-password" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Password</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="h-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input id="reg-password" name="password" type="password" class="block w-full pl-10 pr-3 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition sm:text-sm" placeholder="Minimal 6 karakter">
                    </div>
                </div>

                <div>
                    <label for="reg-confirm" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Konfirmasi Password</label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="h-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <input id="reg-confirm" name="confirm_password" type="password" class="block w-full pl-10 pr-3 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition sm:text-sm" placeholder="Ulangi password">
                    </div>
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-lg text-sm font-semibold text-white bg-violet-600 hover:bg-violet-700 dark:bg-violet-500 dark:hover:bg-violet-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-violet-500 transform active:scale-95 transition-all">
                        Daftar & Mulai Wizard
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const tabLogin = document.getElementById('tab-login');
    const tabRegister = document.getElementById('tab-register');
    const formLogin = document.getElementById('form-login');
    const formRegister = document.getElementById('form-register');

    tabLogin.addEventListener('click', () => {
        // active login tab
        tabLogin.className = "w-1/2 text-center pb-2 text-sm font-semibold border-b-2 border-indigo-500 text-indigo-600 dark:text-indigo-400 focus:outline-none transition";
        tabRegister.className = "w-1/2 text-center pb-2 text-sm font-semibold border-b-2 border-transparent text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 focus:outline-none transition";
        
        formLogin.classList.remove('hidden');
        formRegister.classList.add('hidden');
    });

    tabRegister.addEventListener('click', () => {
        // active register tab
        tabRegister.className = "w-1/2 text-center pb-2 text-sm font-semibold border-b-2 border-indigo-500 text-indigo-600 dark:text-indigo-400 focus:outline-none transition";
        tabLogin.className = "w-1/2 text-center pb-2 text-sm font-semibold border-b-2 border-transparent text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 focus:outline-none transition";
        
        formRegister.classList.remove('hidden');
        formLogin.classList.add('hidden');
    });

    function autofill(user, pass) {
        document.getElementById('login-username').value = user;
        document.getElementById('login-password').value = pass;
    }
</script>

<?php
require_once __DIR__ . '/layout/footer.php';
?>
