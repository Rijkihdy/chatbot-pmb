{{-- resources/views/components/guest-layout.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>PMB Fakultas Teknik Unsur</title>

    <!-- Favicon -->
    <link rel="icon" type="image/jpg" href="{{ asset('images/logo-ft.png') }}" />

  <!-- Fonts & Scripts (Tailwind/Vite) -->
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-100 antialiased bg-blue-800">

  {{-- Container Utama: dua kolom (stack di mobile) --}}
  <div class="min-h-screen flex flex-col md:flex-row">

    {{-- ================================
         Bagian Kiri: Judul + Logo
         ================================ --}}
    <div class="md:w-1/2 w-full bg-blue-800 flex flex-col justify-center items-center px-6 py-12">
      <h1 class="text-white text-4xl font-bold mb-6 text-center">
        PMB FAKULTAS TEKNIK UNSUR
      </h1>
      <img 
        src="{{ asset('images/logo-ft.png') }}" 
        alt="Logo Chatbot Guide" 
        class="w-32 h-auto rounded-full border-4 border-blue-400"
      />
      <p class="mt-6 text-white text-lg text-center max-w-xs">
        Layanan konsultasi Pendaftaran Mahasiswa Baru (PMB)
      Fakultas Teknik Universitas Suryakancana Cianjur berbasis chatbot.
      </p>
    </div>

    {{-- ======================================
         Bagian Kanan: Card Form (Login/Reg)
         ====================================== --}}
    <div class="md:w-1/2 w-full flex items-center justify-center px-6 py-12">
      {{-- Card putih solid --}}
      <div class="w-full max-w-md
                  bg-white 
                  shadow-2xl overflow-hidden rounded-2xl
                  px-6 py-8">
        {{ $slot }}
      </div>
    </div>

  </div>
</body>
</html>
