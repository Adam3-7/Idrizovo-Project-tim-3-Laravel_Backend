<!DOCTYPE html>
<html lang="mk">
<head>
  <meta charset="UTF-8">
  <script src="https://kit.fontawesome.com/fccd738068.js" crossorigin="anonymous"></script>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Рачни изработки</title>

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800">

<!-- ================= HEADER ================= -->
<header class="bg-blue-800 text-white">

  <!-- Top bar -->
  <div class="flex justify-between items-center px-6 py-2 text-sm">
    <div>📞 02 25 80 312</div>
    <div>✉️ kpuidrizovo@kpuidrizovo.gov.mk</div>
    <div>📍 ул. Колонија Идризово бб-А</div>
    <div> <i class="fa-solid fa-globe"></i></div>
  </div>

  <!-- Navigation -->
  <div class="flex justify-between items-center px-8 py-4">
<div class="flex items-center">
    <a href="#">
      <img src="{{ asset('images/Emblem_of_North_Macedonia_(gold).svg.png') }}" alt="Лого КПУ Идризово" class="h-12 w-auto object-contain">
    </a>
  </div>
    <nav class="space-x-6 hidden md:block">
      <a href="#">Дома</a>
      <a href="#">За нас</a>
      <a href="#">Новости и соопштенија <i class="fa-solid fa-chevron-down"></i></a>
      <a href="#" class="underline">Изработки</a>
      <a href="#">Контакт</a>
      <a href="#"><i class="fa-solid fa-magnifying-glass"></i></a>
    </nav>

    <button class="bg-black px-4 py-2 rounded">Закажи посета</button>
  </div>

</header>

<!-- ================= HERO SECTION ================= -->
<section class="relative">

  <!-- 🔴 ТУКА СТАВИ HERO СЛИКА -->
  <img src="{{ asset('images/hero-rachni-izrabotki.jpg') }}"
    class="w-full h-[500px] object-cover">

  <!-- Overlay текст -->
  <div class="absolute top-1/3 left-10 text-white">
    <h1 class="text-5xl font-bold leading-tight">
      Рачни <br> Изработки
    </h1>
  </div>

</section>

<!-- ================= INTRO ================= -->
<section class="max-w-5xl mx-auto mt-10 px-4">

  <div class="border rounded-xl p-6 bg-white shadow">
    <h2 class="text-xl font-semibold mb-3">
      Рачни изработки во КПУ Идризово
    </h2>

    <p class="text-sm leading-relaxed">
      Lorem ipsum dolor sit amet consectetur adipisicing elit. Pariatur error praesentium, odio explicabo quas ratione? Ratione, delectus? Placeat dolores harum aut iste exercitationem sequi quibusdam, tempore ab laudantium unde ea sed animi minima ipsam necessitatibus debitis accusamus suscipit possimus cumque sunt tempora ad dolore blanditiis. Reprehenderit quasi doloribus deleniti autem.
    </p>
  </div>

  <!-- Quote -->
  <p class="text-center italic mt-8 text-lg">
    „Секој производ носи своја приказна и придонесува за ресоцијализација.“
  </p>

</section>

<!-- ================= CARDS ================= -->
<section class="max-w-6xl mx-auto mt-10 grid md:grid-cols-5 gap-4 px-4">

  <!-- Card -->
  <div class="border p-4 rounded bg-white text-sm">
    Во секој бод...
  </div>

  <div class="border p-4 rounded bg-white text-sm">
    Сликите што ги цртам...
  </div>

  <div class="border p-4 rounded bg-white text-sm">
    Работилницата ми дава мир...
  </div>

  <div class="border p-4 rounded bg-white text-sm">
    Кога плетам ташна...
  </div>

  <div class="border p-4 rounded bg-white text-sm">
    Во секој бод...
  </div>

</section>
<section class="max-w-6xl mx-auto mt-20 grid md:grid-cols-2 gap-12 px-6 items-center">
        <div class="overflow-x-auto rounded-3xl border border-slate-300 bg-white/80 p-4 shadow-sm">
            <div class="flex gap-4 min-w-max">
                <img src="{{ asset('images/bag1.jpg') }}" class="h-64 w-[260px] object-cover rounded-3xl" alt="Bag 1">
                <img src="{{ asset('images/bag1.jpg') }}" class="h-64 w-[260px] object-cover rounded-3xl" alt="Bag 1">
                <img src="{{ asset('images/bag1.jpg') }}" class="h-64 w-[260px] object-cover rounded-3xl" alt="Bag 1">
                <img src="{{ asset('images/bag1.jpg') }}" class="h-64 w-[260px] object-cover rounded-3xl" alt="Bag 1">
            </div>
        </div>

        <div>
            <h3 class="text-2xl font-bold mb-4">Уметност со игла и конец</h3>
            <p class="text-sm leading-relaxed mb-6 text-gray-700">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
            </p>
            <button class="bg-[#0f172a] text-white px-6 py-2 text-sm font-medium rounded hover:bg-blue-900 transition">
                Види повеќе
            </button>
        </div>
    </section>

    <section class="max-w-6xl mx-auto mt-24 grid md:grid-cols-2 gap-12 px-6 items-center">
        <div class="order-2 md:order-1">
            <h3 class="text-2xl font-bold mb-4">Резби од дрво</h3>
            <p class="text-sm leading-relaxed mb-6 text-gray-700">
                Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.
            </p>
            <button class="bg-[#0f172a] text-white px-6 py-2 text-sm font-medium rounded hover:bg-blue-900 transition">
                Види повеќе
            </button>
        </div>

        <div class="order-1 md:order-2">
            <div class="overflow-x-auto rounded-3xl border border-slate-300 bg-white/80 p-4 shadow-sm">
                <div class="flex gap-4 min-w-max">
                    <img src="{{ asset('images/bag2.jpg') }}" class="h-64 w-[260px] object-cover rounded-3xl" alt="Bag 2">
                    <img src="{{ asset('images/bag2.jpg') }}" class="h-64 w-[260px] object-cover rounded-3xl" alt="Bag 2">
                    <img src="{{ asset('images/bag2.jpg') }}" class="h-64 w-[260px] object-cover rounded-3xl" alt="Bag 2">
                    <img src="{{ asset('images/bag2.jpg') }}" class="h-64 w-[260px] object-cover rounded-3xl" alt="Bag 2">
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-6xl mx-auto mt-24 grid md:grid-cols-2 gap-12 px-6 items-center">
        <div class="overflow-x-auto rounded-3xl border border-slate-300 bg-white/80 p-4 shadow-sm">
            <div class="flex gap-4 min-w-max">
                <img src="{{ asset('images/bag3.jpg') }}" class="h-64 w-[260px] object-cover rounded-3xl" alt="Bag 3">
                <img src="{{ asset('images/bag3.jpg') }}" class="h-64 w-[260px] object-cover rounded-3xl" alt="Bag 3">
                <img src="{{ asset('images/bag3.jpg') }}" class="h-64 w-[260px] object-cover rounded-3xl" alt="Bag 3">
                <img src="{{ asset('images/bag3.jpg') }}" class="h-64 w-[260px] object-cover rounded-3xl" alt="Bag 3">
            </div>
        </div>

        <div>
            <h3 class="text-2xl font-bold mb-4">Боја и перспектива: слики</h3>
            <p class="text-sm leading-relaxed mb-6 text-gray-700">
                Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet.
            </p>
            <button class="bg-[#0f172a] text-white px-6 py-2 text-sm font-medium rounded hover:bg-blue-900 transition">
                Види повеќе
            </button>
        </div>
    </section>

    <section class="max-w-6xl mx-auto mt-24 grid md:grid-cols-2 gap-12 px-6 items-center mb-20">
        <div class="order-2 md:order-1">
            <h3 class="text-2xl font-bold mb-4">Керамика</h3>
            <p class="text-sm leading-relaxed mb-6 text-gray-700">
                At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident.
            </p>
            <button class="bg-[#0f172a] text-white px-6 py-2 text-sm font-medium rounded hover:bg-blue-900 transition">
                Види повеќе
            </button>
        </div>

        <div class="order-1 md:order-2">
            <div class="overflow-x-auto rounded-3xl border border-slate-300 bg-white/80 p-4 shadow-sm">
                <div class="flex gap-4 min-w-max">
                    <img src="{{ asset('images/bag4.jpg') }}" class="h-64 w-[260px] object-cover rounded-3xl" alt="Bag 4">
                    <img src="{{ asset('images/bag4.jpg') }}" class="h-64 w-[260px] object-cover rounded-3xl" alt="Bag 4">
                    <img src="{{ asset('images/bag4.jpg') }}" class="h-64 w-[260px] object-cover rounded-3xl" alt="Bag 4">
                    <img src="{{ asset('images/bag4.jpg') }}" class="h-64 w-[260px] object-cover rounded-3xl" alt="Bag 4">
                </div>
            </div>
        </div>
    </section>
   <footer class="bg-[#2b5292] text-white mt-24">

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

</body>
</html>
