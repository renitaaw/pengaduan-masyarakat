<!doctype html> 
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $title ?? 'Pengaduan Masyarakat' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  {{-- Font Poppins --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
  <body class="{{ Request::is('login') ? 'overflow-hidden bg-transparent' : 'bg-lime-300/30' }} font-poppins text-gray-800 flex flex-col min-h-screen">


  

    {{-- Konten utama --}}
    </main><main class="flex-grow">
  @yield('container')
</main>


    {{-- Guide section jika ada --}}
    <section class="container mx-auto px-4">
      @yield('guide')
    </section>

    {{-- Footer --}}
  
      @yield('footer')
    </footer>

  </body>
</html>
