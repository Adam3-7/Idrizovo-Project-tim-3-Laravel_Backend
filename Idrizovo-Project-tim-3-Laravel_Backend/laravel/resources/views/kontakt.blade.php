<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакт</title>
    <script src="https://kit.fontawesome.com/08ff52360e.js" crossorigin="anonymous"></script>
    <link href="{{ asset('css/output.css') }}" rel="stylesheet">
</head>

<body class="bg-white text-slate-800 antialiased overflow-x-hidden">
    <header class="w-full text-white font-sans shadow-md relative z-50">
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

        <div class="bg-blue-700 py-4 px-4 md:px-10">
            <div class="max-w-7xl mx-auto flex justify-between items-center">

                <div class="shrink-0">
                    <img src="{{ asset('images/Emblem_of_North_Macedonia_(gold).svg') }}" alt="Logo"
                        class="h-10 md:h-12 w-auto brightness-0 invert">
                </div>

                <nav class="hidden lg:flex items-center space-x-16 font-semibold">
                    <a href="#" class="pb-1">Дома</a>
                    <a href="#" class="hover:text-gray-200">За нас</a>
                    <div class="group relative flex items-center gap-1 cursor-pointer hover:text-gray-200">
                        <span>Новости и соопштенија</span>
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </div>
                    <a href="#" class="hover:text-gray-200">Изработки</a>
                    <a href="#" class="hover:text-gray-200">Контакт</a>
                </nav>

                <div class="flex items-center gap-4 md:gap-6">
                    <button class="hover:text-gray-300">
                        <i class="fa-brands fa-sistrix text-lg md:text-base"></i>
                    </button>

                    <button class="lg:hidden hover:text-gray-300">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>

                    <button
                        class="hidden lg:block bg-blue-950 hover:bg-black text-white px-6 py-3 rounded-lg font-bold transition-colors">
                        Закажи посета
                    </button>
                </div>
            </div>
        </div>
    </header>

    <section
        class="relative bg-gradient-to-br from-blue-100 via-blue-300 to-blue-600 p-6 md:p-16 min-h-screen flex items-center justify-center">
        <div class="max-w-7xl w-full grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
            <div class="text-[#1e293b]">
                <h1 class="text-4xl font-extrabold mb-6">Контакт</h1>
                <p class="text-sm leading-relaxed mb-10 opacity-90">
                    Доколку имате прашања, потреба од дополнителни информации или сакате да закажете официјална посета,
                    нашиот тим е тука за вас. Секогаш сме достапни за да ви помогнеме околу процедурите, програмите за
                    ресоцијализација или административни прашања.
                </p>

                <div class="space-y-4 mb-10">
                    <div class="bg-white rounded-full px-6 py-3 flex items-center shadow-sm">
                        <i class="fa-solid fa-phone-volume"></i>
                        <p class="px-3 text-sm font-semibold">Телефонски број: 02 25 80 312</p>
                    </div>
                    <div class="bg-white rounded-full px-6 py-3 flex items-center shadow-sm">
                        <i class="fa-regular fa-envelope"></i>
                        <p class="px-3 text-sm font-semibold">Email: Kpuidrizovo@kpuidrizovo.gov.mk</p>
                    </div>
                    <div class="bg-white rounded-full px-6 py-3 flex items-center shadow-sm">
                        <i class="fa-solid fa-location-dot"></i>
                        <p class="px-3 text-sm font-semibold">Ул.1 Колонија Идризово бр. 4А</p>
                    </div>
                </div>

                <div class="bg-white rounded-[2rem] p-10 shadow-lg text-center max-w-md">
                    <h3 class="text-lg font-bold mb-6">Работно време</h3>
                    <ul class="space-y-4 text-sm text-gray-600">
                        <li>Lorem ipsum sed urna sapien ac quam.</li>
                        <li>Lorem ipsum sed urna sapien ac quam.</li>
                        <li>Lorem ipsum sed urna sapien ac quam.</li>
                        <li>Lorem ipsum sed urna sapien ac quam.</li>
                    </ul>
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] p-8 md:p-12 shadow-2xl">
                <h2 class="text-2xl font-bold text-center mb-10">Испрати порака</h2>
                <form action="#" class="space-y-4">
                    <input type="text" placeholder="Име и презиме"
                        class="w-full border border-gray-300 rounded-full px-6 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <input type="text" placeholder="Телефонски број:"
                        class="w-full border border-gray-300 rounded-full px-6 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <input type="email" placeholder="Email:"
                        class="w-full border border-gray-300 rounded-full px-6 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <input type="text" placeholder="Family Relationship (семејна врска):"
                        class="w-full border border-gray-300 rounded-full px-6 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400">

                    <div class="border border-gray-300 rounded-[1.5rem] p-4 mt-6">
                        <label class="block font-bold text-sm mb-2">Остави порака..</label>
                        <textarea class="w-full h-40 resize-none focus:outline-none text-sm"
                            placeholder="..."></textarea>
                    </div>

                    <div class="flex justify-center mt-8">
                        <button
                            class="bg-[#0f172a] text-white px-12 py-3 rounded-xl font-bold hover:bg-black transition-colors">
                            Испрати
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="fixed bottom-10 right-10">
            <button class="bg-[#1e40af] text-white p-4 rounded-full shadow-lg hover:scale-110 transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 10l7-7m0 0l7 7m-7-7v18" />
                </svg>
            </button>
        </div>
    </section>

    <section class="py-20 px-6 bg-white">
        <h2 class="text-3xl font-extrabold text-center text-[#1e293b] mb-16">Закажи посета</h2>

        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-[#6d91d1] rounded-[2.5rem] p-8 text-white text-center flex flex-col items-center">
                <h3 class="text-xl font-bold mb-6">Преку телефон</h3>
                <p class="text-[10px] uppercase tracking-wider mb-4 opacity-80">Понеделник-Четврток</p>
                <div class="flex gap-4 text-xs mb-8">
                    <div>Прва смена<br><i class="fa-regular fa-clock"></i> 08:30-10:30</div>
                    <div>Втора смена<br><i class="fa-regular fa-clock"></i> 14:00-18:00</div>
                </div>
                <p class="text-[10px] uppercase tracking-wider mb-2 opacity-80">Петок</p>
                <p class="text-xs mb-10"><i class="fa-regular fa-clock"></i> 8:30-18:00</p>
                <button class="bg-[#0f172a] w-full py-3 rounded-lg font-bold mt-auto hover:bg-black transition-colors">
                    02 25 80365
                </button>
            </div>

            <div class="bg-[#6d91d1] rounded-[2.5rem] p-8 text-white text-center flex flex-col items-center">
                <h3 class="text-xl font-bold mb-8">Закажи Online</h3>
                <p class="text-sm leading-relaxed mb-10">
                    Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the
                    industry's standard dummy text ever since the
                </p>
                <button class="bg-[#0f172a] w-full py-3 rounded-lg font-bold mt-auto hover:bg-black transition-colors">
                    Кликни за календар
                </button>
            </div>

            <div class="bg-[#6d91d1] rounded-[2.5rem] p-8 text-white text-center flex flex-col items-center">
                <h3 class="text-xl font-bold mb-8">Преку портирница</h3>
                <p class="text-[10px] uppercase tracking-wider mb-2 opacity-80">Понеделник-Четврток</p>
                <p class="text-xs mb-8">13:00-14:00 часот</p>
                <p class="text-[10px] uppercase tracking-wider mb-4 opacity-80">Сабота и недела</p>
                <ul class="text-xs space-y-2 opacity-90">
                    <li>1 Група: 08:30-09:30</li>
                    <li>2 Група: 10:30-11:30</li>
                    <li>3 Група: 12:30-13:30</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="py-12 bg-white flex flex-col items-center">
        <h2 class="text-3xl font-extrabold text-[#1e293b] mb-8">Мапа</h2>
        <div class="w-full max-w-5xl px-6">
            <div class="rounded-2xl overflow-hidden shadow-lg border border-gray-200">
                <img src="{{ asset('images/Google maps location of prison.png') }}" alt="Google Map Location"
                    class="w-full h-auto">
            </div>
        </div>
    </section>

    <footer class="bg-blue-700 text-white py-12 px-8 font-sans rounded-t-[3rem] lg:rounded-none relative -mt-6 lg:mt-0">

        <div class="absolute -top-6 left-1/2 transform -translate-x-1/2 lg:hidden">
            <button class="bg-blue-900 hover:bg-blue-950 text-white p-3 rounded-full shadow-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18">
                    </path>
                </svg>
            </button>
        </div>

        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row justify-between items-center lg:items-start gap-8 lg:gap-10 text-sm text-center lg:text-left">

            <div class="flex-shrink-0 mb-4 lg:mb-0">
                <img src="{{ asset('images/Emblem_of_North_Macedonia_(gold).svg') }}" alt="Грб"
                    class="h-16 lg:h-24 w-auto brightness-0 invert opacity-90 mx-auto lg:mx-0">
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

            <div class="flex flex-col items-center lg:items-start gap-4 lg:gap-3 mt-4 lg:mt-0">
                <span class="mb-1 hidden lg:block">Контакт</span>

                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.896-1.596-5.48-4.18-7.076-7.076l1.293-.97c.362-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                    </svg>
                    <span>02 25 80 312</span>
                </div>

                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                    </svg>
                    <a href="mailto:kpuidrizovo@kpuidrizovo.gov.mk"
                        class="hover:underline transition-all">kpuidrizovo@kpuidrizovo.gov.mk</a>
                </div>

                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                    <span>ул.1 колонија Идризово бр.4А</span>
                </div>

                <button
                    class="lg:hidden mt-6 bg-[#0E1B2F] hover:bg-[#172D51] text-white px-8 py-3 rounded-lg text-sm font-semibold tracking-wide shadow-md transition-colors">
                    Закажи посета
                </button>
            </div>

            <div class="hidden lg:block flex-shrink-0 mt-4 lg:mt-0">
                <button
                    class="bg-[#0E1B2F] hover:bg-[#172D51] text-white px-6 py-2.5 rounded text-sm font-semibold tracking-wide transition-colors duration-200 shadow-md">
                    Закажи посета
                </button>
            </div>

        </div>
    </footer>
</body>

</html>
