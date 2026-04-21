<!-- <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <script src="https://unpkg.com/alpinejs" defer></script>
  <title>PMB Fakultas Teknik UNSUR</title>

  {{-- Favicon --}}
  <link rel="icon" type="image/png" href="{{ asset('images/logo-ft.png') }}" />

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <style>
    .hero-overlay {
      background: rgba(0, 0, 0, 0.45);
    }
    body {
      font-family: 'Montserrat', sans-serif;
    }
  </style>
</head>

<body class="bg-white text-gray-800 flex flex-col min-h-screen">

  {{-- HEADER --}}
  <header class="bg-gradient-to-r from-blue-800 to-blue-600 shadow-md">
    <div class="max-w-screen-lg mx-auto flex items-center justify-between px-6 py-4">
      <div class="flex items-center gap-3">
        <img src="{{ asset('images/logo-ft.png') }}" alt="Logo FT UNSUR" class="h-10 w-auto rounded-full border-2 border-blue-400" />
        <span class="font-semibold text-xl text-white tracking-wide">
          PMB FAKULTAS TEKNIK UNSUR
        </span>
      </div>

      {{-- Desktop Menu --}}
      <nav class="hidden md:flex gap-4">
        <a href="{{ route('register') }}"
           class="px-5 py-2 bg-yellow-400 text-blue-900 font-semibold rounded-lg shadow hover:bg-yellow-300 transition-all duration-200">
          Daftar Sekarang
        </a>
        <a href="{{ route('login') }}"
           class="px-5 py-2 border-2 border-yellow-300 text-yellow-300 font-semibold rounded-lg shadow hover:bg-yellow-300 hover:text-blue-900 transition-all duration-200">
          Login
        </a>
      </nav>

      {{-- Mobile Hamburger --}}
      <div class="md:hidden" x-data="{ openMobileMenu: false }">
        <button @click="openMobileMenu = !openMobileMenu" class="text-white focus:outline-none">
          <span class="material-icons">menu</span>
        </button>

        <div x-show="openMobileMenu" x-transition class="bg-blue-700 mt-2 rounded-md shadow-lg">
          <a href="{{ route('register') }}"
             class="block px-6 py-3 text-white font-semibold hover:bg-blue-800 transition-all">
            Daftar Sekarang
          </a>
          <a href="{{ route('login') }}"
             class="block px-6 py-3 text-white font-semibold hover:bg-blue-800 transition-all">
            Login
          </a>
        </div>
      </div>
    </div>
  </header>

  {{-- HERO SECTION --}}
  <main class="flex-1 relative">
    <div class="absolute inset-0">
      <img src="{{ asset('images/image.png') }}" 
           alt="Gedung Fakultas Teknik" 
           class="w-full h-full object-cover"/>
      <div class="absolute inset-0 hero-overlay"></div>
    </div>

    <div class="relative max-w-screen-lg mx-auto text-center px-6 py-20">
      <div class="mx-auto w-24 h-1 bg-yellow-400 mb-6 rounded-full"></div>

      <h1 class="text-4xl lg:text-5xl font-extrabold text-yellow-300 mb-2 leading-snug">
        Penerimaan Mahasiswa Baru
      </h1>
      <h2 class="text-3xl lg:text-5xl font-extrabold text-yellow-300 mb-6 leading-snug">
        Fakultas Teknik Universitas Suryakancana
      </h2>

      <p class="mx-auto max-w-2xl text-lg text-gray-200 italic">
        “Bergabunglah bersama kami untuk menjadi bagian dari generasi teknologi masa depan.”
      </p>

      <div class="mt-8 flex justify-center gap-4">
        <a href="https://pmb.unsur.ac.id/"
           class="px-6 py-3 bg-yellow-400 text-blue-900 font-semibold rounded-lg shadow-md hover:bg-yellow-300 transition-all duration-200">
          Info PMB
        </a>
        <a href="https://wa.me/6287711056064"
           class="px-6 py-3 border-2 border-yellow-300 text-yellow-300 font-semibold rounded-lg shadow-md hover:bg-yellow-300 hover:text-blue-900 transition-all duration-200">
          Hubungi Admin
        </a>
      </div>
    </div>
  </main>

  {{-- CHATBOT --}}
  <div x-data="{ open: false, showAlert: false }" class="fixed bottom-6 right-6 z-50 flex flex-col items-end gap-2">

    {{-- Bubble Sambutan --}}
    <div x-show="!open" x-transition x-cloak
      class="bg-white border border-gray-300 rounded-2xl p-4 shadow-xl text-sm max-w-xs relative">
      <div class="flex items-start gap-2">
        <span class="text-2xl">🤖</span>
        <div>
          <div class="font-semibold text-gray-900">Selamat Datang!</div>
          <div class="text-gray-700">Ada yang bisa dibantu mengenai PMB Teknik?</div>
        </div>
      </div>
      <div class="absolute -right-2 bottom-4 w-4 h-4 bg-white rotate-45 border-r border-b border-gray-300"></div>
    </div>

    {{-- Button Open Chat --}}
    <button
      x-show="!open"
      @click="open = true; $nextTick(() => { document.getElementById('questionInput').focus(); })"
      class="bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-full shadow-lg transition-all hover:scale-105"
      style="width: 56px; height: 56px;">
      <span class="material-icons">chat_bubble</span>
    </button>

    {{-- Chat Window --}}
    <div x-show="open" x-transition x-cloak
      class="w-80 bg-white rounded-xl shadow-2xl border border-gray-300 flex flex-col h-[420px] mt-2 overflow-hidden">

      {{-- Header --}}
      <div class="bg-blue-700 text-white px-4 py-2 flex justify-between items-center">
        <span class="material-icons">support_agent</span>
        <span class="font-semibold text-lg">PMB TECHBOT</span>
        <button @click="open = false" class="text-white"><span class="material-icons">close</span></button>
      </div>

      {{-- Chat Content --}}
      <div id="chatContent" class="flex-1 overflow-y-auto p-4 text-sm space-y-3 bg-gray-50">
        <div class="flex justify-start">
          <span class="mr-2 text-xl">🤖</span>
          <div class="bg-blue-100 text-blue-900 p-3 rounded-lg max-w-xs">
            Halo! Saya asisten PMB Fakultas Teknik UNSUR. Silakan tanyakan apa saja seputar pendaftaran!
          </div>
        </div>
      </div>

      {{-- Navigasi --}}
      <div x-data="{ show: false, showAlert: false }"
           class="px-4 pb-2 flex space-x-3 relative bg-gray-100">

        <button @click="show = true; setTimeout(() => show = false, 3000)"
                class="flex-1 py-2 bg-yellow-200 text-blue-900 rounded-lg border-2 border-yellow-300 text-sm font-medium hover:bg-yellow-300">
          Info Program Studi
        </button>

        <button @click="showAlert = true; setTimeout(() => showAlert = false, 3000)"
                class="flex-1 py-2 bg-yellow-200 text-blue-900 rounded-lg border-2 border-yellow-300 text-sm font-medium hover:bg-yellow-300">
          Jalur Pendaftaran
        </button>

        {{-- Alert --}}
        <div x-show="showAlert"
             class="absolute top-14 left-0 right-0 mx-auto w-full max-w-xs bg-blue-100 text-blue-900 border border-blue-400 px-4 py-2 rounded-md text-sm text-center shadow-md">
          Fitur dalam pengembangan.
        </div>

        <div x-show="show"
             class="absolute top-14 left-0 right-0 mx-auto w-full max-w-xs bg-blue-100 text-blue-900 border border-blue-400 px-4 py-2 rounded-md text-sm text-center shadow-md">
          Fitur belum tersedia.
        </div>
      </div>

      {{-- FORM INPUT --}}
      <form id="chatForm" class="px-4 pt-3 pb-4 bg-white" onsubmit="return false;">
        @csrf
        <div class="flex items-center space-x-2">
          <input type="text" id="questionInput" name="question"
            placeholder="Ketik pertanyaan Anda..."
            class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-600"
            required autocomplete="off" />
          <button type="submit" class="text-blue-600 hover:text-blue-800">
            <span class="material-icons">send</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  {{-- SCRIPT --}}
<script>
const chatForm = document.getElementById('chatForm');
const questionInput = document.getElementById('questionInput');
const chatContent = document.getElementById('chatContent');

chatForm.addEventListener('submit', async function (e) {
    e.preventDefault();
    const question = questionInput.value.trim();
    if (!question) return;

    // Tampilkan pesan user
    const userMsg = document.createElement('div');
    userMsg.className = 'flex justify-end';
    userMsg.innerHTML = `
        <div class="bg-blue-700 text-white p-3 rounded-lg max-w-xs break-words leading-snug">
            ${question}
        </div>
        <span class="ml-2 self-end text-xl">👤</span>
    `;
    chatContent.appendChild(userMsg);
    chatContent.scrollTop = chatContent.scrollHeight;

    questionInput.value = '';
    questionInput.focus();

    try {
        const response = await fetch("{{ url('/chatbot/query') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ question }),
        });

        const data = await response.json();

        // Tampilkan pesan bot
        const botMsg = document.createElement('div');
        botMsg.className = 'flex justify-start';
        botMsg.innerHTML = `
            <span class="mr-2 self-start text-xl">🤖</span>
            <div class="bg-gray-200 text-gray-900 dark:bg-gray-700 dark:text-gray-100 p-3 rounded-lg max-w-xs break-words leading-snug">
                ${data.answer || 'Maaf, saya tidak mengerti pertanyaan Anda.'}
            </div>
        `;
        chatContent.appendChild(botMsg);
        chatContent.scrollTop = chatContent.scrollHeight;

    } catch (error) {
        const errorMsg = document.createElement('div');
        errorMsg.className = 'flex justify-start';
        errorMsg.innerHTML = `
            <span class="mr-2 self-start text-xl">🤖</span>
            <div class="bg-red-100 text-red-700 p-3 rounded-lg max-w-xs break-words leading-snug">
                Terjadi kesalahan saat menghubungi server. Silakan coba lagi.
            </div>
        `;
        chatContent.appendChild(errorMsg);
        chatContent.scrollTop = chatContent.scrollHeight;
    }
});
</script>


</body>
</html> -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>PMB TechBot - Fakultas Teknik UNSUR</title>

    {{-- Font & Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="icon" type="image/jpg" href="{{ asset('images/logo-ft.png') }}" />

    {{-- Tailwind --}}
    @vite(['resources/css/app.css'])

    <style>
        body {
            font-family: 'Montserrat', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100 h-screen overflow-hidden">

<div class="h-screen flex flex-col">

    {{-- HEADER --}}
    <header class="bg-white border-b shadow-sm px-6 py-4 flex items-center justify-between">

        {{-- LEFT --}}
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo-ft.png') }}" class="h-9 w-9 rounded-full" alt="FT UNSUR">
            <div>
                <h1 class="text-lg font-semibold text-gray-800">
                    PMB TECHBOT
                </h1>
                <p class="text-sm text-gray-500">
                    Fakultas Teknik Universitas Suryakancana
                </p>
            </div>
        </div>

        {{-- RIGHT (LOGIN / REGISTER) --}}
        <div class="flex items-center gap-3">
            <a href="{{ route('login') }}"
               class="px-4 py-2 text-sm font-semibold border border-blue-600 text-blue-600 rounded-xl hover:bg-blue-50 transition">
                Login
            </a>
            <a href="{{ route('register') }}"
               class="px-4 py-2 text-sm font-semibold bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">
                Register
            </a>
        </div>

    </header>

    {{-- CHAT AREA --}}
    <main id="chatContent"
          class="flex-1 overflow-y-auto px-6 py-6 space-y-5">

        {{-- BOT GREETING --}}
        <div class="flex items-start gap-3 max-w-4xl">
            <div class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center">
                🤖
            </div>
            <div class="bg-white border rounded-2xl p-4 shadow-sm text-gray-800">
                Halo 👋 <br>
                Saya siap menemani dan membantu Anda menemukan informasi tentang Fakultas Teknik UNSUR. Mau tanya apa hari ini?
            </div>
        </div>

    </main>

    {{-- INPUT --}}
    <footer class="bg-white border-t px-6 py-4">
        <form id="chatForm" class="flex gap-3 items-center">
            @csrf

            <input
                type="text"
                id="questionInput"
                name="question"
                placeholder="Ketik pertanyaan Anda..."
                class="flex-1 border rounded-2xl px-5 py-3 focus:outline-none focus:ring-2 focus:ring-blue-600"
                autocomplete="off"
                required
            >

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-2xl transition">
                Kirim
            </button>
        </form>
    </footer>

</div>

{{-- SCRIPT --}}
<script>
const chatForm = document.getElementById('chatForm');
const questionInput = document.getElementById('questionInput');
const chatContent = document.getElementById('chatContent');

chatForm.addEventListener('submit', async function (e) {
    e.preventDefault();

    const question = questionInput.value.trim();
    if (!question) return;

    // USER MESSAGE
    const userMsg = document.createElement('div');
    userMsg.className = 'flex justify-end';
    userMsg.innerHTML = `
        <div class="max-w-4xl bg-blue-600 text-white p-4 rounded-2xl shadow-sm">
            ${question}
        </div>
    `;
    chatContent.appendChild(userMsg);
    chatContent.scrollTop = chatContent.scrollHeight;

    questionInput.value = '';

    // LOADING BOT
    const loadingMsg = document.createElement('div');
    loadingMsg.className = 'flex items-start gap-3 max-w-4xl';
    loadingMsg.innerHTML = `
        <div class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center">
            🤖
        </div>
        <div class="bg-white border p-4 rounded-2xl shadow-sm text-gray-500 italic">
            Mengetik...
        </div>
    `;
    chatContent.appendChild(loadingMsg);
    chatContent.scrollTop = chatContent.scrollHeight;

    try {
        const response = await fetch("{{ url('/chatbot/query') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ question }),
        });

        const data = await response.json();
        loadingMsg.remove();

        // BOT MESSAGE
        const botMsg = document.createElement('div');
        botMsg.className = 'flex items-start gap-3 max-w-4xl';
        botMsg.innerHTML = `
            <div class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center">
                🤖
            </div>
            <div class="bg-white border p-4 rounded-2xl shadow-sm text-gray-800">
                ${data.answer || 'Maaf, saya belum bisa menjawab pertanyaan tersebut.'}
            </div>
        `;
        chatContent.appendChild(botMsg);
        chatContent.scrollTop = chatContent.scrollHeight;

    } catch (error) {
        loadingMsg.remove();

        const errorMsg = document.createElement('div');
        errorMsg.className = 'flex items-start gap-3 max-w-4xl';
        errorMsg.innerHTML = `
            <div class="w-9 h-9 rounded-full bg-red-600 text-white flex items-center justify-center">!</div>
            <div class="bg-red-100 border border-red-300 p-4 rounded-2xl text-red-700">
                Terjadi kesalahan. Silakan coba lagi.
            </div>
        `;
        chatContent.appendChild(errorMsg);
        chatContent.scrollTop = chatContent.scrollHeight;
    }
});
</script>

</body>
</html>

