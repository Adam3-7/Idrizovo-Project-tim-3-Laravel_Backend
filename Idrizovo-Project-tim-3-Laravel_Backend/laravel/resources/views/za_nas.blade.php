<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>За нас</title>
        <link rel="stylesheet" href="{{ asset('css/output.css') }}" />
        <script src="https://kit.fontawesome.com/ea71c7d939.js" crossorigin="anonymous"></script>
    </head>
    <body class="antialiased text-gray-800 bg-white overflow-x-hidden">

        <!-- top nav -->
        <header class="w-full text-white font-sans shadow-md relative z-50">
            <!-- contact bar (hidden on mobile) -->
            <div class="bg-blue-700 hidden md:flex justify-around py-2 px-4 md:px-10 border-b border-blue-400/20 text-sm">
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-phone-volume"></i>
                        <span>02 25 80 312</span>
                    </div>
                </div>
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-2">
                        <i class="fa-regular fa-envelope"></i>
                        <span>kpuidrizovo@kpuidrizovo.gov.mk</span>
                    </div>
                </div>
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>ул.1 колонија Идризово бр.4А</span>
                    </div>
                </div>
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-globe"></i>
                    </div>
                </div>
            </div>
    
            <!-- main header area -->
            <div class="bg-blue-700 py-4 px-4 md:px-10">
                <div class="max-w-7xl mx-auto flex justify-between items-center">
                    
                    <!-- logo -->
                    <div class="shrink-0">
                        <img src="{{ asset('images/Emblem_of_North_Macedonia_(gold).svg') }}" alt="Logo" class="h-10 md:h-12 w-auto brightness-0 invert">
                    </div>
    
                    <!-- desktop links -->
                    <nav class="hidden lg:flex items-center space-x-16 font-semibold">
                        <a href="{{ route('home') }}" class="pb-1">Дома</a>
                        <a href="{{ route('za_nas') }}" class="hover:text-gray-200">За нас</a>
                        <div class="group relative flex items-center gap-1 cursor-pointer hover:text-gray-200">
                            <a href="{{ route('novosti') }}">Новости и соопштенија</a>
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </div>
                        <a href="{{ route('racni_izrabotki') }}" class="hover:text-gray-200">Изработки</a>
                        <a href="{{ route('kontakt') }}" class="hover:text-gray-200">Контакт</a>
                    </nav>
    
                    <!-- right actions -->
                    <div class="flex items-center gap-4 md:gap-6">
                        <button class="hover:text-gray-300">
                            <i class="fa-brands fa-sistrix text-lg md:text-base"></i>
                        </button>
                        
                        <!-- mobile menu toggle -->
                        <button class="lg:hidden hover:text-gray-300">
                            <i class="fa-solid fa-bars text-xl"></i>
                        </button>
                        
                        <!-- desktop CTA -->
                        <button class="hidden lg:block bg-blue-950 hover:bg-black text-white px-6 py-3 rounded-lg font-bold transition-colors">
                            Закажи посета
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- hero section -->
        <section class="relative w-full h-[500px] bg-gray-300">
            <img src="{{ asset('images/Lariño_-_Faro_de_Punta.jpg') }}" alt="Lighthouse" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-b from-transparent to-black/50"></div>
            
            <div class="absolute top-16 left-8 md:left-16">
                <h1 class="text-4xl md:text-5xl font-extrabold text-blue-950 tracking-wide">ЗА НАС</h1>
            </div>
    
            <!-- hero buttons -->
            <div class="absolute bottom-8 left-6 right-6 md:left-8 md:right-8 flex flex-col md:flex-row justify-center md:justify-evenly items-center gap-3 md:gap-0 md:space-x-4">
                <button class="w-full md:w-auto bg-blue-700 hover:bg-blue-800 text-white px-12 py-3 rounded shadow-lg font-semibold text-sm transition">ИСТОРИЈА</button>
                <button class="w-full md:w-auto bg-blue-700 hover:bg-blue-800 text-white px-12 py-3 rounded shadow-lg font-semibold text-sm transition">МИСИЈА</button>
                <button class="w-full md:w-auto bg-blue-700 hover:bg-blue-800 text-white px-12 py-3 rounded shadow-lg font-semibold text-sm transition">ВИЗИЈА</button>
            </div>
        </section>
    
        <!-- history overview -->
        <section class="max-w-6xl mx-auto py-16 md:py-20 px-6 md:px-8 grid grid-cols-1 md:grid-cols-2 gap-10 md:gap-16 items-start">
            <div class="w-full h-[300px] md:h-[400px] bg-gray-200 rounded-2xl overflow-hidden shadow-md">
                <img src="{{ asset('images/BOC_n.d.C_Old_creamer_in_foreground.jpg') }}" alt="History" class="w-full h-full object-cover grayscale">
            </div>
            <div>
                <h2 class="text-3xl font-bold mb-6 text-blue-950">Историја</h2>
                <div class="text-gray-700 space-y-4 text-sm leading-relaxed">
                    <p>Казнено-Поправниот Дом Идризово е најголемата затворска установа во Република С. Македонија. Таа се наоѓа околу 10 километри југоисточно од Скопје и претставува централна установа за издржување затворски казни.</p>
                    <p>Историјата на КПД Идризово започнува во текот на Втората светска војна, кога е изграден воен камп од страна на бугарската окупаторска војска. Веднаш по завршувањето на Втората светска војна продолжува да функционира како затвор – работна колонија, каде што затворениците биле ангажирани во земјоделски и градежни работи. Со текот на времето, установата се проширила и станала најголемиот затвор во државата.</p>
                </div>
                <a href="#" class="inline-block mt-6 font-bold text-blue-900 border-b-2 border-blue-900 hover:text-blue-700 hover:border-blue-700 transition">Прочитај повеќе</a>
            </div>
        </section>
    
        <!-- leadership team -->
        <section class="max-w-7xl mx-auto py-12 md:py-16 px-6 bg-white">
            <h2 class="text-3xl font-bold mb-12 md:mb-16 text-slate-900 text-center md:text-left">Управа</h2>
        
            <div class="flex flex-col md:flex-row justify-center items-end gap-16 md:gap-24">
        
                <!-- director -->
                <div class="flex flex-col items-center text-center w-full max-w-[320px] mx-auto md:mx-0">
                    <div class="relative w-full aspect-[4/3] mt-12 mb-6">
                        <div class="absolute inset-0 rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.1)] bg-gradient-to-b from-blue-500 to-white"></div>
                        <img src="{{ asset('images/Gemini_Generated_Image_p550rfp550rfp550-removebg-preview.png') }}" 
                             alt="М-р. Зоран Јовановски" 
                             class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[170%] max-w-none h-auto z-10">
                    </div>
                    <p class="font-bold text-lg mb-1 text-slate-900">М-р. Зоран Јовановски</p>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">ДИРЕКТОР</p>
                </div>
        
                <!-- deputy director -->
                <div class="flex flex-col items-center text-center w-full max-w-[320px] mx-auto md:mx-0">
                    <div class="relative w-full aspect-[4/3] mt-12 mb-6">
                        <div class="absolute inset-0 rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.1)] bg-gradient-to-b from-blue-500 to-white"></div>
                        <!-- applied the same pop-out logic to Naim for consistency -->
                        <img src="/path/to/naim-cutout.png" 
                             alt="Наим Љамалари" 
                             class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[170%] max-w-none h-auto z-10">
                    </div>
                    <p class="font-bold text-lg mb-1 text-slate-900">Наим Љамалари</p>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">ЗАМЕНИК ДИРЕКТОР</p>
                </div>
        
            </div>
        </section>
    
        <!-- officials grid -->
        <section class="max-w-6xl mx-auto py-12 md:py-16 px-4 md:px-8">
            <h2 class="text-2xl md:text-3xl font-bold text-center mb-10 md:mb-12 text-blue-950">Одговорни службени лица</h2>
            
            <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 md:gap-6 justify-items-center">
                
                <div class="bg-blue-400 w-full max-w-sm rounded-2xl p-4 md:p-6 text-center text-white shadow-md flex flex-col justify-center min-h-[140px]">
                    <h4 class="font-bold text-sm md:text-base mb-2">Разије Османи Хоџа</h4>
                    <p class="text-[9px] md:text-[10px] uppercase leading-tight mb-3 opacity-90 text-blue-50">Лице за посредување со информации</p>
                    <p class="text-[10px] md:text-xs mt-auto flex items-center justify-center gap-1 text-blue-100 break-all">
                        ✉️ razije@kpuidrizovo.gov.mk
                    </p>
                </div>
    
                <div class="bg-blue-400 w-full max-w-sm rounded-2xl p-4 md:p-6 text-center text-white shadow-md flex flex-col justify-center min-h-[140px]">
                    <h4 class="font-bold text-sm md:text-base mb-2">Горан Јовчевски</h4>
                    <p class="text-[9px] md:text-[10px] uppercase leading-tight mb-3 opacity-90 text-blue-50">Лице за заштитено внатрешно пријавување</p>
                    <p class="text-[10px] md:text-xs mt-auto flex items-center justify-center gap-1 text-blue-100 break-all">
                        ✉️ prijava@kpuidrizovo.gov.mk
                    </p>
                </div>
    
                <div class="bg-blue-400 w-full max-w-sm rounded-2xl p-4 md:p-6 text-center text-white shadow-md flex flex-col justify-center min-h-[140px]">
                    <h4 class="font-bold text-sm md:text-base mb-2">Виолета Тепеѓозова</h4>
                    <p class="text-[9px] md:text-[10px] uppercase leading-tight mb-3 opacity-90 text-blue-50">Раководител на одделение за човечки ресурси</p>
                    <p class="text-[10px] md:text-xs mt-auto flex items-center justify-center gap-1 text-blue-100 break-all">
                        ✉️ violeta.tepegozova@kpuidrizovo.gov.mk
                    </p>
                </div>
    
                <div class="bg-blue-400 w-full max-w-sm rounded-2xl p-4 md:p-6 text-center text-white shadow-md flex flex-col justify-center min-h-[140px]">
                    <h4 class="font-bold text-sm md:text-base mb-2">Владимир Арсовски</h4>
                    <p class="text-[9px] md:text-[10px] uppercase leading-tight mb-3 opacity-90 text-blue-50">Раководител на сектор за општо-правни работи и јавни набавки</p>
                    <p class="text-[10px] md:text-xs mt-auto flex items-center justify-center gap-1 text-blue-100 break-all">
                        ✉️ vladimirarsovski@gmail.com
                    </p>
                </div>
    
                <div class="bg-blue-400 w-full max-w-sm rounded-2xl p-4 md:p-6 text-center text-white shadow-md flex flex-col justify-center min-h-[140px]">
                    <h4 class="font-bold text-sm md:text-base mb-2">Африм Незири</h4>
                    <p class="text-[9px] md:text-[10px] uppercase leading-tight mb-3 opacity-90 text-blue-50">Раководител на сектор за ресоцијализација</p>
                    <p class="text-[10px] md:text-xs mt-auto flex items-center justify-center gap-1 text-blue-100 break-all">
                        ✉️ kpuidrizovo@kpuidrizovo.gov.mk
                    </p>
                </div>
    
                <div class="bg-blue-400 w-full max-w-sm rounded-2xl p-4 md:p-6 text-center text-white shadow-md flex flex-col justify-center min-h-[140px]">
                    <h4 class="font-bold text-sm md:text-base mb-2">Цветков Љупчо</h4>
                    <p class="text-[9px] md:text-[10px] uppercase leading-tight mb-3 opacity-90 text-blue-50">Помошник раководител во сектор за ресоцијализација</p>
                    <p class="text-[10px] md:text-xs mt-auto flex items-center justify-center gap-1 text-blue-100 break-all">
                        ✉️ ljupco.cvetkov73@gmail.com
                    </p>
                </div>
                
                <!-- bottom 2 centered cards -->
                <div class="col-span-2 lg:col-span-3 flex flex-col md:flex-row justify-center gap-3 md:gap-6 mt-2 w-full">
                    <div class="bg-blue-400 w-full md:w-[350px] rounded-2xl p-4 md:p-6 text-center text-white shadow-md flex flex-col justify-center min-h-[140px]">
                        <h4 class="font-bold text-sm md:text-base mb-2">Марија Цветкова</h4>
                        <p class="text-[9px] md:text-[10px] uppercase leading-tight mb-3 opacity-90 text-blue-50">Раководител во отворено одделение Велес</p>
                        <p class="text-[10px] md:text-xs mt-auto flex items-center justify-center gap-1 text-blue-100 break-all">
                            ✉️ otvorenooddelenie@yahoo.com
                        </p>
                    </div>
                    <div class="bg-blue-400 w-full md:w-[350px] rounded-2xl p-4 md:p-6 text-center text-white shadow-md flex flex-col justify-center min-h-[140px]">
                        <h4 class="font-bold text-sm md:text-base mb-2">Игор Кокалински</h4>
                        <p class="text-[9px] md:text-[10px] uppercase leading-tight mb-3 opacity-90 text-blue-50">Заповедник во затворска полиција</p>
                    </div>
                </div>
            </div>
        </section>
    
        <!-- rulebook box -->
        <section class="max-w-4xl mx-auto py-12 md:py-16 px-6 text-center">
            <h2 class="text-xl font-bold text-blue-950 mb-2">ПРАВИЛНИК</h2>
            <h3 class="text-sm md:text-md font-bold text-blue-900 mb-6">за внатрешна организација и работа на Казнено-поправната установа - <br class="hidden md:block"> Казнено-поправен дом Идризово со Отворено одделение во Велес</h3>
            <p class="text-[11px] md:text-xs text-gray-700 mb-8 leading-relaxed max-w-3xl mx-auto">
                Со овој Правилник се уредува организацијата и работата на Казнено-поправната установа - Казнено-поправен дом Идризово со отворено одделение во Велес (во понатамошниот текст: Установата), се утврдува внатрешната организација, видот на организационите единици и нивниот делокруг на работење, раководење во Установата и во организационите единици, програмирањето и извршувањето на работите и задачите во установата.
            </p>
            <button class="bg-blue-950 hover:bg-blue-900 text-white px-8 py-3 rounded text-sm font-bold tracking-wider transition">ПРЕЗЕМИ</button>
        </section>
    
        <!-- sectors grid -->
        <section class="bg-gradient-to-b from-white via-blue-400 to-white py-16 md:py-24 px-4 md:px-8 pb-20 md:pb-32 w-full relative overflow-hidden">
            <div class="max-w-6xl mx-auto relative z-10">
                <h2 class="text-2xl md:text-3xl font-bold text-blue-950 mb-12 md:mb-16 text-center md:text-left">Сектори</h2>
                
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 md:gap-8 mt-10">
                    
                    <div class="bg-white/30 backdrop-blur-md rounded-2xl p-4 md:p-6 border border-white/50 shadow-sm relative pt-12 md:pt-20 mt-6 md:mt-10">
                        <img src="{{ asset('images/solving a mental health problem.png') }}" alt="Icon" class="absolute -top-10 md:-top-16 left-1/2 transform -translate-x-1/2 w-20 md:w-32 h-20 md:h-32 object-contain">
                        <h4 class="text-white font-bold text-xs md:text-sm uppercase mb-3 md:mb-4 tracking-wide text-center md:text-left">СЕКТОР ЗА РЕСОЦИЈАЛИЗАЦИЈА</h4>
                        <ul class="text-white text-[10px] md:text-xs space-y-1 md:space-y-2 list-decimal list-inside opacity-90 pl-1">
                            <li>Одделение за прием</li>
                            <li>Одделение за третман</li>
                            <li>Одделение за стручно инструкторски работи</li>
                        </ul>
                    </div>
    
                    <div class="bg-white/30 backdrop-blur-md rounded-2xl p-4 md:p-6 border border-white/50 shadow-sm relative pt-12 md:pt-20 mt-6 md:mt-10">
                        <img src="{{ asset('images/searching for a file in a folder.png') }}" alt="Icon" class="absolute -top-10 md:-top-16 left-1/2 transform -translate-x-1/2 w-20 md:w-32 h-20 md:h-32 object-contain">
                        <h4 class="text-white font-bold text-xs md:text-sm uppercase mb-3 md:mb-4 tracking-wide text-center md:text-left">СЕКТОР ЗА ОПШТИ-ПРАВНИ РАБОТИ И ЈАВНИ НАБАВКИ</h4>
                        <ul class="text-white text-[10px] md:text-xs space-y-1 md:space-y-2 list-decimal list-inside opacity-90 pl-1">
                            <li>Одделение за општи-правни работи</li>
                            <li>Одделение за јавни набавки</li>
                        </ul>
                    </div>
    
                    <div class="bg-white/30 backdrop-blur-md rounded-2xl p-4 md:p-6 border border-white/50 shadow-sm relative pt-12 md:pt-20 mt-6 md:mt-10">
                        <img src="{{ asset('images/standardized test as method of assessment.png') }}" alt="Icon" class="absolute -top-10 md:-top-16 left-1/2 transform -translate-x-1/2 w-20 md:w-32 h-20 md:h-32 object-contain">
                        <h4 class="text-white font-bold text-xs md:text-sm uppercase mb-3 md:mb-4 tracking-wide text-center md:text-left">СЕКТОР ЗА ФИНАНСИСКИ ПРАШАЊА</h4>
                        <ul class="text-white text-[10px] md:text-xs space-y-1 md:space-y-2 list-decimal list-inside opacity-90 pl-1">
                            <li>Одделение за буџетска координација и контрола</li>
                            <li>Одделение за сметководство и плаќање</li>
                        </ul>
                    </div>
    
                    <div class="bg-white/30 backdrop-blur-md rounded-2xl p-4 md:p-6 border border-white/50 shadow-sm relative pt-12 md:pt-20 mt-6 md:mt-10">
                        <img src="{{ asset('images/Project management, team work and idea generation.png') }}" alt="Icon" class="absolute -top-10 md:-top-16 left-1/2 transform -translate-x-1/2 w-20 md:w-32 h-20 md:h-32 object-contain">
                        <h4 class="text-white font-bold text-xs md:text-sm uppercase text-center h-full flex items-center justify-center tracking-wide">ОДДЕЛЕНИЕ ЗА УПРАВУВАЊЕ СО ЧОВЕЧКИ РЕСУРСИ</h4>
                    </div>
    
                    <div class="bg-white/30 backdrop-blur-md rounded-2xl p-4 md:p-6 border border-white/50 shadow-sm relative pt-12 md:pt-20 mt-6 md:mt-10">
                        <img src="{{ asset('images/Money saving with bank building, banknotes and dollar coins.png') }}" alt="Icon" class="absolute -top-10 md:-top-16 left-1/2 transform -translate-x-1/2 w-20 md:w-32 h-20 md:h-32 object-contain">
                        <h4 class="text-white font-bold text-xs md:text-sm uppercase text-center h-full flex items-center justify-center tracking-wide">ОТВОРЕНО ОДДЕЛЕНИЕ ВЕЛЕС</h4>
                    </div>
    
                    <div class="bg-white/30 backdrop-blur-md rounded-2xl p-4 md:p-6 border border-white/50 shadow-sm relative pt-12 md:pt-20 mt-6 md:mt-10">
                        <img src="{{ asset('images/Server hardware for data storage and processing.png') }}" alt="Icon" class="absolute -top-10 md:-top-16 left-1/2 transform -translate-x-1/2 w-20 md:w-32 h-20 md:h-32 object-contain">
                        <h4 class="text-white font-bold text-xs md:text-sm uppercase text-center h-full flex items-center justify-center tracking-wide">СЕКТОР НА ЗАТВОРСКА ПОЛИЦИЈА</h4>
                    </div>
    
                </div>
            </div>
        </section>
    
        <!-- main footer -->
        <footer class="bg-blue-700 text-white py-12 px-8 font-sans rounded-t-[3rem] lg:rounded-none relative -mt-6 lg:mt-0">
            
            <!-- floating back to top button (mobile only) -->
            <div class="absolute -top-6 left-1/2 transform -translate-x-1/2 lg:hidden">
                <button class="bg-blue-900 hover:bg-blue-950 text-white p-3 rounded-full shadow-xl transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                </button>
            </div>
        
            <!-- content wrapper -->
            <div class="max-w-7xl mx-auto flex flex-col lg:flex-row justify-between items-center lg:items-start gap-8 lg:gap-10 text-sm text-center lg:text-left">
                
                <div class="flex-shrink-0 mb-4 lg:mb-0">
                    <img src="{{ asset('images/Emblem_of_North_Macedonia_(gold).svg') }}" alt="Грб" class="h-16 lg:h-24 w-auto brightness-0 invert opacity-90 mx-auto lg:mx-0">
                </div>
        
                <div class="flex flex-col gap-2 lg:gap-3">
                    <a href="#" class="hover:underline transition-all">Дома</a>
                </div>
        
                <div class="flex flex-col gap-2 lg:gap-3">
                    <a href="#" class="hover:underline transition-all">За нас</a>
                    <a href="#" class="hover:underline transition-all opacity-80 lg:opacity-100">Историја</a>
                    <a href="#" class="hover:underline transition-all opacity-80 lg:opacity-100">Визија</a>
                    <a href="#" class="hover:underline transition-all opacity-80 lg:opacity-100">Мисија</a>
                </div>
        
                <div class="flex flex-col gap-2 lg:gap-3">
                    <a href="#" class="hover:underline transition-all">Новости и соопштенија</a>
                    <a href="#" class="hover:underline transition-all opacity-80 lg:opacity-100">Активности</a>
                    <a href="#" class="hover:underline transition-all opacity-80 lg:opacity-100">Соопштенија</a>
                </div>
        
                <div class="flex flex-col gap-2 lg:gap-3">
                    <a href="#" class="hover:underline transition-all">Изработки</a>
                </div>
        
                <!-- contact block -->
                <div class="flex flex-col items-center lg:items-start gap-4 lg:gap-3 mt-4 lg:mt-0">
                    <span class="mb-1 hidden lg:block">Контакт</span>
                    
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.896-1.596-5.48-4.18-7.076-7.076l1.293-.97c.362-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
                        <span>02 25 80 312</span>
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                        <a href="mailto:kpuidrizovo@kpuidrizovo.gov.mk" class="hover:underline transition-all">kpuidrizovo@kpuidrizovo.gov.mk</a>
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                        <span>ул.1 колонија Идризово бр.4А</span>
                    </div>
        
                    <!-- mobile cta -->
                    <button class="lg:hidden mt-6 bg-[#0E1B2F] hover:bg-[#172D51] text-white px-8 py-3 rounded-lg text-sm font-semibold tracking-wide shadow-md transition-colors">
                        Закажи посета
                    </button>
                </div>
        
                <!-- desktop cta -->
                <div class="hidden lg:block flex-shrink-0 mt-4 lg:mt-0">
                    <button class="bg-[#0E1B2F] hover:bg-[#172D51] text-white px-6 py-2.5 rounded text-sm font-semibold tracking-wide transition-colors duration-200 shadow-md">
                        Закажи посета
                    </button>
                </div>
        
            </div>
        </footer>
        
    </body>
</html>
