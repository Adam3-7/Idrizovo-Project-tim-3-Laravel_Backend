<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>КПУ Идризово - Главна Страна</title>
        <script
            src="https://kit.fontawesome.com/08ff52360e.js"
            crossorigin="anonymous"
        ></script>
        <link href="{{ asset('css/output.css') }}" rel="stylesheet" />
    </head>

    <body class="bg-white text-slate-800 antialiased overflow-x-hidden">
        <header class="w-full text-white font-sans shadow-md relative z-50">
            <div
                class="bg-blue-700 hidden md:flex justify-around py-2 px-4 md:px-10 border-b border-blue-400/20 text-sm"
            >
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
                <div
                    class="max-w-7xl mx-auto flex justify-between items-center"
                >
                    <div class="shrink-0">
                        <img
                            src="{{ asset('images/Emblem_of_North_Macedonia_(gold).svg') }}"
                            alt="Logo"
                            class="h-10 md:h-12 w-auto brightness-0 invert"
                        />
                    </div>

                    <nav
                        class="hidden lg:flex items-center space-x-16 font-semibold"
                    >
                        <a href="{{ route('home') }}" class="pb-1">Дома</a>
                        <a href="{{ route('za_nas') }}" class="hover:text-gray-200"
                            >За нас</a
                        >
                        <div
                            class="group relative flex items-center gap-1 cursor-pointer hover:text-gray-200"
                        >
                            <a href="{{ route('novosti') }}">Новости и соопштенија</a>
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </div>
                        <a
                            href="{{ route('racni_izrabotki') }}"
                            class="hover:text-gray-200"
                            >Изработки</a
                        >
                        <a href="{{ route('kontakt') }}" class="hover:text-gray-200">
                            Контакт
                        </a>
                    </nav>

                    <div class="flex items-center gap-4 md:gap-6">
                        <button class="hover:text-gray-300">
                            <i
                                class="fa-brands fa-sistrix text-lg md:text-base"
                            ></i>
                        </button>

                        <button class="lg:hidden hover:text-gray-300">
                            <i class="fa-solid fa-bars text-xl"></i>
                        </button>

                        <button
                            class="hidden lg:block bg-blue-950 hover:bg-black text-white px-6 py-3 rounded-lg font-bold transition-colors"
                        >
                            Закажи посета
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <section
            class="relative h-[70vh] md:h-[80vh] w-full bg-cover bg-center"
            style="
                background-image: url('{{ asset('images/SlikiZatvor/Messenger_creation_3F45726B-7074-4B1D-94A8-C2A59A717751.jpeg') }}');
            "
        >
            <div class="absolute inset-0"></div>

            <div
                class="relative z-10 max-w-7xl mx-auto px-6 lg:px-10 h-full flex flex-col justify-center"
            >
                <h1
                    class="text-5xl md:text-7xl font-extrabold text-white leading-tight mb-4 tracking-wide"
                >
                    КПУ<br />ИДРИЗОВО
                </h1>
                <p class="text-lg md:text-xl font-bold text-white mb-8">
                    со отворено одделение Велес
                </p>
                <button
                    class="bg-blue-700 hover:bg-blue-800 text-white px-8 py-3 rounded-md shadow-lg font-semibold w-max transition-all text-sm"
                >
                    Повеќе за нас
                </button>
            </div>

            <div
                class="absolute bottom-6 right-6 bg-[#29549a] text-white p-4 rounded-full cursor-pointer shadow-lg hover:bg-blue-800 transition-colors"
            >
                <i class="fa-solid fa-arrow-up"></i>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-6 lg:px-10 py-16">
            <div class="flex justify-between items-center mb-10">
                <h2 class="text-2xl font-extrabold text-black">Активности</h2>
                <button
                    class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-2 rounded font-semibold text-sm transition-colors"
                >
                    Прочитај повеќе
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <div
                    class="relative h-[380px] rounded-3xl overflow-hidden shadow-lg group cursor-pointer"
                >
                    <img
                        src="{{ asset('images/Chess.jpg') }}"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex flex-col justify-end p-8 text-white"
                    >
                        <h3 class="text-xl font-bold mb-2">Натпревар во шах</h3>
                        <p class="text-xs text-gray-200 leading-related">
                            Шаховски натпревар што поттикнува фокус, стратешко
                            размислување и позитивна интеракција меѓу учесниците
                            во рамките на поправната средина.
                        </p>
                    </div>
                </div>
                <div
                    class="relative h-[380px] rounded-3xl overflow-hidden shadow-lg group cursor-pointer"
                >
                    <img
                        src="{{ asset('images/knitting.jpg') }}"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex flex-col justify-end p-8 text-white"
                    >
                        <h3 class="text-xl font-bold mb-2">Везење</h3>
                        <p class="text-xs text-gray-200 leading-related">
                            Везењето ги подобрува креативноста, фокусот и фините
                            моторни вештини.
                        </p>
                    </div>
                </div>
                <div
                    class="relative h-[380px] rounded-3xl overflow-hidden shadow-lg group cursor-pointer"
                >
                    <img
                        src="{{ asset('images/woodcarving.jpg') }}"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent flex flex-col justify-end p-8 text-white"
                    >
                        <h3 class="text-xl font-bold mb-2">Резба</h3>
                        <p class="text-xs text-gray-200 leading-related">
                            Рачно изработени резби создадени со грижа, вештина и
                            претворајќи ги едноставните материјали во значајни
                            уметнички дела.
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex justify-center items-center space-x-2">
                <div class="w-8 h-2.5 bg-blue-950 rounded-full"></div>
                <div
                    class="w-2.5 h-2.5 border-2 border-gray-400 rounded-full"
                ></div>
                <div
                    class="w-2.5 h-2.5 border-2 border-gray-400 rounded-full"
                ></div>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-6 lg:px-10 py-10 pb-16">
            <div class="flex justify-between items-center mb-10">
                <h2 class="text-2xl font-extrabold text-[#1a202c]">Е-Весник</h2>
                <button
                    class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-2 rounded font-semibold text-sm transition-colors"
                >
                    Преземи Е-весник
                </button>
            </div>
            <div>
                <img
                    src="{{ asset('images/newspaper.jpg') }}"
                    class="w-full max-w-5xl object-contain"
                />
            </div>
        </section>

        <section
            class="w-full bg-gradient-to-b from-[#e3eaf3] via-[#7c9bc9] to-[#e3eaf3] py-20 mt-10"
        >
            <div class="max-w-7xl mx-auto px-6 lg:px-10">
                <div class="flex justify-between items-center mb-12">
                    <h2 class="text-2xl font-extrabold text-[#11243b]">
                        Новости и соопштенија
                    </h2>
                    <button
                        class="bg-[#29549a] hover:bg-blue-800 text-white px-6 py-2 rounded font-semibold text-sm transition-colors shadow"
                    >
                        Прочитај повеќе
                    </button>
                </div>

                <h3 class="text-center text-white text-xl font-medium mb-8">
                    Нови соопштенија
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
                    <div
                        class="bg-[#9bb3d8]/80 backdrop-blur-sm rounded-xl p-8 text-white flex flex-col justify-between min-h-[340px]"
                    >
                        <div>
                            <h4
                                class="font-bold underline uppercase mb-4 text-sm leading-relaxed"
                            >
                                ИНТЕРЕН ОГЛАС за пополнување на работно место со
                                унапредување на административен службеник
                            </h4>
                            <p
                                class="text-[11px] text-white/90 leading-relaxed"
                            >
                                Врз основа на член 30 став 1 алинеја 2 став 3 и
                                став 5, член 48 и член 49 од Законот за
                                административни службеници („Службен весник на
                                Република Македонија“ бр. 27/14, 199/14, 48/15,
                                154/15, 5/16, 142/16, и 11/18)...
                            </p>
                        </div>
                        <button
                            class="bg-[#11243b] hover:bg-black text-white px-5 py-2.5 rounded text-xs font-bold w-max mt-6 transition-colors"
                        >
                            Види повеќе
                        </button>
                    </div>

                    <div
                        class="bg-[#9bb3d8]/80 backdrop-blur-sm rounded-xl p-8 text-white flex flex-col justify-between min-h-[340px]"
                    >
                        <div>
                            <h4
                                class="font-bold underline uppercase mb-4 text-sm leading-relaxed"
                            >
                                Одлука за избор на кандидати за унапредување на
                                административни службеници
                            </h4>
                            <p
                                class="text-[11px] text-white/90 leading-relaxed"
                            >
                                Врз основа на чл.52 ст.1 од Законот за
                                Административни службеници („Сл.весник на
                                Република Македонија“ бр. 27/14, 199/14, 48/15,
                                154/15, 5/16, 80/16, 127/16, 142/16 2/17, 16/17,
                                11/18 и 275/19)...
                            </p>
                        </div>
                        <button
                            class="bg-[#11243b] hover:bg-black text-white px-5 py-2.5 rounded text-xs font-bold w-max mt-6 transition-colors"
                        >
                            Види повеќе
                        </button>
                    </div>

                    <div
                        class="bg-[#9bb3d8]/80 backdrop-blur-sm rounded-xl p-8 text-white flex flex-col justify-between min-h-[340px]"
                    >
                        <div>
                            <h4
                                class="font-bold underline uppercase mb-4 text-sm leading-relaxed"
                            >
                                Предлог на одлука за избор на кандидати за
                                унапредување на административни службеници
                            </h4>
                            <p
                                class="text-[11px] text-white/90 leading-relaxed"
                            >
                                Врз основа на чл.52 ст.1 од Законот за
                                Административни службеници („Сл.весник на
                                Република Македонија“ бр. 27/14, 199/14, 48/15,
                                154/15, 5/16, 80/16, 127/16, 142/16 2/17, 16/17,
                                11/18 и 275/19)...
                            </p>
                        </div>
                        <button
                            class="bg-[#11243b] hover:bg-black text-white px-5 py-2.5 rounded text-xs font-bold w-max mt-6 transition-colors"
                        >
                            Види повеќе
                        </button>
                    </div>
                </div>

                <h3 class="text-center text-white text-xl font-medium mb-8">
                    Постари соопштенија
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div
                        class="bg-[#9bb3d8]/80 backdrop-blur-sm rounded-xl p-8 text-white flex flex-col justify-between min-h-[340px]"
                    >
                        <div>
                            <h4
                                class="font-bold underline uppercase mb-4 text-sm leading-relaxed"
                            >
                                ИНТЕРЕН ОГЛАС за пополнување на работни места со
                                унапредување на административни службеници
                            </h4>
                            <p
                                class="text-[11px] text-white/90 leading-relaxed"
                            >
                                Врз основа на член 30 став 1 алинеја 2 став 3 и
                                став 5, член 48 и член 49 од Законот за
                                административни службеници („Службен весник на
                                Република Македонија“ бр. 27/14, 199/14, 48/15,
                                154/15, 5/16, 142/16, и 11/18)...
                            </p>
                        </div>
                        <button
                            class="bg-[#11243b] hover:bg-black text-white px-5 py-2.5 rounded text-xs font-bold w-max mt-6 transition-colors"
                        >
                            Види повеќе
                        </button>
                    </div>

                    <div
                        class="bg-[#9bb3d8]/80 backdrop-blur-sm rounded-xl p-8 text-white flex flex-col justify-between min-h-[340px]"
                    >
                        <div>
                            <h4
                                class="font-bold underline uppercase mb-4 text-sm leading-relaxed"
                            >
                                ИНТЕРЕН ОГЛАС за пополнување на работни места со
                                унапредување на припадници на затворска полиција
                            </h4>
                            <p
                                class="text-[11px] text-white/90 leading-relaxed"
                            >
                                Врз основа на член 67 став 1 алинеја 2 од
                                Законот за извршување на санкции („Службен
                                весник на Република Македонија“ бр. 99/19 и
                                220/19), чл.2 од Правилникот за формата и
                                содржината на интерниот...
                            </p>
                        </div>
                        <button
                            class="bg-[#11243b] hover:bg-black text-white px-5 py-2.5 rounded text-xs font-bold w-max mt-6 transition-colors"
                        >
                            Види повеќе
                        </button>
                    </div>

                    <div
                        class="bg-[#9bb3d8]/80 backdrop-blur-sm rounded-xl p-8 text-white flex flex-col justify-between min-h-[340px]"
                    >
                        <div>
                            <h4
                                class="font-bold underline uppercase mb-4 text-sm leading-relaxed"
                            >
                                Рок за поднесување пријави по Јавниот оглас за
                                вработување на неопределено време на припадници
                                на затворска полиција бр.1/2025 година
                            </h4>
                            <p
                                class="text-[11px] text-white/90 leading-relaxed"
                            >
                                Пријавите заедно со документите по Јавниот оглас
                                за вработување на неопределено време на 2025
                                година...
                            </p>
                        </div>
                        <button
                            class="bg-[#11243b] hover:bg-black text-white px-5 py-2.5 rounded text-xs font-bold w-max mt-6 transition-colors"
                        >
                            Види повеќе
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-6 lg:px-10 py-16">
            <div class="flex justify-between items-center mb-10">
                <h2 class="text-2xl font-extrabold text-[#1a202c]">
                    Рачни изработки
                </h2>
                <button
                    class="bg-[#29549a] hover:bg-blue-800 text-white px-6 py-2 rounded font-semibold text-sm transition-colors"
                >
                    Прочитај повеќе
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div
                    class="relative h-[420px] rounded-3xl overflow-hidden shadow-lg group cursor-pointer"
                >
                    <img
                        src="{{ asset('images/handmade-bag-1.webp') }}"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-[#360818]/90 via-black/20 to-transparent flex flex-col justify-end p-8 text-white"
                    >
                        <h3 class="text-lg font-bold mb-2">Lorem Ipsum</h3>
                        <p class="text-xs text-white/80 leading-relaxed">
                            Lorem Ipsum is simply dummy text of the printing and
                            typesetting industry. Lorem Ipsum has been the
                            industry's standard dummy text ever since the
                        </p>
                    </div>
                </div>

                <div
                    class="relative h-[420px] rounded-3xl overflow-hidden shadow-lg group cursor-pointer"
                >
                    <img
                        src="{{ asset('images/mannequin-1.webp') }}"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-[#202925]/90 via-black/20 to-transparent flex flex-col justify-end p-8 text-white"
                    >
                        <h3 class="text-lg font-bold mb-2">Lorem Ipsum</h3>
                        <p class="text-xs text-white/80 leading-relaxed">
                            Lorem Ipsum is simply dummy text of the printing and
                            typesetting industry. Lorem Ipsum has been the
                            industry's standard dummy text ever since the
                        </p>
                    </div>
                </div>

                <div
                    class="relative h-[420px] rounded-3xl overflow-hidden shadow-lg group cursor-pointer"
                >
                    <img
                        src="{{ asset('images/business-shirt-1.jpg') }}"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-[#2e343e]/90 via-black/20 to-transparent flex flex-col justify-end p-8 text-white"
                    >
                        <h3 class="text-lg font-bold mb-2">Lorem Ipsum</h3>
                        <p class="text-xs text-white/80 leading-relaxed">
                            Lorem Ipsum is simply dummy text of the printing and
                            typesetting industry. Lorem Ipsum has been the
                            industry's standard dummy text ever since the
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-6 lg:px-10 py-8">
            <h2 class="text-2xl font-extrabold text-[#1a202c] mb-8">
                Галерија
            </h2>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-6">
                <div
                    class="relative h-48 rounded-2xl overflow-hidden shadow-md cursor-pointer group"
                >
                    <img
                        src="{{ asset('images/handmade-bag-1.webp') }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-[#3a081a]/90 via-transparent to-transparent flex items-end justify-center pb-4"
                    >
                        <span
                            class="text-white font-bold text-xs tracking-wider"
                            >РАЧНИ ИЗРАБОТКИ</span
                        >
                    </div>
                </div>
                <div
                    class="relative h-48 rounded-2xl overflow-hidden shadow-md cursor-pointer group"
                >
                    <img
                        src="{{ asset('images/Chess.jpg') }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-[#1b3d5e]/90 via-transparent to-transparent flex items-end justify-center pb-4"
                    >
                        <span
                            class="text-white font-bold text-xs tracking-wider"
                            >АКТИВНОСТИ</span
                        >
                    </div>
                </div>
                <div
                    class="relative h-48 rounded-2xl overflow-hidden shadow-md cursor-pointer group"
                >
                    <img
                        src="{{ asset('images/gathering-space.webp') }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex items-end justify-center pb-4"
                    >
                        <span
                            class="text-white font-bold text-xs tracking-wider"
                            >НАСТАНИ</span
                        >
                    </div>
                </div>
                <div
                    class="relative h-48 rounded-2xl overflow-hidden shadow-md cursor-pointer group"
                >
                    <img
                        src="{{ asset('images/prison-cell.jpg') }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-[#4a2e15]/90 via-transparent to-transparent flex items-end justify-center pb-4"
                    >
                        <span
                            class="text-white font-bold text-xs tracking-wider"
                            >УСТАНОВА</span
                        >
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-3 md:grid-cols-6 gap-4">
                <div class="h-44 rounded-xl overflow-hidden shadow">
                    <img
                        src="{{ asset('images/handmade-bag-1.webp') }}"
                        class="w-full h-full object-cover hover:scale-110 transition-transform cursor-pointer"
                    />
                </div>
                <div class="h-44 rounded-xl overflow-hidden shadow">
                    <img
                        src="{{ asset('images/business-shirt-1.jpg') }}"
                        class="w-full h-full object-cover hover:scale-110 transition-transform cursor-pointer"
                    />
                </div>
                <div class="h-44 rounded-xl overflow-hidden shadow">
                    <img
                        src="{{ asset('images/mannequin-1.webp') }}"
                        class="w-full h-full object-cover hover:scale-110 transition-transform cursor-pointer"
                    />
                </div>
                <div class="h-44 rounded-xl overflow-hidden shadow">
                    <img
                        src="{{ asset('images/woodcarving.jpg') }}"
                        class="w-full h-full object-cover hover:scale-110 transition-transform cursor-pointer"
                    />
                </div>
                <div class="h-44 rounded-xl overflow-hidden shadow">
                    <img
                        src="{{ asset('images/handmade-bag-2.jpg') }}"
                        class="w-full h-full object-cover hover:scale-110 transition-transform cursor-pointer"
                    />
                </div>
                <div class="h-44 rounded-xl overflow-hidden shadow">
                    <img
                        src="{{ asset('images/handmadde-bag-3.jpg') }}"
                        class="w-full h-full object-cover hover:scale-110 transition-transform cursor-pointer"
                    />
                </div>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-6 lg:px-10 py-24">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="flex flex-col items-center">
                    <img
                        src="{{ asset('images/Home_Page_Icons/Gemini_Generated_Image_mncbfamncbfamncb (1) 1.png') }}"
                        class="h-75 mb-8 opacity-80"
                        alt="Law"
                    />
                    <div
                        class="bg-[#789ac9] w-full rounded-2xl py-10 px-6 text-center text-white h-[200px] shadow-lg flex flex-col justify-center"
                    >
                        <h3
                            class="font-extrabold uppercase mb-5 text-sm tracking-widest"
                        >
                            РЕГУЛАТИВА
                        </h3>
                        <ul
                            class="text-[11px] font-bold space-y-2 uppercase tracking-wider"
                        >
                            <li
                                class="underline cursor-pointer hover:text-blue-100"
                            >
                                ЗАКОНИ
                            </li>
                            <li
                                class="underline cursor-pointer hover:text-blue-100"
                            >
                                ПРАВИЛНИЦИ
                            </li>
                            <li
                                class="underline cursor-pointer hover:text-blue-100"
                            >
                                УПАТСТВО И ПРОТОКОЛИ
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="flex flex-col items-center">
                    <img
                        src="{{ asset('images/Home_Page_Icons/Gemini_Generated_Image_2wsngo2wsngo2wsn (2) 1.png') }}"
                        class="h-75 mb-8 opacity-80"
                        alt="Resources"
                    />
                    <div
                        class="bg-[#789ac9] w-full rounded-2xl py-10 px-6 text-center text-white h-[200px] shadow-lg flex flex-col justify-center"
                    >
                        <h3
                            class="font-extrabold uppercase mb-5 text-sm tracking-widest"
                        >
                            РЕСУРСИ
                        </h3>
                        <ul
                            class="text-[11px] font-bold space-y-2 uppercase tracking-wider"
                        >
                            <li
                                class="underline cursor-pointer hover:text-blue-100"
                            >
                                ЈАВНИ НАБАВКИ
                            </li>
                            <li
                                class="underline cursor-pointer hover:text-blue-100"
                            >
                                БУЏЕТ
                            </li>
                            <li
                                class="underline cursor-pointer hover:text-blue-100"
                            >
                                ИЗВЕШТАИ
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="flex flex-col items-center">
                    <img
                        src="{{ asset('images/Home_Page_Icons/Gemini_Generated_Image_g8opq7g8opq7g8op (1) 1.png') }}"
                        class="h-75 mb-8 opacity-80"
                        alt="Public Relations"
                    />
                    <div
                        class="bg-[#789ac9] w-full rounded-2xl py-10 px-6 text-center text-white h-[200px] shadow-lg flex flex-col justify-center"
                    >
                        <h3
                            class="font-extrabold uppercase mb-5 text-sm tracking-widest"
                        >
                            ОДНОСИ СО ЈАВНОСТА
                        </h3>
                        <ul
                            class="text-[11px] font-bold space-y-2 uppercase tracking-wider"
                        >
                            <li
                                class="underline cursor-pointer hover:text-blue-100"
                            >
                                ИНФОРМАЦИИ ОД ЈАВЕН КАРАКТЕР
                            </li>
                            <li
                                class="underline cursor-pointer hover:text-blue-100"
                            >
                                ОГЛАСИ
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="max-w-5xl mx-auto px-6 py-6 pb-24">
            <div class="flex flex-col md:flex-row gap-6">
                <div
                    class="bg-[#111827] hover:bg-black transition-colors text-white py-5 px-8 rounded-lg flex-1 flex justify-between items-center cursor-pointer shadow-xl"
                >
                    <span class="font-bold text-base">Пријави корупција</span>
                    <span class="font-bold text-base">02 25 80 312</span>
                </div>

                <div
                    class="bg-[#111827] hover:bg-black transition-colors text-white py-5 px-8 rounded-lg flex-1 flex justify-center items-center cursor-pointer shadow-xl"
                >
                    <span class="font-bold text-base text-center"
                        >Годишен план за спречување на<br />корупција</span
                    >
                </div>
            </div>
        </section>

        <footer
            class="bg-blue-700 text-white py-12 px-8 font-sans rounded-t-[3rem] lg:rounded-none relative -mt-6 lg:mt-0"
        >
            <div
                class="absolute -top-6 left-1/2 transform -translate-x-1/2 lg:hidden"
            >
                <button
                    class="bg-blue-900 hover:bg-blue-950 text-white p-3 rounded-full shadow-xl transition-colors"
                >
                    <svg
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M5 10l7-7m0 0l7 7m-7-7v18"
                        ></path>
                    </svg>
                </button>
            </div>

            <div
                class="max-w-7xl mx-auto flex flex-col lg:flex-row justify-between items-center lg:items-start gap-8 lg:gap-10 text-sm text-center lg:text-left"
            >
                <div class="flex-shrink-0 mb-4 lg:mb-0">
                    <img
                        src="{{ asset('images/Emblem_of_North_Macedonia_(gold).svg') }}"
                        alt="Грб"
                        class="h-16 lg:h-24 w-auto brightness-0 invert opacity-90 mx-auto lg:mx-0"
                    />
                </div>

                <div class="flex flex-col gap-2 lg:gap-3">
                    <a href="#" class="hover:underline transition-all">Дома</a>
                </div>

                <div class="flex flex-col gap-2 lg:gap-3">
                    <a href="#" class="hover:underline transition-all"
                        >За нас</a
                    >
                    <a
                        href="#"
                        class="hover:underline transition-all opacity-80 lg:opacity-100"
                        >Историја</a
                    >
                    <a
                        href="#"
                        class="hover:underline transition-all opacity-80 lg:opacity-100"
                        >Визија</a
                    >
                    <a
                        href="#"
                        class="hover:underline transition-all opacity-80 lg:opacity-100"
                        >Мисија</a
                    >
                </div>

                <div class="flex flex-col gap-2 lg:gap-3">
                    <a href="#" class="hover:underline transition-all"
                        >Новости и соопштенија</a
                    >
                    <a
                        href="#"
                        class="hover:underline transition-all opacity-80 lg:opacity-100"
                        >Активности</a
                    >
                    <a
                        href="#"
                        class="hover:underline transition-all opacity-80 lg:opacity-100"
                        >Соопштенија</a
                    >
                </div>

                <div class="flex flex-col gap-2 lg:gap-3">
                    <a href="#" class="hover:underline transition-all"
                        >Изработки</a
                    >
                </div>

                <div
                    class="flex flex-col items-center lg:items-start gap-4 lg:gap-3 mt-4 lg:mt-0"
                >
                    <span class="mb-1 hidden lg:block">Контакт</span>

                    <div class="flex items-center gap-2">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.5"
                            stroke="currentColor"
                            class="w-4 h-4"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.896-1.596-5.48-4.18-7.076-7.076l1.293-.97c.362-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"
                            />
                        </svg>
                        <span>02 25 80 312</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.5"
                            stroke="currentColor"
                            class="w-4 h-4"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"
                            />
                        </svg>
                        <a
                            href="mailto:kpuidrizovo@kpuidrizovo.gov.mk"
                            class="hover:underline transition-all"
                            >kpuidrizovo@kpuidrizovo.gov.mk</a
                        >
                    </div>

                    <div class="flex items-center gap-2">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.5"
                            stroke="currentColor"
                            class="w-4 h-4"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"
                            />
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"
                            />
                        </svg>
                        <span>ул.1 колонија Идризово бр.4А</span>
                    </div>

                    <button
                        class="lg:hidden mt-6 bg-[#0E1B2F] hover:bg-[#172D51] text-white px-8 py-3 rounded-lg text-sm font-semibold tracking-wide shadow-md transition-colors"
                    >
                        Закажи посета
                    </button>
                </div>

                <div class="hidden lg:block flex-shrink-0 mt-4 lg:mt-0">
                    <button
                        class="bg-[#0E1B2F] hover:bg-[#172D51] text-white px-6 py-2.5 rounded text-sm font-semibold tracking-wide transition-colors duration-200 shadow-md"
                    >
                        Закажи посета
                    </button>
                </div>
            </div>
        </footer>
    </body>
</html>
