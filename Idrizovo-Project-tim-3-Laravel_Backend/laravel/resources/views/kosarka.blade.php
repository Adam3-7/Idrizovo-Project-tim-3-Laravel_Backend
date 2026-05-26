<!doctype html>
<html lang="mk">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="{{ asset('css/output.css') }}" rel="stylesheet">
  <script src="https://kit.fontawesome.com/1c551004dc.js" crossorigin="anonymous"></script>
</head>

<body class="font-sans">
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

  <section class="relative w-full overflow-hidden">
    <img src="{{ asset('images/basketball.jpg') }}" alt="Кошарка"
      class="w-full h-80 sm:h-112.5 md:h-137.5 lg:h-175 object-cover">
    <div class="absolute inset-0"></div>
    <div class="absolute inset-0 flex items-center">
      <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 md:px-10">
        <div class="max-w-xl">
          <p class="text-sm sm:text-base md:text-lg font-semibold mb-2 md:mb-4">Најнова активност</p>
          <h1 class="text-3xl sm:text-5xl md:text-6xl lg:text-7xl font-bold leading-tight mb-3 md:mb-5">Кошарка</h1>
          <p class="text-sm sm:text-base md:text-lg text-white/90 leading-relaxed mb-5 md:mb-7 max-w-md">Кошарка за
            подобрување на физичкото здравје, тимската работа и позитивниот ангажман.</p>
          <a href="#"
            class="inline-block bg-blue-700 hover:bg-blue-800 transition-colors duration-200 text-white px-5 py-3 rounded-lg text-sm sm:text-base font-semibold shadow-lg">Прочитај
            повеќе</a>
        </div>
      </div>
    </div>
  </section>
  <section class="max-w-7xl mx-auto py-10 px-6">
    <h2 class="text-2xl font-bold text-blue-950 mb-6">Најчитани активности</h2>
    <div class="grid md:grid-cols-4 gap-6">
      <div class="md:col-span-2 relative rounded-xl overflow-hidden">
        <img src="{{ asset('images/sah.jpg') }}" class="w-full h-full object-cover">
        <div class="absolute  bottom-0 p-3 w-full bg-black/30  text-white">
          <h3 class="text-xl font-bold text-white underline ">Натпревар во шах</h3>
          <p class="pt-2">Шаховски натпревар што потикнува фокус, стратешко размислување и позитивна интеракција меѓу
            учесниците во рамките на поправната средина.</p>
          <a href="#" class="hover:text-gray-200 underline pt-2">Прочитај повеќе</a>
        </div>
      </div>
      <div class="grid gap-6 overflow-hidden">
        <div class="relative rounded-xl overflow-hidden h-full">
          <img src="{{ asset('images/welding.webp') }}" class="w-full h-full object-cover">
          <div
            class="absolute inset-0 bg-linear-to-t from-black/70 via-black/30 to-transparent flex flex-col justify-end p-4 text-white">
            <h3 class="text-lg font-bold">Заварување</h3>
            <p class="text-sm mt-1">Активности за заварување каде што учесниците учат безбедно да спојуваат и обликуваат
              метал.</p>
            <a href="#" class="underline mt-2 text-sm">Прочитај повеќе</a>
          </div>
        </div>
        <div class="relative rounded-xl overflow-hidden h-full">
          <img src="{{ asset('images/hammer.webp') }}" class="w-full h-full object-cover">
          <div
            class="absolute inset-0 bg-linear-to-t from-black/70 via-black/30 to-transparent flex flex-col justify-end p-4 text-white">
            <h3 class="text-lg font-bold">Столарија</h3>
            <p class="text-sm mt-1">Активности за столарија каде што учесниците учат безбедно да спојуваат и обликуваат
              дрво.</p>
            <a href="#" class="underline mt-2 text-sm">Прочитај повеќе</a>
          </div>
        </div>
      </div>
      <div class="grid gap-6 overflow-hidden">
        <div class="relative rounded-xl overflow-hidden h-full">
          <img src="{{ asset('images/carving.webp') }}" class="w-full h-full object-cover">
          <div
            class="absolute inset-0 bg-linear-to-t from-black/70 via-black/30 to-transparent flex flex-col justify-end p-4 text-white">
            <h3 class="text-lg font-bold">Резба</h3>
            <p class="text-sm mt-1">Активности за резба каде што учесниците учат безбедно да спојуваат и обликуваат
              дрво.</p>
            <a href="#" class="underline mt-2 text-sm">Прочитај повеќе</a>
          </div>
        </div>
        <div class="relative rounded-xl overflow-hidden h-full">
          <img src="{{ asset('images/electrical.webp') }}" class="w-full h-full object-cover">
          <div
            class="absolute inset-0 bg-linear-to-t from-black/70 via-black/30 to-transparent flex flex-col justify-end p-4 text-white">
            <h3 class="text-lg font-bold">Електрика</h3>
            <p class="text-sm mt-1">Активности за електрика каде што учесниците учат безбедно да спојуваат и обликуваат
              дрво.</p>
            <a href="#" class="underline mt-2 text-sm">Прочитај повеќе</a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="max-w-7xl mx-auto py-10 px-6">
    <h2 class="text-2xl font-bold text-blue-950 mb-6">Најчитани активности</h2>
    <div class="grid md:grid-cols-4 gap-6">

      <div class="grid gap-6 overflow-hidden">
        <div class="relative rounded-xl overflow-hidden h-full">
          <img src="{{ asset('images/vezenje.jpg') }}" class="w-full h-full object-cover">
          <div
            class="absolute inset-0 bg-linear-to-t from-black/70 via-black/30 to-transparent flex flex-col justify-end p-4 text-white">
            <h3 class="text-lg font-bold">Везење</h3>
            <p class="text-sm mt-1">Везот ги подобрува креативноста, фокусот и фините моторни вештини </p>
            <a href="#" class="underline mt-2 text-sm">Прочитај повеќе</a>
          </div>
        </div>
        <div class="relative rounded-xl overflow-hidden h-full">
          <img src="{{ asset('images/hammer.webp') }}" class="w-full h-full object-cover">
          <div
            class="absolute inset-0 bg-linear-to-t from-black/70 via-black/30 to-transparent flex flex-col justify-end p-4 text-white">
            <h3 class="text-lg font-bold">Шиење</h3>
            <p class="text-sm mt-1">Активности за шиење каде што учесниците учат безбедно да спојуваат и обликуваат
              дрво.</p>
            <a href="#" class="underline mt-2 text-sm">Прочитај повеќе</a>
          </div>
        </div>
      </div>
      <div class="grid gap-6 overflow-hidden">
        <div class="relative rounded-xl overflow-hidden h-full">
          <img src="{{ asset('images/carving.webp') }}" class="w-full h-full object-cover">
          <div
            class="absolute inset-0 bg-linear-to-t from-black/70 via-black/30 to-transparent flex flex-col justify-end p-4 text-white">
            <h3 class="text-lg font-bold">Цртање</h3>
            <p class="text-sm mt-1">Активностите за цртање за поттикнување на креативноста, самоизразувањето и
              менталната концентрација</p>
            <a href="#" class="underline mt-2 text-sm">Прочитај повеќе</a>
          </div>
        </div>
        <div class="relative rounded-xl overflow-hidden h-full">
          <img src="{{ asset('images/electrical.webp') }}" class="w-full h-full object-cover">
          <div
            class="absolute inset-0 bg-linear-to-t from-black/70 via-black/30 to-transparent flex flex-col justify-end p-4 text-white">
            <h3 class="text-lg font-bold">Сликање</h3>
            <p class="text-sm mt-1">Создавање уметнички дела преку сликање за подобрување на креативноста.</p>
            <a href="#" class="underline mt-2 text-sm">Прочитај повеќе</a>
          </div>
        </div>

      </div>
      <div class="md:col-span-2 relative rounded-xl overflow-hidden">
        <img src="{{ asset('images/sport.jpg') }}" class="w-full h-full object-cover">
        <div class="absolute  bottom-0 p-3 w-full bg-black/30  text-white">
          <h3 class="text-xl font-bold text-white underline ">Спорт</h3>
          <p class="pt-2">Физички вежби за градење сила, кондиција и целокупна благосостојба.</p>
          <a href="#" class="hover:text-gray-200 underline pt-2">Прочитај повеќе</a>
        </div>
      </div>
    </div>
  </section>
  <footer class="bg-blue-700 text-white py-12 px-8 font-sans rounded-t-[3rem] lg:rounded-none relative -mt-6 lg:mt-0">
    <div class="absolute -top-6 left-1/2 transform -translate-x-1/2 lg:hidden">
      <button class="bg-blue-900 hover:bg-blue-950 text-white p-3 rounded-full shadow-xl transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
        </svg>
      </button>
    </div>
    <div
      class="max-w-7xl mx-auto flex flex-col lg:flex-row justify-between items-center lg:items-start gap-8 lg:gap-10 text-sm text-center lg:text-left">
      <div class="shrink-0 mb-4 lg:mb-0">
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
          class="lg:hidden mt-6 bg-blue-950 hover:bg-blue-900 text-white px-8 py-3 rounded-lg text-sm font-semibold tracking-wide shadow-md transition-colors">Закажи
          посета</button>
      </div>
      <div class="hidden lg:block shrink-0 mt-4 lg:mt-0">
        <button
          class="bg-blue-950 hover:bg-blue-900 text-white px-6 py-2.5 rounded text-sm font-semibold tracking-wide transition-colors duration-200 shadow-md">Закажи
          посета</button>
      </div>
    </div>
  </footer>
</body>

</html>
