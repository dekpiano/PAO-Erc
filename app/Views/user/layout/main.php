<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'กองการศึกษา ศาสนา และวัฒนธรรม อบจ.นครสวรรค์' ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= base_url('assets/images/logo-pao.png') ?>">

    <!-- SEO & Social Media Meta Tags -->
    <meta name="description"
        content="<?= isset($news['news_content']) ? mb_substr(strip_tags($news['news_content']), 0, 160) : (isset($scholarship['sch_content']) ? mb_substr(strip_tags($scholarship['sch_content']), 0, 160) : 'ข่าวสารประชาสัมพันธ์ กองการศึกษา ศาสนา และวัฒนธรรม องค์การบริหารส่วนจังหวัดนครสวรรค์') ?>">
    <meta name="keywords"
        content="อบจ.นครสวรรค์, กองการศึกษา, ทุนการศึกษา, จองคิวออนไลน์, นครสวรรค์, ข่าวประชาสัมพันธ์">
    <meta name="author" content="องค์การบริหารส่วนจังหวัดนครสวรรค์">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="<?= isset($news['news_content']) ? 'article' : 'website' ?>">
    <meta property="og:url" content="<?= current_url() ?>">
    <meta property="og:title" content="<?= $title ?? 'กองการศึกษา ศาสนา และวัฒนธรรม อบจ.นครสวรรค์' ?>">
    <meta property="og:description"
        content="<?= isset($news['news_content']) ? mb_substr(strip_tags($news['news_content']), 0, 160) : (isset($scholarship['sch_content']) ? mb_substr(strip_tags($scholarship['sch_content']), 0, 160) : 'ระบบจองคิวออนไลน์และข่าวสารประชาสัมพันธ์ กองการศึกษา ศาสนา และวัฒนธรรม องค์การบริหารส่วนจังหวัดนครสวรรค์') ?>">
    <meta property="og:image"
        content="<?= isset($news['news_cover']) && $news['news_cover'] ? base_url('uploads/news/covers/' . $news['news_cover']) : (isset($scholarship['sch_cover']) && $scholarship['sch_cover'] ? base_url('uploads/scholarships/covers/' . $scholarship['sch_cover']) : base_url('assets/images/logo-pao.png')) ?>">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image" />
    <meta property="twitter:url" content="<?= current_url() ?>">
    <meta property="twitter:title" content="<?= $title ?? 'กองการศึกษา ศาสนา และวัฒนธรรม อบจ.นครสวรรค์' ?>">
    <meta property="twitter:description"
        content="<?= isset($news['news_content']) ? mb_substr(strip_tags($news['news_content']), 0, 160) : (isset($scholarship['sch_content']) ? mb_substr(strip_tags($scholarship['sch_content']), 0, 160) : 'ระบบจองคิวออนไลน์และข่าวสารประชาสัมพันธ์ กองการศึกษา ศาสนา และวัฒนธรรม องค์การบริหารส่วนจังหวัดนครสวรรค์') ?>">
    <meta property="twitter:image"
        content="<?= isset($news['news_cover']) && $news['news_cover'] ? base_url('uploads/news/covers/' . $news['news_cover']) : (isset($scholarship['sch_cover']) && $scholarship['sch_cover'] ? base_url('uploads/scholarships/covers/' . $scholarship['sch_cover']) : base_url('assets/images/logo-pao.png')) ?>">

    <!-- Google Fonts: K2D -->
    <link href="https://fonts.googleapis.com/css2?family=K2D:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Flatpickr (Thai Buddhist Era support) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/th.js"></script>

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --secondary: #f59e0b;
        }

        body {
            font-family: 'K2D', sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }

        .hero-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        }

        .card-shadow {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
        }

        .premium-btn {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .premium-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 20px -5px rgba(37, 99, 235, 0.3);
        }

        /* SweetAlert2 Always on Top */
        .swal2-container { z-index: 9999999 !important; }
        .swal2-popup { z-index: 10000000 !important; }
        .swal2-backdrop-show { z-index: 9999999 !important; }
    </style>
</head>

<body class="antialiased">

    <!-- Navigation -->
    <nav class="glass-nav fixed top-0 left-0 right-0 z-[70]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="<?= base_url('/') ?>" class="flex items-center gap-2 sm:gap-3 group">
                    <div
                        class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg group-hover:bg-blue-700 transition-colors">
                        <i data-lucide="graduation-cap" class="w-6 h-6 sm:w-7 sm:h-7"></i>
                    </div>
                    <div>
                        <h1
                            class="text-[13px] min-[375px]:text-sm sm:text-lg font-extrabold text-blue-900 leading-none whitespace-nowrap group-hover:text-blue-700 transition-colors">
                            กองการศึกษา ศาสนา และวัฒนธรรม</h1>
                        <p
                            class="text-[8px] sm:text-[10px] text-blue-600 font-semibold uppercase tracking-widest mt-1 group-hover:text-blue-800 transition-colors">
                            อบจ.นครสวรรค์ | PAO NAKHONSAWAN</p>
                    </div>
                </a>

                <div class="hidden md:flex items-center gap-8">
                    <a href="<?= base_url('/') ?>"
                        class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition-colors">หน้าแรก</a>
                    <a href="<?= base_url('news') ?>"
                        class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition-colors">ข่าวสาร</a>

                    <!-- Activities Dropdown -->
                    <div class="relative group">
                        <button
                            class="flex items-center gap-1 text-sm font-semibold text-slate-600 hover:text-blue-600 transition-colors py-2">
                            กิจกรรม <i data-lucide="chevron-down" class="w-4 h-4"></i>
                        </button>
                        <div
                            class="absolute top-full left-0 w-64 bg-white border border-slate-100 rounded-2xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 overflow-hidden transform origin-top group-hover:translate-y-0 translate-y-2 p-1.5 space-y-1">
                            <a href="<?= base_url('sports') ?>"
                                class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold text-emerald-800 bg-emerald-50/60 hover:bg-emerald-100/80 rounded-xl transition-colors">
                                <i data-lucide="trophy" class="w-4 h-4 text-emerald-600"></i>
                                <span>กีฬา อบจ.นครสวรรค์ เกมส์</span>
                            </a>
                            <a href="https://erc.nsnpao.go.th/anuban-paogames/" target="_blank" rel="noopener noreferrer"
                                class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition-colors">
                                <i data-lucide="puzzle" class="w-4 h-4 text-pink-500"></i>
                                <span>กีฬาอนุบาล อบจ. เกมส์</span>
                            </a>
                            <a href="<?= base_url('forms') ?>"
                                class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition-colors">
                                <i data-lucide="file-check-2" class="w-4 h-4 text-blue-500"></i>
                                <span>แบบสอบถาม & เกียรติบัตร</span>
                            </a>
                            <a href="<?= base_url('science-week') ?>"
                                class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition-colors">
                                <i data-lucide="orbit" class="w-4 h-4 text-purple-500"></i>
                                <span>สัปดาห์วิทยาศาสตร์</span>
                            </a>
                            <a href="<?= base_url('/#scholarships') ?>"
                                class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition-colors">
                                <i data-lucide="graduation-cap" class="w-4 h-4 text-amber-500"></i>
                                <span>ทุนการศึกษา</span>
                            </a>
                        </div>
                    </div>

                    <a href="<?= base_url('personnel') ?>"
                        class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition-colors">ทำเนียบบุคลากร</a>
                    <a href="#"
                        class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition-colors">ดาวน์โหลด</a>
                    <a href="<?= base_url('staff') ?>"
                        class="px-5 py-2.5 bg-blue-600 text-white rounded-full text-sm font-bold premium-btn">
                        สำหรับบุคลากร
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button id="mobile-menu-btn" class="p-2 text-slate-600">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden fixed inset-0 z-[60] bg-white pt-24 px-6 overflow-y-auto">
        <div class="flex flex-col gap-6 animate-[fadeIn_0.3s_ease-out]">
            <a href="<?= base_url('/') ?>"
                class="text-xl font-bold text-slate-800 border-b border-slate-50 pb-4 flex items-center justify-between">
                หน้าแรก <i data-lucide="chevron-right" class="w-5 h-5 text-slate-300"></i>
            </a>
            <a href="<?= base_url('news') ?>"
                class="text-xl font-bold text-slate-800 border-b border-slate-50 pb-4 flex items-center justify-between">
                ข่าวสาร <i data-lucide="chevron-right" class="w-5 h-5 text-slate-300"></i>
            </a>

            <!-- Mobile Activities Dropdown -->
            <div class="border-b border-slate-50 pb-4">
                <button id="mobile-submenu-btn" class="w-full text-xl font-bold text-slate-800 flex items-center justify-between py-2 focus:outline-none">
                    กิจกรรม <i data-lucide="chevron-down" class="w-5 h-5 text-slate-300 transition-transform duration-300"></i>
                </button>
                <div id="mobile-submenu" class="hidden pl-4 space-y-4 mt-4 transition-all duration-300">
                    <a href="<?= base_url('sports') ?>"
                        class="text-lg font-bold text-emerald-700 flex items-center justify-between">
                        <span class="flex items-center gap-2">
                            <i data-lucide="trophy" class="w-4 h-4 text-amber-500"></i>
                            <span>กีฬา อบจ.นครสวรรค์ เกมส์</span>
                        </span>
                        <i data-lucide="chevron-right" class="w-5 h-5 text-slate-300"></i>
                    </a>
                    <a href="https://erc.nsnpao.go.th/anuban-paogames/" target="_blank" rel="noopener noreferrer"
                        class="text-lg font-bold text-pink-700 flex items-center justify-between">
                        <span class="flex items-center gap-2">
                            <i data-lucide="puzzle" class="w-4 h-4 text-pink-500"></i>
                            <span>กีฬาอนุบาล อบจ. เกมส์</span>
                        </span>
                        <i data-lucide="chevron-right" class="w-5 h-5 text-slate-300"></i>
                    </a>
                    <a href="<?= base_url('forms') ?>"
                        class="text-lg font-bold text-slate-600 flex items-center justify-between">
                        แบบสอบถาม & เกียรติบัตร <i data-lucide="chevron-right" class="w-5 h-5 text-slate-300"></i>
                    </a>
                    <a href="<?= base_url('science-week') ?>"
                        class="text-lg font-bold text-slate-600 flex items-center justify-between">
                        กิจกรรมสัปดาห์วิทยาศาสตร์ <i data-lucide="chevron-right" class="w-5 h-5 text-slate-300"></i>
                    </a>
                    <a href="<?= base_url('/#scholarships') ?>"
                        class="text-lg font-bold text-slate-600 flex items-center justify-between">
                        ทุนการศึกษา <i data-lucide="chevron-right" class="w-5 h-5 text-slate-300"></i>
                    </a>
                </div>
            </div>

            <a href="<?= base_url('personnel') ?>"
                class="text-xl font-bold text-slate-800 border-b border-slate-50 pb-4 flex items-center justify-between">
                ทำเนียบบุคลากร <i data-lucide="chevron-right" class="w-5 h-5 text-slate-300"></i>
            </a>
            <a href="#"
                class="text-xl font-bold text-slate-800 border-b border-slate-50 pb-4 flex items-center justify-between">
                ดาวน์โหลด <i data-lucide="chevron-right" class="w-5 h-5 text-slate-300"></i>
            </a>
            <a href="<?= base_url('staff') ?>"
                class="w-full py-5 bg-blue-600 text-white rounded-[2rem] text-center font-black shadow-xl shadow-blue-100 flex items-center justify-center gap-3 mt-4">
                <i data-lucide="user" class="w-6 h-6"></i> สำหรับบุคลากร
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <main class="pt-20">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-white pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1">
                    <div class="flex items-center gap-3 mb-6">
                        <img src="<?= base_url('assets/images/logo-pao.png') ?>" class="w-10 h-10 object-contain">
                        <h2 class="text-lg font-bold">กองการศึกษา ศาสนา และวัฒนธรรม</h2>
                    </div>
                    <p class="text-slate-400 text-xs leading-relaxed">
                        องค์การบริหารส่วนจังหวัดนครสวรรค์ มุ่งมั่นพัฒนาการศึกษาไทย
                    </p>
                </div>
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider mb-6 text-slate-200">หน่วยงานที่เกี่ยวข้อง
                    </h3>
                    <ul class="space-y-4 text-sm text-slate-400">
                        <li><a href="https://www.nakhonsawanpao.go.th" target="_blank"
                                class="hover:text-white transition-colors flex items-center gap-2 italic">อบจ.นครสวรรค์
                                <i data-lucide="external-link" class="w-3 h-3"></i></a></li>
                        <li><a href="https://www.skj.ac.th" target="_blank"
                                class="hover:text-white transition-colors flex items-center gap-2 italic">รร.สวนกุหลาบฯ
                                (จิรประวัติ) <i data-lucide="external-link" class="w-3 h-3"></i></a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider mb-6 text-slate-200">เข้าถึงข้อมูล</h3>
                    <ul class="space-y-4 text-sm text-slate-400">
                        <li><a href="<?= base_url('news?category=ข่าวประชาสัมพันธ์') ?>"
                                class="hover:text-white transition-colors">ข่าวประชาสัมพันธ์</a></li>
                        <li><a href="<?= base_url('personnel') ?>"
                                class="hover:text-white transition-colors">ทำเนียบบุคลากร</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider mb-6 text-slate-200">สำหรับเจ้าหน้าที่</h3>
                    <ul class="space-y-4 text-sm text-slate-400">
                        <li><a href="<?= base_url('staff/attendance') ?>"
                                class="hover:text-white transition-colors font-bold text-blue-400">ลงชื่อเข้างาน</a>
                        </li>
                        <li><a href="<?= base_url('staff') ?>"
                                class="hover:text-white transition-colors">ระบบจัดการหลังบ้าน</a></li>
                    </ul>
                </div>
            </div>

            <div
                class="border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-slate-500 font-medium">
                <div>&copy; <?= date('Y') ?> กองการศึกษา ศาสนา และวัฒนธรรม องค์การบริหารส่วนจังหวัดนครสวรรค์ (อบจ.นว)
                </div>
                <div class="flex items-center gap-1">
                    <span>Developed by</span>
                    <a href="https://erc.nsnpao.go.th/itsupport/portfolio" target="_blank"
                        class="text-blue-400 hover:text-blue-300 transition-colors font-bold flex items-center gap-1">
                        <i data-lucide="music" class="w-3 h-3"></i> Dekpiano
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        // Mobile Menu Toggle
        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        // Mobile Submenu Toggle
        const submenuBtn = document.getElementById('mobile-submenu-btn');
        const submenu = document.getElementById('mobile-submenu');

        if (submenuBtn && submenu) {
            submenuBtn.addEventListener('click', () => {
                const isHidden = submenu.classList.toggle('hidden');
                const icon = submenuBtn.querySelector('i');
                if (icon) {
                    if (isHidden) {
                        icon.style.transform = 'rotate(0deg)';
                    } else {
                        icon.style.transform = 'rotate(180deg)';
                    }
                }
            });
        }

        if (menuBtn && mobileMenu) {
            const menuBtnIcon = menuBtn.querySelector('i');

            menuBtn.addEventListener('click', () => {
                const isHidden = mobileMenu.classList.toggle('hidden');
                document.body.classList.toggle('overflow-hidden'); // Prevent scrolling

                // Reset submenu if main menu is closed
                if (isHidden && submenu) {
                    submenu.classList.add('hidden');
                    const icon = submenuBtn.querySelector('i');
                    if (icon) icon.style.transform = 'rotate(0deg)';
                }

                if (menuBtnIcon) {
                    if (isHidden) {
                        menuBtnIcon.setAttribute('data-lucide', 'menu');
                    } else {
                        menuBtnIcon.setAttribute('data-lucide', 'x');
                    }
                    lucide.createIcons();
                }
            });
        }

        // Global Loading for All Submit Buttons
        document.addEventListener('submit', function (e) {
            const form = e.target;
            const submitBtn = e.submitter || form.querySelector('button[type="submit"]');

            if (submitBtn && !submitBtn.hasAttribute('data-no-loading')) {
                if (form.checkValidity()) {
                    setTimeout(() => {
                        submitBtn.disabled = true;
                        submitBtn.classList.add('opacity-80', 'cursor-not-allowed', 'pointer-events-none');
                        submitBtn.innerHTML = `
                            <div class="flex items-center justify-center gap-2">
                                <svg class="animate-spin h-4 w-4 text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span>กำลังประมวลผล...</span>
                            </div>
                        `;
                    }, 0);
                }
            }
        });

        // Global Flatpickr Thai Buddhist Era (พ.ศ.) Helper
        function applyBE(instance) {
            if (!instance) return;
            
            // 1. แปลงปีใน Header ของ Calendar Container (ทั้ง input .cur-year และ numInputWrapper)
            if (instance.calendarContainer) {
                const yearInputs = instance.calendarContainer.querySelectorAll(".cur-year");
                yearInputs.forEach(y => {
                    let val = parseInt(y.value);
                    if (val > 0 && val < 2400) {
                        y.value = val + 543;
                    }
                });
            }

            // 2. แปลงปีในช่องกรอก (altInput) ให้เป็น พ.ศ.
            if (instance.altInput) {
                let dateToUse = null;
                if (instance.selectedDates && instance.selectedDates.length > 0) {
                    dateToUse = instance.selectedDates[0];
                } else if (instance.input && instance.input.value) {
                    let parsed = new Date(instance.input.value.replace(/-/g, '/'));
                    if (!isNaN(parsed.getTime())) {
                        dateToUse = parsed;
                    }
                }

                if (dateToUse) {
                    const day = dateToUse.getDate().toString().padStart(2, '0');
                    const month = (dateToUse.getMonth() + 1).toString().padStart(2, '0');
                    const year = dateToUse.getFullYear() + 543;
                    instance.altInput.value = `${day}/${month}/${year}`;
                }
            }
        }
    </script>
</body>
</html>
