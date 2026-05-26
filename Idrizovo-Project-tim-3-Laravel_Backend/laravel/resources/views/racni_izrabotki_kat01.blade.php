<!DOCTYPE html>
<html lang="mk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Уметност со игла и конец - КПУ Идризово</title>
    <style>
        body {
            /* Синја боја од другите изгледи */
            background: linear-gradient(180deg, #c7d9f3 0%, #4f7dd4 50%, #1f4db9 100%);
            min-height: 100vh;
        }
        .product-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.35);
        }
    </style>
</head>
<body class="font-sans text-[#0f172a]">

<nav class="bg-[#0f172a] sticky top-0 z-50 shadow-sm px-6 py-4">
    <div class="max-w-7xl mx-auto flex items-center justify-between">
        <div class="flex items-center gap-8">
            
            <a href="{{ route('home') }}" class="flex items-center">
                <img src="{{ asset('images/Emblem_of_North_Macedonia_(gold).svg.png') }}" alt="Лого КПУ Идризово" class="h-14 w-auto object-contain">
            </a>

            <div class="hidden md:flex gap-6 text-sm font-medium text-white">
                <a href="#" class="hover:text-blue-200 transition">Дома</a>
                <a href="#" class="hover:text-blue-200 transition">За нас</a>
                <div class="relative group">
                    <button class="flex items-center gap-1 hover:text-blue-200 transition">Новости и соопштенија ▾</button>
                </div>
                <a href="#" class="hover:text-blue-200 border-b-2 border-blue-200 pb-1">Изработки</a>
                <a href="#" class="hover:text-blue-200 transition">Контакт</a>
            </div>
        </div>
        
        <button class="bg-[#0f172a] hover:bg-black text-white px-6 py-2 rounded text-sm font-bold uppercase tracking-wider transition-all">
            Закажи посета
        </button>
    </div>
</nav>

    <main class="max-w-6xl mx-auto px-6 py-12">
        
        <div class="flex items-center gap-4 mb-12">
            <a href="{{ route('home') }}" class="p-2 hover:bg-white/20 rounded-full transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <h1 class="text-3xl font-bold tracking-tight">Уметност со игла и конец</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mb-20">
            
            <div class="product-card rounded-3xl overflow-hidden shadow-xl transition hover:scale-[1.02]">
                <img src="product1.jpg" class="w-full h-[350px] object-cover" alt="Product">
                <div class="p-8">
                    <h3 class="text-xl font-bold mb-3">Lorem Ipsum</h3>
                    <p class="text-sm leading-relaxed opacity-80 mb-6">
                        Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the.
                    </p>
                    <button onclick="openModal()" class="bg-[#0f172a] text-white px-8 py-2.5 rounded-lg text-sm font-bold transition hover:bg-black">
                        Резервирај
                    </button>
                </div>
            </div>

            <div class="product-card rounded-3xl overflow-hidden shadow-xl transition hover:scale-[1.02]">
                <img src="product2.jpg" class="w-full h-[350px] object-cover" alt="Product">
                <div class="p-8">
                    <h3 class="text-xl font-bold mb-3">Lorem Ipsum</h3>
                    <p class="text-sm leading-relaxed opacity-80 mb-6">
                        Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the.
                    </p>
                    <button onclick="openModal()" class="bg-[#0f172a] text-white px-8 py-2.5 rounded-lg text-sm font-bold transition hover:bg-black">
                        Резервирај
                    </button>
                </div>
            </div>

            <div class="product-card rounded-3xl overflow-hidden shadow-xl transition hover:scale-[1.02]">
                <img src="product3.jpg" class="w-full h-[350px] object-cover" alt="Product">
                <div class="p-8">
                    <h3 class="text-xl font-bold mb-3">Lorem Ipsum</h3>
                    <p class="text-sm leading-relaxed opacity-80 mb-6">
                        Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the.
                    </p>
                    <button onclick="openModal()" class="bg-[#0f172a] text-white px-8 py-2.5 rounded-lg text-sm font-bold transition hover:bg-black">
                        Резервирај
                    </button>
                </div>
            </div>

            <div class="product-card rounded-3xl overflow-hidden shadow-xl transition hover:scale-[1.02]">
                <img src="product4.jpg" class="w-full h-[350px] object-cover" alt="Product">
                <div class="p-8">
                    <h3 class="text-xl font-bold mb-3">Lorem Ipsum</h3>
                    <p class="text-sm leading-relaxed opacity-80 mb-6">
                        Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the.
                    </p>
                    <button onclick="openModal()" class="bg-[#0f172a] text-white px-8 py-2.5 rounded-lg text-sm font-bold transition hover:bg-black">
                        Резервирај
                    </button>
                </div>
            </div>

        </div>
    </main>

    <footer class="bg-[#0f172a] text-white mt-24">
    <div class="max-w-[1400px] mx-auto px-6 py-12">
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-7 gap-6 items-start">
            
            <div class="flex justify-center lg:justify-start">
                <div class="w-20 h-20 bg-white/10 rounded-full flex items-center justify-center border border-white/20">
                    <img src="{{ asset('images/Emblem_of_North_Macedonia_(gold).svg.png') }}" alt="Грб" class="w-14 h-14 object-contain brightness-0 invert">
                </div>
            </div>

            <div class="text-sm font-medium uppercase tracking-wide text-center lg:text-left">
                <a href="#" class="hover:text-blue-200 transition">Дома</a>
            </div>

            <div class="text-xs space-y-3 text-center lg:text-left">
                <p class="font-bold text-sm uppercase mb-1">За нас</p>
                <a href="#" class="block hover:underline opacity-90">Историја</a>
                <a href="#" class="block hover:underline opacity-90">Визија</a>
                <a href="#" class="block hover:underline opacity-90">Мисија</a>
            </div>

            <div class="text-xs space-y-3 text-center lg:text-left">
                <p class="font-bold text-sm uppercase mb-1">Информации</p>
                <a href="#" class="block hover:underline opacity-90">Новости и соопштенија</a>
                <a href="#" class="block hover:underline opacity-90">Активности</a>
                <a href="#" class="block hover:underline opacity-90">Соопштенија</a>
            </div>

            <div class="text-sm font-medium uppercase tracking-wide text-center lg:text-left">
                <a href="#" class="hover:text-blue-200 transition">Изработки</a>
            </div>

            <div class="text-xs space-y-3 text-center lg:text-left">
                <p class="font-bold text-sm uppercase mb-1">Контакт</p>
                <p class="flex items-center justify-center lg:justify-start gap-2">
                    <span>📞</span> 02 25 80 312
                </p>
                <p class="flex items-center justify-center lg:justify-start gap-2 break-all">
                    <span>✉️</span> kpuidrizovo@kpuidrizovo.gov.mk
                </p>
                <p class="flex items-center justify-center lg:justify-start gap-2 opacity-80 italic">
                    <span>📍</span> ул.1 колонија Идризово
                </p>
            </div>

            <div class="flex justify-center lg:justify-end">
                <button class="bg-[#0f172a] hover:bg-black text-white px-5 py-3 rounded text-[10px] font-bold uppercase tracking-tighter transition-all shadow-xl border border-white/10 whitespace-nowrap">
                    Закажи посета
                </button>
            </div>

        </div>

        <div class="mt-12 pt-6 border-t border-white/10 text-center">
            <p class="text-[10px] text-blue-100/60 uppercase tracking-widest">
                © 2026 УПП КАЗНЕНО-ПОПРАВЕН ДОМ ИДРИЗОВО - Сите права се задржани
            </p>
        </div>
    </div>
</footer>

<div id="reservationModal" class="fixed inset-0 z-[999] hidden flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="relative bg-[#7499d1] w-full max-w-sm p-8 rounded-xl shadow-2xl text-center border border-white/20">
        
        <button onclick="closeModal()" class="absolute top-3 right-4 text-black text-2xl hover:scale-110 transition leading-none">
            &times;
        </button>

        <h3 class="text-xl font-bold text-[#0f172a] mb-4 uppercase tracking-wider">Резервирај</h3>
        
        <div class="bg-white/20 py-6 px-4 rounded-lg border border-white/10">
            <p class="text-[#0f172a] font-medium leading-relaxed">
                На бројот <span class="font-bold underline text-lg">07X XXX XXX</span> јавете се за да ја резервирате вашата нарачка.
            </p>
            <p class="mt-4 text-[#0f172a] font-semibold italic">Ви Благодариме.</p>
        </div>
    </div>
</div>

<script>
    // Функција која го ПРИКАЖУВА попапот
    function openModal() {
        const modal = document.getElementById('reservationModal');
        if (modal) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Стопира скролање на страната
        }
    }

    // Функција која го КРИЕ попапот
    function closeModal() {
        const modal = document.getElementById('reservationModal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto'; // Враќа скролање
        }
    }

    // Затвори ако се кликне на сивата површина (надвор од квадратчето)
    window.onclick = function(event) {
        const modal = document.getElementById('reservationModal');
        if (event.target == modal) {
            closeModal();
        }
    }
</script>

</body>
</html>
