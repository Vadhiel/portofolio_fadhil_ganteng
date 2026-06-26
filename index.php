<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Profesional | Fadhil, S.Pd.</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #fcfaf7;
            color: #334155;
            scroll-behavior: smooth;
        }

        .chart-container {
            position: relative;
            width: 100%;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            height: 300px;
            max-height: 400px;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .nav-link.active {
            color: #92400e;
            border-bottom: 2px solid #92400e;
        }

        .experience-card {
            transition: all 0.3s ease;
        }

        .experience-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="overflow-x-hidden">

    <!-- Chosen Palette: Warm Professional Neutral (Cream, Slate, Amber) -->
    <!-- Application Structure Plan: 
        Desain menggunakan pendekatan 'Digital Resume Dashboard'. 
        1. Header: Perkenalan singkat dan profil Cumlaude.
        2. Insights Section: Visualisasi Radar untuk menyeimbangkan 3 pilar utama (Tech, Admin, Service).
        3. Experience Explorer: Navigasi berbasis kategori untuk memfilter riwayat kerja sesuai minat rekruter.
        4. Skill Matrix: Visualisasi bar chart untuk tools teknis.
        5. Certification Hub: List interaktif dengan penekanan pada klaster kompetensi.
        Struktur ini dipilih karena Fadhil memiliki pengalaman yang sangat beragam (Hybrid Profile). Pendekatan dashboard memudahkan rekruter melihat 'Big Picture' sebelum masuk ke detail.
    -->
    <!-- Visualization & Content Choices: 
        - Radar Chart (Chart.js): Menunjukkan keseimbangan kompetensi antara TI, Administrasi, dan Pelayanan.
        - Horizontal Bar Chart (Chart.js): Visualisasi penguasaan tools teknis (SQL, Office, Design).
        - Interactive Grid: Menampilkan pengalaman kerja dengan filter kategori (TI, Admin, Retail).
        - Iconography: Menggunakan Unicode untuk representasi visual tanpa SVG.
        - CONFIRMATION: NO SVG graphics used. NO Mermaid JS used.
    -->

    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 glass-card shadow-sm">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <span class="font-bold text-xl tracking-tight text-amber-900">Fadhil<span class="font-light">.Profile</span></span>
            <div class="hidden md:flex space-x-8 text-sm font-medium">
                <a href="#home" class="nav-link">Beranda</a>
                <a href="#kompetensi" class="nav-link">Kompetensi</a>
                <a href="#pengalaman" class="nav-link">Pengalaman</a>
                <a href="#sertifikasi" class="nav-link">Sertifikasi</a>
            </div>
            <a href="mailto:fadhillbachtiarys@gmail.com" class="bg-amber-800 text-white px-5 py-2 rounded-full text-sm hover:bg-amber-900 transition">Kontak Saya</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="pt-32 pb-20 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <div class="inline-block px-4 py-1.5 mb-6 text-xs font-semibold tracking-widest uppercase bg-amber-100 text-amber-800 rounded-full">
                S1 Pendidikan Teknologi Informasi • Cumlaude
            </div>
            <h1 class="text-4xl md:text-6xl font-bold text-slate-900 mb-6 leading-tight">
                Menghubungkan <span class="text-amber-700">Teknologi</span> dengan <span class="text-amber-700">Pelayanan Publik</span>.
            </h1>
            <p class="text-lg text-slate-600 mb-10 max-w-2xl mx-auto leading-relaxed">
                Lulusan UIN Ar-Raniry yang berfokus pada analisis data, administrasi sistem, dan pelayanan prima. Berpengalaman dalam mengelola data kompleks dan berinteraksi langsung dengan masyarakat di berbagai sektor industri.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <div class="flex items-center space-x-2 text-sm text-slate-500">
                    <span>📍 Banda Aceh, Indonesia</span>
                </div>
                <div class="flex items-center space-x-2 text-sm text-slate-500">
                    <span>📱 082259397153</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Competency Insights -->
    <section id="kompetensi" class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <div class="mb-12">
                <h2 class="text-3xl font-bold text-slate-900 mb-4">Analisis Kompetensi</h2>
                <p class="text-slate-600">Visualisasi profil hibrida yang menggabungkan kecakapan teknis TI dengan pengalaman operasional di lapangan.</p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="chart-container">
                    <canvas id="radarChart"></canvas>
                </div>
                <div class="space-y-6">
                    <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100">
                        <h3 class="font-bold text-lg text-amber-800 mb-2">Pilar Utama Profil</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Profil Fadhil tidak hanya terbatas pada satu bidang. Radar di samping menunjukkan kekuatan seimbang antara kemampuan *Data/TI* (SQL, Web), *Administrasi* (UKL-UPL, Polda Aceh), dan *Hospitality* (BSI, Matahari). Keseimbangan ini menjadikannya kandidat ideal untuk peran yang membutuhkan manajemen data sekaligus interaksi publik.
                        </p>
                    </div>
                    <div class="chart-container">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Experience Section -->
    <section id="pengalaman" class="py-20">
        <div class="max-w-6xl mx-auto px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                <div>
                    <h2 class="text-3xl font-bold text-slate-900 mb-4">Riwayat Pengalaman</h2>
                    <p class="text-slate-600">Eksplorasi jejak profesional melalui berbagai peran strategis.</p>
                </div>
                <div class="flex bg-slate-200 p-1 rounded-lg text-xs font-semibold">
                    <button onclick="filterExperience('all')" class="filter-btn px-4 py-2 rounded-md bg-white shadow-sm text-slate-900" id="btn-all">Semua</button>
                    <button onclick="filterExperience('tech')" class="filter-btn px-4 py-2 rounded-md text-slate-600" id="btn-tech">Teknologi/IT</button>
                    <button onclick="filterExperience('service')" class="filter-btn px-4 py-2 rounded-md text-slate-600" id="btn-service">Pelayanan</button>
                </div>
            </div>

            <div id="experience-grid" class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Data will be populated by JS -->
            </div>
        </div>
    </section>

    <!-- Education & Training -->
    <section id="sertifikasi" class="py-20 bg-amber-900 text-white">
        <div class="max-w-6xl mx-auto px-6">
            <div class="mb-12">
                <h2 class="text-3xl font-bold mb-4">Sertifikasi & Pelatihan</h2>
                <p class="text-amber-200">Pengembangan diri berkelanjutan untuk menjaga relevansi keahlian.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="space-y-4">
                    <div class="flex items-center space-x-3 mb-6">
                        <span class="text-2xl">💻</span>
                        <h3 class="text-xl font-bold">Teknologi & Data</h3>
                    </div>
                    <ul class="space-y-3 text-sm text-amber-100">
                        <li class="flex items-start"><span class="mr-2">▹</span> Basic SQL II (PBK)</li>
                        <li class="flex items-start"><span class="mr-2">▹</span> SQL with AI Implementation</li>
                        <li class="flex items-start"><span class="mr-2">▹</span> Database Administration Specialist</li>
                        <li class="flex items-start"><span class="mr-2">▹</span> App Management & Data Evaluation</li>
                    </ul>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center space-x-3 mb-6">
                        <span class="text-2xl">👥</span>
                        <h3 class="text-xl font-bold">Kepemimpinan</h3>
                    </div>
                    <ul class="space-y-3 text-sm text-amber-100">
                        <li class="flex items-start"><span class="mr-2">▹</span> Basic Leadership for Gen Z</li>
                        <li class="flex items-start"><span class="mr-2">▹</span> Social Influence at Workplace</li>
                        <li class="flex items-start"><span class="mr-2">▹</span> Management Communication & PR</li>
                    </ul>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center space-x-3 mb-6">
                        <span class="text-2xl">🏛️</span>
                        <h3 class="text-xl font-bold">Administrasi Publik</h3>
                    </div>
                    <ul class="space-y-3 text-sm text-amber-100">
                        <li class="flex items-start"><span class="mr-2">▹</span> Digitalization of Daily Reporting</li>
                        <li class="flex items-start"><span class="mr-2">▹</span> Collaborative Data Governance</li>
                        <li class="flex items-start"><span class="mr-2">▹</span> Hospitality & Service Excellence</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 bg-white text-center border-t border-slate-100">
        <p class="text-sm text-slate-500">© 2024 Fadhil, S.Pd. • Portofolio Digital Interaktif</p>
        <p class="text-xs text-slate-400 mt-2 italic">Dibuat untuk merepresentasikan keahlian TI, Administrasi, dan Pelayanan Prima.</p>
    </footer>

    <script>
        // Data Experience
        const experiences = [
            {
                title: "Digitalisasi Sistem Pelaporan",
                company: "Polda Aceh (Magang)",
                period: "2024",
                category: "tech",
                desc: "Merancang mockup dan menganalisis sistem pelaporan harian personel untuk efisiensi birokrasi.",
                icon: "🛡️"
            },
            {
                title: "Agent BSI",
                company: "PT Bank Syariah Indonesia Tbk",
                period: "2024 - 2025",
                category: "service",
                desc: "Mengelola transaksi keuangan harian, rekonsiliasi kas, dan menjaga kerahasiaan data nasabah.",
                icon: "🏦"
            },
            {
                title: "Konsultan Lingkungan",
                company: "Remote Work",
                period: "2025 - 2026",
                category: "admin",
                desc: "Menyusun dokumen teknis UKL-UPL dan mengelola database administrasi proyek via Excel.",
                icon: "📄"
            },
            {
                title: "Guru TIK",
                company: "Instansi Sekolah",
                period: "2025",
                category: "tech",
                desc: "Mengajar materi teknologi, logika pemrograman dasar, dan manajemen kelas interaktif.",
                icon: "👨‍🏫"
            },
            {
                title: "Sales & Administrasi",
                company: "Matahari Dept. Store",
                period: "2025 - 2026",
                category: "service",
                desc: "Rekonsiliasi inventaris stok fisik vs sistem dan melayani ratusan pelanggan harian.",
                icon: "🛍️"
            },
            {
                title: "Staf Toko Perabotan",
                company: "Local Retail",
                period: "2019 - 2024",
                category: "service",
                desc: "Konsultasi tata letak ruang, pengukuran dimensi presisi, dan stock opname bulanan.",
                icon: "🏠"
            }
        ];

        // Initialization
        window.onload = function() {
            initRadarChart();
            initBarChart();
            renderExperiences('all');
        };

        // Render Experience Cards
        function renderExperiences(filter) {
            const container = document.getElementById('experience-grid');
            container.innerHTML = '';
            
            const filtered = filter === 'all' ? experiences : experiences.filter(exp => exp.category === filter);
            
            filtered.forEach(exp => {
                const card = document.createElement('div');
                card.className = "experience-card glass-card p-6 rounded-2xl flex flex-col h-full";
                card.innerHTML = `
                    <div class="text-3xl mb-4">${exp.icon}</div>
                    <div class="mb-4">
                        <span class="text-xs font-bold text-amber-700 uppercase tracking-wider">${exp.period}</span>
                        <h3 class="text-xl font-bold text-slate-900 mt-1">${exp.title}</h3>
                        <p class="text-sm font-medium text-slate-500">${exp.company}</p>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed flex-grow">${exp.desc}</p>
                `;
                container.appendChild(card);
            });

            // Update UI filter buttons
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('bg-white', 'shadow-sm', 'text-slate-900');
                btn.classList.add('text-slate-600');
            });
            const activeBtn = document.getElementById(btn-${filter});
            activeBtn.classList.remove('text-slate-600');
            activeBtn.classList.add('bg-white', 'shadow-sm', 'text-slate-900');
        }

        function filterExperience(type) {
            renderExperiences(type);
        }

        // Charts Logic
        function initRadarChart() {
            const ctx = document.getElementById('radarChart').getContext('2d');
            new Chart(ctx, {
                type: 'radar',
                data: {
                    labels: ['TI & Data', 'Administrasi', 'Pelayanan Publik', 'Leadership', 'Komunikasi', 'Analisis'],
                    datasets: [{
                        label: 'Keseimbangan Kompetensi',
                        data: [90, 85, 95, 80, 88, 85],
                        backgroundColor: 'rgba(146, 64, 14, 0.2)',
                        borderColor: 'rgba(146, 64, 14, 1)',
                        borderWidth: 2,
                        pointBackgroundColor: 'rgba(146, 64, 14, 1)'
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    scales: {
                        r: {
                            beginAtZero: true,
                            max: 100,
                            ticks: { display: false }
                        }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }

        function initBarChart() {
            const ctx = document.getElementById('barChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['SQL', 'MS Excel', 'Figma', 'HTML/CSS', 'Public Speaking'],
                    datasets: [{
                        label: 'Penguasaan Tools',
                        data: [85, 95, 75, 80, 90],
                        backgroundColor: '#d97706',
                        borderRadius: 8
                    }]
                },
                options: {
                    indexAxis: 'y',
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: { max: 100, display: false },
                        y: { grid: { display: false } }
                    }
                }
            });
        }
    </script>
</body>
</html>