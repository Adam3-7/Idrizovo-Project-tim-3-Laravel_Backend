<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>КПУ Идризово - Админ Панел</title>
    <link rel="stylesheet" href="{{ asset('css/output.css') }}" />
    <script src="https://kit.fontawesome.com/ea71c7d939.js" crossorigin="anonymous"></script>
</head>
<body class="antialiased font-sans bg-blue-50 text-slate-900 overflow-hidden">

    <!-- Dashboard Layout Wrapper -->
    <div class="flex h-screen w-full">

        <!-- SIDEBAR (Dark Navy) -->
        <aside class="w-64 bg-[#0E1B2F] text-white flex flex-col shadow-2xl z-20">
            <!-- Logo Area -->
            <div class="h-20 flex items-center px-6 border-b border-white/10 gap-3">
                <img src="{{ asset('images/Emblem_of_North_Macedonia_(gold).svg') }}" alt="Грб" class="h-10 w-auto brightness-0 invert">
                <div>
                    <h1 class="font-bold text-sm tracking-wider">КПУ ИДРИЗОВО</h1>
                    <p class="text-[10px] text-blue-300 uppercase tracking-widest">Админ Панел</p>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <p class="px-4 text-[10px] font-semibold text-blue-400 uppercase tracking-wider mb-2 mt-4">Главно мени</p>
                
                <!-- Active Link -->
                <a href="#" class="flex items-center gap-3 px-4 py-3 bg-blue-700 rounded-xl text-sm font-semibold shadow-md transition-all">
                    <i class="fa-solid fa-chart-pie w-5 text-center"></i> Дашборд
                </a>
                
                <!-- Inactive Links -->
                <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-[#172D51] rounded-xl text-sm font-medium text-blue-200 transition-all">
                    <i class="fa-solid fa-users w-5 text-center"></i> Лица во установа
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-[#172D51] rounded-xl text-sm font-medium text-blue-200 transition-all">
                    <i class="fa-solid fa-id-badge w-5 text-center"></i> Вработени
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-[#172D51] rounded-xl text-sm font-medium text-blue-200 transition-all">
                    <i class="fa-solid fa-calendar-check w-5 text-center"></i> Барања за посети
                    <span class="ml-auto bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">12</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-[#172D51] rounded-xl text-sm font-medium text-blue-200 transition-all">
                    <i class="fa-solid fa-building-shield w-5 text-center"></i> Сектори
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-[#172D51] rounded-xl text-sm font-medium text-blue-200 transition-all">
                    <i class="fa-solid fa-file-contract w-5 text-center"></i> Извештаи
                </a>
            </nav>

            <!-- Bottom Settings -->
            <div class="p-4 border-t border-white/10">
                <a href="#" class="flex items-center gap-3 px-4 py-3 hover:bg-[#172D51] rounded-xl text-sm font-medium text-blue-200 transition-all">
                    <i class="fa-solid fa-gear w-5 text-center"></i> Поставки
                </a>
            </div>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <main class="flex-1 flex flex-col h-screen overflow-hidden">
            
            <!-- TOP BAR (White) -->
            <header class="h-20 bg-white flex items-center justify-between px-8 shadow-sm z-10">
                <!-- Search -->
                <div class="relative w-96">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" placeholder="Пребарај затвореник, вработен или број..." class="w-full bg-blue-50 border-none rounded-full py-2.5 pl-12 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 text-slate-700">
                </div>

                <!-- Admin Profile & Notifications -->
                <div class="flex items-center gap-6">
                    <button class="relative text-gray-400 hover:text-blue-700 transition">
                        <i class="fa-regular fa-bell text-xl"></i>
                        <span class="absolute -top-1 -right-1 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white"></span>
                    </button>
                    
                    <div class="flex items-center gap-3 border-l pl-6">
                        <div class="text-right hidden md:block">
                            <p class="text-sm font-bold text-slate-800">М-р ...</p>
                            <p class="text-[10px] font-semibold text-blue-500 uppercase tracking-wide">Администратор</p>
                        </div>
                        <!-- Placeholder Avatar -->
                        <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-blue-700 to-blue-400 flex items-center justify-center text-white font-bold shadow-md">
                            ЗЈ
                        </div>
                    </div>
                </div>
            </header>

            <!-- SCROLLABLE PAGE CONTENT -->
            <div class="flex-1 overflow-y-auto p-8">
                
                <div class="flex justify-between items-end mb-8">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900">Дневен Преглед</h2>
                        <p class="text-sm text-slate-500 mt-1">Вторник, 5 Мај 2026</p>
                    </div>
                    <button class="bg-blue-700 hover:bg-blue-800 text-white px-5 py-2.5 rounded-lg text-sm font-semibold shadow-md transition flex items-center gap-2">
                        <i class="fa-solid fa-plus"></i> Нов Запис
                    </button>
                </div>

                <!-- 4 STATS CARDS -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Card 1 -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-blue-100 flex items-center gap-5">
                        <div class="w-14 h-14 rounded-full bg-blue-50 flex items-center justify-center text-blue-700 text-2xl shrink-0">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Вкупно Лица</p>
                            <h3 class="text-2xl font-extrabold text-slate-800">1,248</h3>
                        </div>
                    </div>
                    <!-- Card 2 -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-blue-100 flex items-center gap-5">
                        <div class="w-14 h-14 rounded-full bg-green-50 flex items-center justify-center text-green-600 text-2xl shrink-0">
                            <i class="fa-solid fa-bed"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Слободни Места</p>
                            <h3 class="text-2xl font-extrabold text-slate-800">42</h3>
                        </div>
                    </div>
                    <!-- Card 3 -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-blue-100 flex items-center gap-5">
                        <div class="w-14 h-14 rounded-full bg-orange-50 flex items-center justify-center text-orange-500 text-2xl shrink-0">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Барања за Посета</p>
                            <h3 class="text-2xl font-extrabold text-slate-800">12</h3>
                        </div>
                    </div>
                    <!-- Card 4 -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-blue-100 flex items-center gap-5">
                        <div class="w-14 h-14 rounded-full bg-purple-50 flex items-center justify-center text-purple-600 text-2xl shrink-0">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Персонал на Смена</p>
                            <h3 class="text-2xl font-extrabold text-slate-800">86</h3>
                        </div>
                    </div>
                </div>

                <!-- DATA TABLE SECTION -->
                <div class="bg-white rounded-2xl shadow-sm border border-blue-100 overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-white">
                        <h3 class="font-bold text-slate-800">Последни Барања за Посета</h3>
                        <a href="#" class="text-sm font-semibold text-blue-600 hover:text-blue-800">Види ги сите <i class="fa-solid fa-arrow-right ml-1 text-xs"></i></a>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-blue-50/50 text-[11px] uppercase tracking-wider text-slate-500 border-b border-gray-100">
                                    <th class="px-6 py-4 font-semibold">Име и Презиме (Посетител)</th>
                                    <th class="px-6 py-4 font-semibold">Лице за Посета</th>
                                    <th class="px-6 py-4 font-semibold">Датум</th>
                                    <th class="px-6 py-4 font-semibold">Врска</th>
                                    <th class="px-6 py-4 font-semibold text-right">Статус</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm text-slate-700">
                                <tr class="border-b border-gray-50 hover:bg-blue-50/30 transition">
                                    <td class="px-6 py-4 font-medium text-slate-900">Горан Трајковски</td>
                                    <td class="px-6 py-4 text-slate-500">Блок Ц - Ќелија 12</td>
                                    <td class="px-6 py-4">06 Мај 2026, 14:00</td>
                                    <td class="px-6 py-4">Брат</td>
                                    <td class="px-6 py-4 text-right">
                                        <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-bold tracking-wide">Во Очекување</span>
                                    </td>
                                </tr>
                                <tr class="border-b border-gray-50 hover:bg-blue-50/30 transition">
                                    <td class="px-6 py-4 font-medium text-slate-900">Елена Петровска</td>
                                    <td class="px-6 py-4 text-slate-500">Блок А - Ќелија 04</td>
                                    <td class="px-6 py-4">07 Мај 2026, 10:30</td>
                                    <td class="px-6 py-4">Сопруга</td>
                                    <td class="px-6 py-4 text-right">
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold tracking-wide">Одобрено</span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-blue-50/30 transition">
                                    <td class="px-6 py-4 font-medium text-slate-900">Адвокатска Комора (М.И.)</td>
                                    <td class="px-6 py-4 text-slate-500">Притвор - Соба 2</td>
                                    <td class="px-6 py-4">06 Мај 2026, 09:00</td>
                                    <td class="px-6 py-4">Адвокат</td>
                                    <td class="px-6 py-4 text-right">
                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold tracking-wide">Одбиено</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>
    </div>

</body>
</html>
