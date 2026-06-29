<?php
/**
 * Admin Majors List View - Premium 3D Classroom Visualizer (Hover Tooltip Tray & Detailed Click)
 */
require_once __DIR__ . '/layout/header.php';
?>

<!-- Include SweetAlert2 and Three.js + OrbitControls -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>

<style>
    /* Styling for 3D Visualizer Canvas Container */
    #canvas-container {
        width: 100%;
        height: 520px;
        position: relative;
        background-color: #0b0f19; /* slate-950 */
        border-radius: 1.5rem;
        overflow: hidden;
    }
</style>

<div class="space-y-8 animate-fade-in">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Kompetensi Keahlian & Ruang Kelas 3D</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                Visualisasi 3D interaktif layout tempat duduk siswa. Arahkan mouse untuk info cepat, klik kursi untuk melihat profil & detail nilai.
            </p>
        </div>
    </div>

    <!-- Majors Cards Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
        <?php foreach ($majors as $m): 
            $mId = $m['id'];
            $code = $m['code'];
            $name = $m['name'];
            $desc = $m['description'];
            $quota = $m['quota'];
            
            // Get students recommended to this major
            $majorStudents = $studentsByMajor[$mId] ?? [];
            $studentCount = count($majorStudents);
            
            // Map weights
            $weights = [
                'C1_MTK' => floatval($m['c1_weight']),
                'C2_IPA' => floatval($m['c2_weight']),
                'C3_Seni' => floatval($m['c3_weight']),
                'C4_Inggris' => floatval($m['c4_weight']),
                'C5_Koding' => floatval($m['c5_weight']),
                'C6_Hardware' => floatval($m['c6_weight']),
                'C7_Desain' => floatval($m['c7_weight']),
                'C8_Media' => floatval($m['c8_weight'])
            ];
            
            // Colors configuration
            $colors = [
                'RPL' => 'from-indigo-500 to-violet-600 border-indigo-200 dark:border-indigo-900/40 text-indigo-650 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-950/20',
                'TKJ' => 'from-sky-500 to-blue-600 border-sky-200 dark:border-sky-900/40 text-sky-650 dark:text-sky-400 bg-sky-50 dark:bg-sky-950/20',
                'DKV' => 'from-pink-500 to-rose-600 border-pink-200 dark:border-pink-900/40 text-pink-650 dark:text-pink-400 bg-pink-50 dark:bg-pink-950/20',
                'MM'  => 'from-amber-500 to-orange-600 border-amber-200 dark:border-amber-900/40 text-amber-650 dark:text-amber-400 bg-amber-50 dark:bg-amber-950/20'
            ];
            $style = $colors[$code] ?? 'from-slate-500 to-slate-600 border-slate-200 text-slate-700 bg-slate-50';
        ?>
            <!-- Major Card -->
            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-md border border-slate-200 dark:border-slate-700 p-6 sm:p-8 flex flex-col justify-between transition-all duration-300">
                <div class="space-y-4">
                    <!-- Title & Quota -->
                    <div class="flex items-start justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="bg-gradient-to-tr <?php echo $style; ?> text-white font-extrabold text-xl px-4 py-2 rounded-2xl shadow-sm">
                                <?php echo htmlspecialchars($code); ?>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-850 dark:text-white"><?php echo htmlspecialchars($name); ?></h3>
                                <span class="text-[10px] text-slate-450 tracking-wide uppercase font-bold">Kompetensi Keahlian</span>
                            </div>
                        </div>
                        <div class="bg-slate-100 dark:bg-slate-900 px-3 py-1.5 rounded-xl border border-slate-250 dark:border-slate-750 text-right">
                            <span class="text-[9px] text-slate-400 uppercase tracking-wider block font-bold">Kuota</span>
                            <span class="text-sm font-black text-slate-800 dark:text-slate-200"><?php echo htmlspecialchars($quota); ?> Siswa</span>
                        </div>
                    </div>

                    <!-- Description -->
                    <p class="text-sm text-slate-600 dark:text-slate-350 leading-relaxed">
                        <?php echo htmlspecialchars($desc); ?>
                    </p>

                    <!-- Ideal weights breakdown -->
                    <div class="pt-4 border-t border-slate-150 dark:border-slate-700/85">
                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Bobot Ideal Kriteria SAW</h4>
                        <div class="grid grid-cols-4 gap-2">
                            <?php foreach ($weights as $label => $val): ?>
                                <div class="border border-slate-150 dark:border-slate-700 p-2 rounded-xl text-center bg-slate-50/50 dark:bg-slate-900/30">
                                    <span class="text-[9px] font-bold text-slate-400 block"><?php echo substr($label, 3); ?></span>
                                    <span class="text-xs font-black text-indigo-600 dark:text-indigo-400 block mt-0.5"><?php echo number_format($val, 2); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Recommended Student List Accordion -->
                    <div class="pt-4 border-t border-slate-150 dark:border-slate-700/85">
                        <details class="group">
                            <summary class="flex justify-between items-center text-sm font-bold text-slate-700 dark:text-slate-300 cursor-pointer list-none select-none">
                                <span class="flex items-center space-x-2">
                                    <span class="w-2.5 h-2.5 bg-indigo-500 rounded-full"></span>
                                    <span>Daftar Calon Siswa (<?php echo $studentCount; ?> Siswa)</span>
                                </span>
                                <span class="transition group-open:rotate-180 text-slate-450">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </span>
                            </summary>
                            
                            <!-- Student List Container -->
                            <div class="mt-4 max-h-48 overflow-y-auto space-y-2 pr-2">
                                <?php if ($studentCount === 0): ?>
                                    <p class="text-xs text-slate-455 py-2 text-center">Belum ada siswa yang direkomendasikan pada jurusan ini.</p>
                                <?php else: ?>
                                    <?php 
                                    $rankNum = 1;
                                    foreach ($majorStudents as $ms): 
                                        // Find preference score
                                        $prefVal = 0;
                                        if ($code === 'RPL') $prefVal = $ms['rpl_preference'];
                                        elseif ($code === 'TKJ') $prefVal = $ms['tkj_preference'];
                                        elseif ($code === 'DKV') $prefVal = $ms['dkv_preference'];
                                        else $prefVal = $ms['mm_preference'];
                                    ?>
                                        <div class="flex items-center justify-between p-2.5 bg-slate-50 dark:bg-slate-900/40 border border-slate-150 dark:border-slate-700/70 rounded-xl text-xs">
                                            <div class="flex items-center space-x-2.5">
                                                <span class="w-5 h-5 flex items-center justify-center bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-400 font-bold rounded-md">
                                                    <?php echo $rankNum; ?>
                                                </span>
                                                <div>
                                                    <span class="font-bold text-slate-800 dark:text-slate-200"><?php echo htmlspecialchars($ms['name']); ?></span>
                                                    <span class="text-[9px] text-slate-400 dark:text-slate-500 block"><?php echo htmlspecialchars($ms['registration_number']); ?> | <?php echo htmlspecialchars($ms['gender']); ?></span>
                                                </div>
                                            </div>
                                            <span class="font-black text-indigo-650 dark:text-indigo-400 font-mono">V = <?php echo number_format($prefVal, 4); ?></span>
                                        </div>
                                    <?php 
                                        $rankNum++;
                                    endforeach; 
                                    ?>
                                <?php endif; ?>
                            </div>
                        </details>
                    </div>
                </div>

                <!-- 3D Classroom Button and Footer Info -->
                <div class="mt-6 pt-4 border-t border-slate-150 dark:border-slate-700/60 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <span class="text-[10px] text-slate-450">Total kelas: <?php echo ceil($quota / 36); ?> Kelas (Daya tampung 36/kelas)</span>
                    <button onclick="openClassroomModal('<?php echo $code; ?>', '<?php echo htmlspecialchars($name); ?>', <?php echo htmlspecialchars(json_encode($majorStudents)); ?>)" 
                            class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 text-white rounded-xl text-xs font-bold shadow transition transform active:scale-95">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122" />
                        </svg>
                        Visualisasi 3D Ruang Kelas
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- 3D Ruang Kelas Modal -->
<div id="classroom-modal" class="fixed inset-0 z-50 hidden overflow-y-auto flex items-center justify-center p-4 bg-slate-900/65 backdrop-blur-sm transition-all duration-300">
    <div class="bg-white dark:bg-slate-800 rounded-3xl max-w-4xl w-full border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden transition-all transform scale-95 duration-300">
        
        <!-- Header -->
        <div class="px-6 py-5 bg-slate-50 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white flex items-center space-x-2">
                    <span class="bg-indigo-150 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-400 px-3 py-1 rounded-xl text-sm" id="modal-major-badge"></span>
                    <span id="modal-major-title">Visualisasi 3D Ruang Kelas</span>
                </h3>
                <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Arahkan kursor mouse ke kursi untuk info cepat (hover tray), klik kursi terisi untuk rincian nilai kriteria.</p>
            </div>
            
            <!-- Class Selector Dropdown -->
            <div class="flex items-center space-x-2">
                <label for="class-select" class="text-xs font-bold text-slate-500 dark:text-slate-400 whitespace-nowrap">Pilih Kelas:</label>
                <select id="class-select" class="px-3 py-1.5 bg-white dark:bg-slate-900 border border-slate-250 dark:border-slate-700 rounded-xl text-xs focus:ring-indigo-500 focus:border-indigo-500 text-slate-800 dark:text-slate-200">
                    <!-- Dynamic Options -->
                </select>
            </div>
        </div>

        <!-- Canvas Container -->
        <div class="p-6">
            <div class="bg-slate-950 rounded-2xl relative">
                
                <!-- Floating Legend Card -->
                <div class="absolute top-4 left-4 z-10 bg-slate-900/90 backdrop-blur-md border border-slate-700/80 p-3 rounded-xl shadow-lg text-[10px] text-slate-350 space-y-1.5 pointer-events-none max-w-[200px]">
                    <span class="font-bold text-indigo-400 block mb-1">Legenda Kelas 3D:</span>
                    <div class="flex items-center space-x-2">
                        <span class="w-3 h-3 bg-[#4f46e5] rounded-sm border border-indigo-450"></span>
                        <span>Kursi Terisi Siswa</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="w-3 h-3 bg-[#64748b] rounded-sm border border-slate-450"></span>
                        <span>Kursi Kosong</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="w-3 h-3 bg-[#d97706] rounded-sm border border-amber-450"></span>
                        <span>Meja & Kursi Guru</span>
                    </div>
                </div>

                <!-- PREMIUM HOVER TRAY CARD OVERLAY -->
                <div id="3d-tooltip" class="absolute z-20 hidden pointer-events-none bg-slate-900/95 backdrop-blur-md border border-slate-700 text-white rounded-2xl p-4 shadow-2xl space-y-3 min-w-[250px] transition-all duration-75 max-w-sm">
                    <!-- User Avatar & Name -->
                    <div class="flex items-center space-x-3 pb-2.5 border-b border-slate-800">
                        <div class="bg-indigo-600/30 text-indigo-400 p-2 rounded-xl border border-indigo-500/20" id="tooltip-avatar-container">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div>
                            <span class="font-bold text-base text-slate-100 block tracking-tight leading-tight" id="tooltip-name"></span>
                            <span class="text-[10px] text-slate-400 font-semibold tracking-wider uppercase mt-0.5 block" id="tooltip-reg-subtitle"></span>
                        </div>
                    </div>
                    
                    <!-- Details Tray -->
                    <div id="tooltip-details" class="space-y-2 text-xs font-semibold text-slate-300">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Gender / Lahir</span>
                            <span id="tooltip-bio" class="text-slate-200"></span>
                        </div>
                        <div class="flex justify-between items-center bg-indigo-950/40 p-2 rounded-xl border border-indigo-900/40">
                            <span class="text-indigo-400">Skor Preferensi</span>
                            <span class="text-emerald-400 font-bold text-sm" id="tooltip-score"></span>
                        </div>
                        <span class="text-[9px] text-slate-500 block text-center pt-1">* Klik kursi untuk rincian nilai kriteria</span>
                    </div>
                    
                    <!-- Empty Chair Tray -->
                    <span class="text-slate-450 block text-xs italic font-bold text-center" id="tooltip-empty"></span>
                </div>

                <div id="canvas-container"></div>
            </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 bg-slate-50 dark:bg-slate-900 border-t border-slate-200 dark:border-slate-700 flex justify-end">
            <button onclick="closeClassroomModal()" class="px-5 py-2.5 bg-slate-250 hover:bg-slate-350 dark:bg-slate-700 dark:hover:bg-slate-650 text-slate-750 dark:text-slate-100 rounded-xl text-sm font-semibold transition active:scale-95">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Three.js Classroom Renderer -->
<script>
    let scene, camera, renderer, controls;
    let clickableChairs = [];
    let raycaster = new THREE.Raycaster();
    let mouse = new THREE.Vector2();
    let currentMajorStudents = [];
    let currentMajorCode = '';
    let hoveredChair = null;

    const modal = document.getElementById('classroom-modal');
    const classSelect = document.getElementById('class-select');
    const container = document.getElementById('canvas-container');
    const tooltip = document.getElementById('3d-tooltip');

    // Handle Classroom Dropdown Select change
    classSelect.addEventListener('change', function() {
        render3DClassroom();
    });

    function openClassroomModal(majorCode, majorName, studentsList) {
        currentMajorCode = majorCode;
        currentMajorStudents = studentsList;

        // Set labels
        document.getElementById('modal-major-badge').innerText = majorCode;
        document.getElementById('modal-major-title').innerText = `Ruang Kelas 3D - ${majorName}`;

        // Populate Class Selector Options
        classSelect.innerHTML = '';
        const totalStudents = studentsList.length;
        const totalClasses = Math.max(1, Math.ceil(totalStudents / 36));

        for (let i = 1; i <= totalClasses; i++) {
            const startIdx = (i - 1) * 36;
            const endIdx = Math.min(startIdx + 36, totalStudents);
            const countInClass = Math.max(0, endIdx - startIdx);
            
            const opt = document.createElement('option');
            opt.value = i;
            opt.innerText = `Kelas X ${majorCode} ${i} (${countInClass} Siswa)`;
            classSelect.appendChild(opt);
        }

        // Show Modal
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.querySelector('.max-w-4xl').classList.remove('scale-95');
            modal.querySelector('.max-w-4xl').classList.add('scale-100');
            // Trigger 3D renderer after layout completes
            initThreeJS();
            render3DClassroom();
        }, 150);
    }

    function closeClassroomModal() {
        modal.querySelector('.max-w-4xl').classList.remove('scale-100');
        modal.querySelector('.max-w-4xl').classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
            cleanThreeJS();
        }, 200);
    }

    // Initialize ThreeJS scene, camera, renderer
    function initThreeJS() {
        // Clear previous canvas
        container.innerHTML = '';
        clickableChairs = [];
        hoveredChair = null;

        // Scene
        scene = new THREE.Scene();
        scene.background = new THREE.Color(0x0f172a); // Slate-900 style floor environment

        // Camera
        camera = new THREE.PerspectiveCamera(40, container.clientWidth / container.clientHeight, 0.1, 100);
        camera.position.set(0, 16, 26); // High perspective view looking down classroom

        // Renderer with soft shadows enabled
        renderer = new THREE.WebGLRenderer({ antialias: true });
        renderer.setSize(container.clientWidth, container.clientHeight);
        renderer.shadowMap.enabled = true;
        renderer.shadowMap.type = THREE.PCFSoftShadowMap; // soft shadows
        container.appendChild(renderer.domElement);

        // OrbitControls
        controls = new THREE.OrbitControls(camera, renderer.domElement);
        controls.enableDamping = true;
        controls.dampingFactor = 0.05;
        controls.maxPolarAngle = Math.PI / 2 - 0.05; // Prevent camera from going underground
        controls.minDistance = 6;
        controls.maxDistance = 40;
        controls.target.set(0, 1.5, 0); // Focus center of classroom

        // Hemispherical & Ambient Lights for better ambient colors
        const ambientLight = new THREE.AmbientLight(0xffffff, 0.4);
        scene.add(ambientLight);

        const hemiLight = new THREE.HemisphereLight(0xffffff, 0x444444, 0.4);
        hemiLight.position.set(0, 20, 0);
        scene.add(hemiLight);

        // Directional Light casting realistic shadows
        const dirLight = new THREE.DirectionalLight(0xffffff, 0.65);
        dirLight.position.set(12, 22, 12);
        dirLight.castShadow = true;
        dirLight.shadow.mapSize.width = 1024;
        dirLight.shadow.mapSize.height = 1024;
        dirLight.shadow.camera.near = 0.5;
        dirLight.shadow.camera.far = 40;
        const d = 15;
        dirLight.shadow.camera.left = -d;
        dirLight.shadow.camera.right = d;
        dirLight.shadow.camera.top = d;
        dirLight.shadow.camera.bottom = -d;
        scene.add(dirLight);

        // Event listeners
        renderer.domElement.addEventListener('mousemove', onMouseMove, false);
        renderer.domElement.addEventListener('click', onCanvasClick, false);
        window.addEventListener('resize', onWindowResize, false);

        // Start animation loop
        animate();
    }

    function cleanThreeJS() {
        if (renderer) {
            renderer.domElement.removeEventListener('mousemove', onMouseMove, false);
            renderer.domElement.removeEventListener('click', onCanvasClick, false);
            renderer.dispose();
        }
        window.removeEventListener('resize', onWindowResize, false);
        scene = null;
        camera = null;
        renderer = null;
        controls = null;
        tooltip.classList.add('hidden');
    }

    function onWindowResize() {
        if (camera && renderer && container) {
            camera.aspect = container.clientWidth / container.clientHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(container.clientWidth, container.clientHeight);
        }
    }

    // Render Classroom Details and layout chairs/desks (Premium Environment)
    function render3DClassroom() {
        // Clear previous meshes from scene (except lights)
        const toRemove = [];
        scene.traverse((child) => {
            if (child.isMesh) toRemove.push(child);
        });
        toRemove.forEach((mesh) => scene.remove(mesh));
        clickableChairs = [];
        hoveredChair = null;
        tooltip.classList.add('hidden');

        // 1. FLOOR (Polished Slate floor)
        const floorGeo = new THREE.BoxGeometry(24, 0.2, 32);
        const floorMat = new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.45 }); // Sleek Slate Floor
        const floor = new THREE.Mesh(floorGeo, floorMat);
        floor.position.y = -0.1;
        floor.receiveShadow = true;
        scene.add(floor);

        // 2. WALLS
        // Front Wall
        const frontWallGeo = new THREE.BoxGeometry(24, 6, 0.2);
        const frontWallMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.9 }); // Dark slate
        const frontWall = new THREE.Mesh(frontWallGeo, frontWallMat);
        frontWall.position.set(0, 3, -16);
        scene.add(frontWall);

        // Left Wall (Cut low so it doesn't block camera, with window frames)
        const leftWallGeo = new THREE.BoxGeometry(0.2, 2.5, 32);
        const leftWallMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.9 });
        const leftWall = new THREE.Mesh(leftWallGeo, leftWallMat);
        leftWall.position.set(-12, 1.25, 0);
        scene.add(leftWall);

        // Adding Window representation blocks on left wall
        const windowGeo = new THREE.BoxGeometry(0.3, 1.2, 4);
        const windowMat = new THREE.MeshStandardMaterial({ color: 0xbae6fd, transparent: true, opacity: 0.4, roughness: 0.1 }); // transparent blue glass
        for (let zOffset of [-9, -1, 7]) {
            const win = new THREE.Mesh(windowGeo, windowMat);
            win.position.set(-12, 1.6, zOffset);
            scene.add(win);
        }

        // Blackboard at the front
        const boardGeo = new THREE.BoxGeometry(11, 4, 0.1);
        const boardMat = new THREE.MeshStandardMaterial({ color: 0x064e3b, roughness: 0.65 }); // Premium dark green chalkboard
        const board = new THREE.Mesh(boardGeo, boardMat);
        board.position.set(0, 3, -15.8);
        board.receiveShadow = true;
        scene.add(board);

        // Blackboard White border frame
        const frameGeo = new THREE.BoxGeometry(11.2, 4.2, 0.05);
        const frameMat = new THREE.MeshStandardMaterial({ color: 0xf1f5f9, roughness: 0.8 });
        const frame = new THREE.Mesh(frameGeo, frameMat);
        frame.position.set(0, 3, -15.85);
        scene.add(frame);

        // 3. TEACHER AREA (Amber Oak Desk & Chair)
        const teacherDeskGeo = new THREE.BoxGeometry(3.2, 1.2, 1.5);
        const teacherDeskMat = new THREE.MeshStandardMaterial({ color: 0xb45309, roughness: 0.5 }); // Amber Wood
        const teacherDesk = new THREE.Mesh(teacherDeskGeo, teacherDeskMat);
        teacherDesk.position.set(0, 0.6, -11);
        teacherDesk.castShadow = true;
        teacherDesk.receiveShadow = true;
        scene.add(teacherDesk);

        const teacherChairGeo = new THREE.BoxGeometry(0.9, 0.9, 0.9);
        const teacherChairMat = new THREE.MeshStandardMaterial({ color: 0xd97706, roughness: 0.6 }); 
        const teacherChair = new THREE.Mesh(teacherChairGeo, teacherChairMat);
        teacherChair.position.set(0, 0.45, -12.6);
        teacherChair.castShadow = true;
        teacherChair.receiveShadow = true;
        scene.add(teacherChair);

        // 4. STUDENT CHAIRS & DESKS GRID Layout
        // Grid: 6 columns and 6 rows = 36 seats
        const classNum = parseInt(classSelect.value || 1);
        const classStartIdx = (classNum - 1) * 36;
        
        // Define coordinates spacing
        const colSpacing = 3.3; // spacing between columns
        const rowSpacing = 3.8; // spacing between rows
        const startX = -8.25;   // left edge centering 6 columns
        const startZ = -5.5;    // front edge (Z coordinate, back is positive)

        for (let row = 0; row < 6; row++) {
            for (let col = 0; col < 6; col++) {
                const seatIndex = row * 6 + col;
                const studentListIndex = classStartIdx + seatIndex;
                
                // Check if seat is occupied by a student
                const student = currentMajorStudents[studentListIndex] || null;
                const isOccupied = (student !== null);

                // Coordinates for this desk and chair unit
                const x = startX + col * colSpacing;
                const z = startZ + row * rowSpacing;

                // Create Desk and Chair unit
                createDeskAndChair3D(x, z, seatIndex, student, isOccupied);
            }
        }
    }

    // Build 3D Desk & Chair using primitives
    function createDeskAndChair3D(x, z, seatIndex, student, isOccupied) {
        // Material definitions
        const woodMat = new THREE.MeshStandardMaterial({ color: 0xd97706, roughness: 0.65 }); // Oak desk top
        const legMat = new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.4 }); // Dark steel leg frame
        
        // Chair color: Indigo-600 if occupied, Slate-500 if empty
        const chairColor = isOccupied ? 0x4f46e5 : 0x475569;
        const chairMat = new THREE.MeshStandardMaterial({ color: chairColor, roughness: 0.55, metalness: 0.1 });

        // 1. DESK (Top and 4 Legs)
        const deskTopGeo = new THREE.BoxGeometry(1.6, 0.08, 1);
        const deskTop = new THREE.Mesh(deskTopGeo, woodMat);
        deskTop.position.set(x, 1.15, z);
        deskTop.castShadow = true;
        deskTop.receiveShadow = true;
        scene.add(deskTop);

        // Desk Legs (Cylinders)
        const legGeo = new THREE.CylinderGeometry(0.04, 0.04, 1.15);
        const legOffsets = [
            [-0.7, -0.4], [0.7, -0.4],
            [-0.7, 0.4], [0.7, 0.4]
        ];
        legOffsets.forEach(([dx, dz]) => {
            const leg = new THREE.Mesh(legGeo, legMat);
            leg.position.set(x + dx, 0.575, z + dz);
            leg.castShadow = true;
            scene.add(leg);
        });

        // 2. CHAIR (Placed behind the desk: z + 0.85)
        const chairZ = z + 0.85;

        // Chair Seat Mesh (Click/Hover target)
        const seatGeo = new THREE.BoxGeometry(0.8, 0.06, 0.8);
        const seat = new THREE.Mesh(seatGeo, chairMat);
        seat.position.set(x, 0.65, chairZ);
        seat.castShadow = true;
        seat.receiveShadow = true;
        
        // Attach metadata properties to chair seat mesh for raycasting
        seat.userData = {
            seatIndex: seatIndex,
            student: student,
            isOccupied: isOccupied
        };
        clickableChairs.push(seat);
        scene.add(seat);

        // Chair Backrest
        const backrestGeo = new THREE.BoxGeometry(0.8, 0.6, 0.06);
        const backrest = new THREE.Mesh(backrestGeo, chairMat);
        backrest.position.set(x, 0.95, chairZ + 0.37);
        backrest.castShadow = true;
        backrest.receiveShadow = true;
        scene.add(backrest);

        // Chair Legs
        const chairLegGeo = new THREE.CylinderGeometry(0.03, 0.03, 0.65);
        const chairLegOffsets = [
            [-0.35, -0.35], [0.35, -0.35],
            [-0.35, 0.35], [0.35, 0.35]
        ];
        chairLegOffsets.forEach(([dx, dz]) => {
            const leg = new THREE.Mesh(chairLegGeo, legMat);
            leg.position.set(x + dx, 0.325, chairZ + dz);
            leg.castShadow = true;
            scene.add(leg);
        });
    }

    // Animation Loop
    function animate() {
        if (!scene) return;
        requestAnimationFrame(animate);
        
        if (controls) controls.update();
        if (renderer && scene && camera) renderer.render(scene, camera);
    }

    // Hover Interaction Handler (onmousemove)
    function onMouseMove(event) {
        if (!renderer) return;

        // Calculate mouse position relative to container bounding box
        const rect = renderer.domElement.getBoundingClientRect();
        mouse.x = ((event.clientX - rect.left) / rect.width) * 2 - 1;
        mouse.y = -((event.clientY - rect.top) / rect.height) * 2 + 1;

        raycaster.setFromCamera(mouse, camera);

        // Raycast intersections
        const intersects = raycaster.intersectObjects(clickableChairs);

        if (intersects.length > 0) {
            const chair = intersects[0].object;
            const data = chair.userData;

            // Trigger hover glow/highlight on seat
            if (hoveredChair !== chair) {
                // Restore previous hovered chair color
                if (hoveredChair) {
                    hoveredChair.material.color.setHex(hoveredChair.userData.isOccupied ? 0x4f46e5 : 0x475569);
                }
                hoveredChair = chair;
                // Glow amber/yellow
                chair.material.color.setHex(0xf59e0b);
            }

            // Update Tooltip details (Floating Tray Card)
            if (data.isOccupied && data.student) {
                const s = data.student;
                let prefVal = 0;
                if (currentMajorCode === 'RPL') prefVal = parseFloat(s.rpl_preference);
                else if (currentMajorCode === 'TKJ') prefVal = parseFloat(s.tkj_preference);
                else if (currentMajorCode === 'DKV') prefVal = parseFloat(s.dkv_preference);
                else prefVal = parseFloat(s.mm_preference);

                // Date Formatting
                const dob = new Date(s.birth_date).toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric'});

                document.getElementById('tooltip-name').innerText = s.name;
                document.getElementById('tooltip-reg-subtitle').innerText = s.registration_number;
                document.getElementById('tooltip-bio').innerText = `${s.gender} / ${dob}`;
                document.getElementById('tooltip-score').innerText = `V = ${prefVal.toFixed(4)}`;
                document.getElementById('tooltip-empty').innerText = '';
                
                // Color code avatar border / icon based on gender
                const avatar = document.getElementById('tooltip-avatar-container');
                if (s.gender === 'Perempuan') {
                    avatar.className = "bg-pink-600/30 text-pink-400 p-2 rounded-xl border border-pink-500/20";
                } else {
                    avatar.className = "bg-indigo-600/30 text-indigo-400 p-2 rounded-xl border border-indigo-500/20";
                }

                document.getElementById('tooltip-details').classList.remove('hidden');
                document.getElementById('tooltip-avatar-container').classList.remove('hidden');
            } else {
                // Empty chair details
                document.getElementById('tooltip-name').innerText = 'Kursi Kosong';
                document.getElementById('tooltip-reg-subtitle').innerText = 'Belum Ditempati';
                document.getElementById('tooltip-bio').innerText = '';
                document.getElementById('tooltip-score').innerText = '';
                document.getElementById('tooltip-empty').innerText = `Posisi: Baris ${Math.floor(data.seatIndex / 6) + 1}, Kursi ${(data.seatIndex % 6) + 1}`;
                
                document.getElementById('tooltip-details').classList.add('hidden');
                document.getElementById('tooltip-avatar-container').classList.add('hidden');
            }

            // Position and show tooltip tray
            tooltip.classList.remove('hidden');
            tooltip.style.left = (event.clientX - rect.left + 15) + 'px';
            tooltip.style.top = (event.clientY - rect.top + 15) + 'px';
            
            // Set hover cursor
            renderer.domElement.style.cursor = 'pointer';
        } else {
            // Reset previous hover state
            if (hoveredChair) {
                hoveredChair.material.color.setHex(hoveredChair.userData.isOccupied ? 0x4f46e5 : 0x475569);
                hoveredChair = null;
            }
            tooltip.classList.add('hidden');
            renderer.domElement.style.cursor = 'default';
        }
    }

    // Raycast on click (Still available for complete detail popup)
    function onCanvasClick(event) {
        if (!renderer) return;

        const rect = renderer.domElement.getBoundingClientRect();
        mouse.x = ((event.clientX - rect.left) / rect.width) * 2 - 1;
        mouse.y = -((event.clientY - rect.top) / rect.height) * 2 + 1;

        raycaster.setFromCamera(mouse, camera);
        const intersects = raycaster.intersectObjects(clickableChairs);

        if (intersects.length > 0) {
            const clickedChair = intersects[0].object;
            const data = clickedChair.userData;

            if (data.isOccupied && data.student) {
                const s = data.student;
                
                // Get ranking score based on current major
                let prefVal = 0;
                if (currentMajorCode === 'RPL') prefVal = parseFloat(s.rpl_preference);
                else if (currentMajorCode === 'TKJ') prefVal = parseFloat(s.tkj_preference);
                else if (currentMajorCode === 'DKV') prefVal = parseFloat(s.dkv_preference);
                else prefVal = parseFloat(s.mm_preference);

                // Build detailed criteria markup
                const rawCriteriaHtml = `
                    <div class="grid grid-cols-4 gap-2 text-xs font-semibold py-3 border-t border-b border-slate-200 dark:border-slate-700/80 my-3">
                        <div class="bg-slate-100 dark:bg-slate-900 p-1.5 rounded-lg"><span class="text-[9px] block text-slate-400">MTK</span>${parseInt(s.c1_score)}</div>
                        <div class="bg-slate-100 dark:bg-slate-900 p-1.5 rounded-lg"><span class="text-[9px] block text-slate-400">IPA</span>${parseInt(s.c2_score)}</div>
                        <div class="bg-slate-100 dark:bg-slate-900 p-1.5 rounded-lg"><span class="text-[9px] block text-slate-400">Seni</span>${parseInt(s.c3_score)}</div>
                        <div class="bg-slate-100 dark:bg-slate-900 p-1.5 rounded-lg"><span class="text-[9px] block text-slate-400">Inggris</span>${parseInt(s.c4_score)}</div>
                        <div class="bg-slate-100 dark:bg-slate-900 p-1.5 rounded-lg"><span class="text-[9px] block text-slate-400">Koding</span>${parseInt(s.c5_score)}</div>
                        <div class="bg-slate-100 dark:bg-slate-900 p-1.5 rounded-lg"><span class="text-[9px] block text-slate-400">Hardware</span>${parseInt(s.c6_score)}</div>
                        <div class="bg-slate-100 dark:bg-slate-900 p-1.5 rounded-lg"><span class="text-[9px] block text-slate-400">Desain</span>${parseInt(s.c7_score)}</div>
                        <div class="bg-slate-100 dark:bg-slate-900 p-1.5 rounded-lg"><span class="text-[9px] block text-slate-400">Media</span>${parseInt(s.c8_score)}</div>
                    </div>
                `;

                // Render beautiful SweetAlert2 modal popup
                Swal.fire({
                    title: `<strong>${s.name}</strong>`,
                    icon: 'info',
                    html: `
                        <div class="text-left text-sm space-y-2 text-slate-650 dark:text-slate-350">
                            <div><span class="font-bold">No. Reg:</span> ${s.registration_number}</div>
                            <div><span class="font-bold">Gender:</span> ${s.gender}</div>
                            <div><span class="font-bold">Tanggal Lahir:</span> ${new Date(s.birth_date).toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric'})}</div>
                            <div><span class="font-bold">Skor Preferensi SAW (${currentMajorCode}):</span> <span class="text-indigo-600 dark:text-indigo-400 font-bold">${prefVal.toFixed(4)}</span></div>
                            
                            <h5 class="font-bold text-xs uppercase tracking-wider text-slate-400 mt-4 block">Nilai Kriteria Siswa (C1 - C8):</h5>
                            ${rawCriteriaHtml}
                        </div>
                    `,
                    confirmButtonText: 'Tutup',
                    customClass: {
                        popup: 'bg-white dark:bg-slate-800 text-slate-800 dark:text-white rounded-2xl border border-slate-200 dark:border-slate-700 shadow-xl',
                        title: 'text-lg font-bold text-slate-900 dark:text-white',
                        htmlContainer: 'text-slate-600 dark:text-slate-300',
                        confirmButton: 'px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-sm transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2'
                    },
                    buttonsStyling: false
                });
            }
        }
    }
</script>

<?php
require_once __DIR__ . '/layout/footer.php';
?>
