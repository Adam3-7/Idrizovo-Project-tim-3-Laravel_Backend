<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/output.css') }}">
    <script src="https://fontawesome.com" crossorigin="anonymous"></script>
</head>
<body class="overflow-x-hidden">

    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu" class="hidden fixed inset-0 bg-[#2E589E] z-50 flex flex-col items-center justify-center space-y-8 text-2xl font-bold text-white">
        <button id="close-menu" class="absolute top-6 right-6 text-4xl">&times;</button>
        <a href="#">Дома</a>
        <a href="#">За нас</a>
        <a href="#">Новости и соопштенија</a>
        <a href="#">Изработки</a>
        <a href="#">Контакт</a>
    </div>

  <!-- Mobile Menu Overlay -->
<div id="mobile-menu" class="hidden fixed inset-0 bg-blue-700 z-[100] flex flex-col items-center justify-center space-y-8 text-2xl font-bold text-white">
    <button id="close-menu" class="absolute top-6 right-6 text-4xl">&times;</button>
    <a href="#">Дома</a>
    <a href="#">За нас</a>
    <a href="#">Новости и соопштенија</a>
    <a href="#">Изработки</a>
    <a href="#">Контакт</a>
</div>

<header class="w-full text-white font-sans shadow-md relative z-50">
    <!-- Contact Bar (Hidden on Mobile) -->
    <div class="bg-blue-700 hidden md:flex justify-around py-2 px-4 md:px-10 border-b border-blue-400/20 text-sm">
        <div class="flex items-center gap-6">
            <div class="flex items-center gap-2"><i class="fa-solid fa-phone-volume"></i><span>02 25 80 312</span></div>
        </div>
        <div class="flex items-center gap-6">
            <div class="flex items-center gap-2"><i class="fa-regular fa-envelope"></i><span>kpuidrizovo@kpuidrizovo.gov.mk</span></div>
        </div>
        <div class="flex items-center gap-6">
            <div class="flex items-center gap-2"><i class="fa-solid fa-location-dot"></i><span>ул.1 колонија Идризово бр.4А</span></div>
        </div>
        <div class="flex items-center gap-6">
            <div class="flex items-center gap-2"><i class="fa-solid fa-globe"></i></div>
        </div>
    </div>

    <!-- Main Header Area -->
    <div class="bg-blue-700 py-4 px-4 md:px-10">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            
            <!-- Logo -->
            <div class="shrink-0">
                <img src="{{ asset('images/Emblem_of_North_Macedonia_(gold).svg') }}" alt="Logo" class="h-10 md:h-12 w-auto brightness-0 invert">
            </div>

            <!-- Desktop Links -->
            <nav class="hidden lg:flex items-center space-x-16 font-semibold">
                <a href="#" class="pb-1 border-b-2 border-white">Дома</a>
                <a href="#" class="hover:text-gray-200">За нас</a>
                <div class="group relative flex items-center gap-1 cursor-pointer hover:text-gray-200">
                    <span>Новости и соопштенија</span>
                    <i class="fa-solid fa-chevron-down text-xs"></i>
                </div>
                <a href="#" class="hover:text-gray-200">Изработки</a>
                <a href="#" class="hover:text-gray-200">Контакт</a>
            </nav>

            <!-- Right Actions -->
            <div class="flex items-center gap-5 md:gap-8">
                <!-- Magnifying Glass SVG (Visible always) -->
                <button class="hover:text-gray-300">
                    <svg xmlns="http://w3.org" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>
                
                <!-- Burger Menu SVG (Visible only on mobile/tablet) -->
                <button id="mobile-btn" class="lg:hidden hover:text-gray-300">
                    <svg xmlns="http://w3.org" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                
                <!-- Desktop CTA (Hidden on Mobile) -->
                <button class="hidden lg:block bg-blue-950 hover:bg-black text-white px-6 py-3 rounded-lg font-bold transition-colors">
                    Закажи посета
                </button>
            </div>
        </div>
    </div>
</header>


<!-- Part 1: Hero with Reflection (Unchanged) -->
<section class="bg-white py-20 flex flex-col items-center justify-center px-4">
    <div class="container mx-auto flex flex-col items-center">
        <div class="relative z-10">
            <img src="{{ asset('images/png-klev-club-iqow-p-novosti-png-8.png') }}" class="w-full max-w-5xl h-auto">
        </div>
        <div class="relative -mt-2 opacity-20 transform scale-y-[-1] blur-[1px]">
            <img src="{{ asset('images/png-klev-club-iqow-p-novosti-png-8.png') }}" class="w-full max-w-5xl h-auto">
            <div class="absolute inset-0 bg-gradient-to-t from-white via-white/80 to-transparent"></div>
        </div>
    </div>
</section>

<!-- Part 1 & 2: Нови соопштенија (Unchanged) -->
<section class="py-24 flex justify-center min-h-screen relative px-4" 
    style="background: linear-gradient(to bottom, #FFFFFF 0%, #6A92D4 25%, rgba(46, 88, 158, 0.83) 50%, #6A92D4 75%, #FFFFFF 100%);">
    <div class="max-w-[1620px] w-full relative z-10 mx-auto">
        <h2 class="text-3xl font-semibold text-white mb-16">Нови соопштенија</h2>
        <div class="flex flex-col lg:flex-row gap-10 lg:gap-[64px] items-start">
            <div class="flex-1 flex flex-col gap-[64px] w-full">
                <div class="bg-white/20 backdrop-blur-md border border-white/30 p-10 rounded-[2.5rem] shadow-2xl flex flex-col ring-1 ring-white/10">
                    <h3 class="text-lg font-extrabold text-white uppercase underline underline-offset-[12px] decoration-[3px] mb-8 leading-tight">Интерен оглас за пополнување на работно место со унапредување на административен службеник.</h3>
                    <p class="text-sm text-white/90 leading-relaxed mb-10">Врз основа на член 30 став 1 алинеја 2 став 3 и став 5, член 48 и член 49 од Законот за административни службеници...</p>
                    <button class="bg-black text-white px-10 py-3 rounded-xl font-bold text-xs uppercase w-fit">Види повеќе</button>
                </div>
                <div class="bg-white/20 backdrop-blur-md border border-white/30 p-10 rounded-[2.5rem] shadow-2xl flex flex-col ring-1 ring-white/10">
                    <h3 class="text-lg font-extrabold text-white uppercase underline underline-offset-[12px] decoration-[3px] mb-8">Предлог на одлука за избор на кандидати</h3>
                    <p class="text-sm text-white/90 mb-10">Врз основа на чл.52 ст.1 од Законот за административни службеници (Службен весник на Република Македонија)</p>
                    <button class="bg-black text-white px-10 py-3 rounded-xl font-bold text-xs uppercase w-fit">Види повеќе</button>
                </div>
            </div>
            <div class="flex-1 flex flex-col gap-[64px] w-full">
                <div class="bg-white/20 backdrop-blur-md border border-white/30 p-10 rounded-[2.5rem] shadow-2xl flex flex-col ring-1 ring-white/10">
                    <h3 class="text-lg font-extrabold text-white underline underline-offset-[12px] decoration-[3px] mb-8 uppercase">Одлука</h3>
                    <p class="text-sm text-white/90 mb-10">КПУ-КПД Идризово со Отворено одделение Велес го продолжува рокот за прием на документи по јавниот оглас за вработување на припаднице на затворската позиција по Јавникот </p>
                    <button class="bg-black text-white px-10 py-3 rounded-xl font-bold text-xs uppercase w-fit">Види повеќе</button>
                </div>
                <div class="bg-white/20 backdrop-blur-md border border-white/30 p-10 rounded-[2.5rem] shadow-2xl flex flex-col ring-1 ring-white/10">
                    <h3 class="text-lg font-extrabold text-white uppercase underline underline-offset-[12px] decoration-[3px] mb-8">Одлука за поништување на оглас за вработување</h3>
                    <p class="text-sm text-white/90 mb-10">Врз основа на член 31 од Законот за извршување на санкциите</p>
                    <button class="bg-black text-white px-10 py-3 rounded-xl font-bold text-xs uppercase w-fit">Види повеќе</button>
                </div>
            </div>
            <div class="flex-1 flex flex-col gap-[64px] w-full">
                <div class="bg-white/20 backdrop-blur-md border border-white/30 p-10 rounded-[2.5rem] shadow-2xl flex flex-col ring-1 ring-white/10 min-h-[550px]">
                    <h3 class="text-lg font-extrabold text-white uppercase underline underline-offset-[12px] decoration-[3px] mb-8">Интерен оглас за пополнување на работни места со унапредување</h3>
                    <p class="text-sm text-white/90 mb-10">Врз основа на член 67 став 1 алинеја 2 од Законот за извршување на санкции на припадници на затворска полиција Lorem, ipsum dolor sit amet consectetur adipisicing elit. Quis voluptatem exercitationem eum!</p>
                    <button class="mt-auto bg-black text-white px-10 py-3 rounded-xl font-bold text-xs uppercase w-fit">Види повеќе</button>
                </div>
                <div class="bg-white/20 backdrop-blur-md border border-white/30 p-10 rounded-[2.5rem] shadow-2xl flex flex-col ring-1 ring-white/10">
                    <h3 class="text-lg font-extrabold text-white uppercase underline underline-offset-[12px] decoration-[3px] mb-8">Одлука за избор на кандидати за унапредување</h3>
                    <p class="text-sm text-white/90 mb-10">Lorem ipsum dolor sit amet consectetur adipisicing elit. Ratione inventore nostrum, excepturi nisi quidem labore quae nam vitae quibusdam enim?</p>
                    <button class="bg-black text-white px-10 py-3 rounded-xl font-bold text-xs uppercase w-fit">Види повеќе</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Part 2 & 3: Постари соопштенија (Unchanged) -->
<section class="py-24 flex justify-center min-h-screen relative px-4" 
    style="background: linear-gradient(to bottom, #FFFFFF 0%, #6A92D4 25%, rgba(46, 88, 158, 0.83) 50%, #6A92D4 75%, #FFFFFF 100%);">
    <div class="max-w-[1620px] w-full relative z-10 mx-auto">
        <h2 class="text-3xl font-semibold text-white mb-16">Постари соопштенија</h2>
        <div class="flex flex-col lg:flex-row gap-10 lg:gap-[64px] items-start">
            <div class="flex-1 flex flex-col gap-[64px] w-full">
                <div class="bg-white/20 backdrop-blur-md border border-white/30 p-10 rounded-[2.5rem] shadow-2xl flex flex-col ring-1 ring-white/10 transition-all hover:bg-white/25">
                    <h3 class="text-lg font-extrabold text-white uppercase underline underline-offset-[12px] decoration-[3px] mb-8 leading-tight">Интерен оглас за вработување во затворска полиција</h3>
                    <p class="text-sm text-white/90 leading-relaxed mb-10">Врз основа на член 78 и член 79 од Законот за извршување на санкции Lorem ipsum, dolor sit amet consectetur adipisicing elit. Saepe, officiis ex. Deserunt?</p>
                    <button class="bg-black text-white px-10 py-3 rounded-xl font-bold text-xs uppercase w-fit">Види повеќе</button>
                </div>
                <div class="bg-white/20 backdrop-blur-md border border-white/30 p-10 rounded-[2.5rem] shadow-2xl flex flex-col ring-1 ring-white/10 transition-all hover:bg-white/25">
                    <h3 class="text-lg font-extrabold text-white uppercase underline underline-offset-[12px] decoration-[3px] mb-8 leading-tight">ЈАВЕН ОГЛАС За вработување на неопределено време на 70 лица</h3>
                    <p class="text-sm text-white/90 leading-relaxed mb-10">Врз основа на член 67 став 1 и став 2 и во чл. 70 од ЗИС Lorem ipsum dolor sit amet consectetur adipisicing elit. Ea architecto accusamus cupiditate?</p>
                    <button class="bg-black text-white px-10 py-3 rounded-xl font-bold text-xs uppercase w-fit">Види повеќе</button>
                </div>
            </div>
            <div class="flex-1 flex flex-col gap-[64px] w-full">
                <div class="bg-white/20 backdrop-blur-md border border-white/30 p-10 rounded-[2.5rem] shadow-2xl flex flex-col ring-1 ring-white/10 transition-all hover:bg-white/25">
                    <h3 class="text-lg font-extrabold text-white uppercase underline underline-offset-[12px] decoration-[3px] mb-8 leading-tight">Оглас за вработување на 18 (осумнаесет лица) на неопределено време</h3>
                    <p class="text-sm text-white/90 leading-relaxed mb-10">Казнено-поправна установа Казнено-поправен дом Идризово со Отворено одделение Велес објавува ЈАВЕН ОГЛАС БР. 1/2023 Lorem ipsum dolor sit, amet consectetur adipisicing elit. Maiores facilis veniam sit.</p>
                    <button class="mt-auto bg-black text-white px-10 py-3 rounded-xl font-bold text-xs uppercase w-fit">Види повеќе</button>
                </div>
                <div class="bg-white/20 backdrop-blur-md border border-white/30 p-10 rounded-[2.5rem] shadow-2xl flex flex-col ring-1 ring-white/10 transition-all hover:bg-white/25">
                    <h3 class="text-lg font-extrabold text-white uppercase underline underline-offset-[12px] decoration-[3px] mb-8 leading-tight">ЈАВЕН ОГЛАС за вработување на 30 лица на неопределено време</h3>
                    <p class="text-sm text-white/90 mb-10">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Saepe vero commodi nobis, corrupti non illum beatae repellendus voluptates neque eveniet.</p>
                    <button class="bg-black text-white px-10 py-3 rounded-xl font-bold text-xs uppercase w-fit">Види повеќе</button>
                </div>
            </div>
            <div class="flex-1 flex flex-col gap-[64px] w-full">
                <div class="bg-white/20 backdrop-blur-md border border-white/30 p-10 rounded-[2.5rem] shadow-2xl flex flex-col ring-1 ring-white/10 transition-all hover:bg-white/25">
                    <h3 class="text-lg font-extrabold text-white uppercase underline underline-offset-[12px] decoration-[3px] mb-8 leading-tight">Интерен оглас за вработување во администрација</h3>
                    <p class="text-sm text-white/90 leading-relaxed mb-10">Врз основа на член 30 став 1 алинеја 2 од Законот за административни службеници Lorem ipsum dolor sit amet consectetur adipisicing elit. Veniam odit eligendi assumenda?</p>
                    <button class="bg-black text-white px-10 py-3 rounded-xl font-bold text-xs uppercase w-fit">Види повеќе</button>
                </div>
                <div class="bg-white/20 backdrop-blur-md border border-white/30 p-10 rounded-[2.5rem] shadow-2xl flex flex-col ring-1 ring-white/10 transition-all hover:bg-white/25">
                    <h3 class="text-lg font-extrabold text-white uppercase underline underline-offset-[12px] decoration-[3px] mb-8 leading-tight">ОГЛАС За пополнување на следното работно место</h3>
                    <p class="text-sm text-white/90 leading-relaxed mb-10">Врз основа на член 76 од Законот за затворска полиција Lorem ipsum dolor sit amet consectetur adipisicing elit. Nesciunt ad nihil in.</p>
                    <button class="mt-auto bg-black text-white px-10 py-3 rounded-xl font-bold text-xs uppercase w-fit">Види повеќе</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Part 3: Footer (Unchanged) -->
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

