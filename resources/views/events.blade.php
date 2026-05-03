<!DOCTYPE html>
<html lang="id">
<head>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>All Events - Avento Event Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Navbar Putih Bersih seperti di Home */
        .fixed-nav {
            position: fixed;
            top: 0; left: 0; right: 0;
            background: white;
            z-index: 100;
            height: 80px;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
        }

        .logo-container {
            position: absolute;
            top: 50%; 
            transform: translateY(-50%);
            left: 30px;
            z-index: 110;
        }

        .logo-img {
            height: 65px;
            width: auto;
            display: block;
        }

        /* Style untuk Garis Bawah (Underline) */
        .nav-link {
            position: relative;
            transition: color 0.3s;
        }

        /* Garis bawah untuk menu yang aktif */
        .nav-active {
            color: #4f46e5; /* Warna indigo */
        }

        .nav-active::after {
            content: "";
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: #4f46e5;
            border-radius: 2px;
        }

        .modal-pendaftaran {
            display: none;
            position: fixed;
            z-index: 200;
            left: 0; top: 0;
            width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.6);
            backdrop-filter: blur(5px);
        }
    </style>
</head>
<body class="bg-gray-50 font-sans m-0 p-0">

    <nav class="fixed-nav px-12">
        <div class="logo-container">
            <a href="/">
                <img src="{{ asset('assets/img/aventologo.png') }}" alt="Avento" class="logo-img">
            </a>
        </div>

        <div class="ml-auto hidden md:flex gap-8 items-center font-bold text-slate-700">
            <a href="/" class="nav-link hover:text-indigo-600 transition">Home</a>
            <a href="/#tentang-kami" class="nav-link hover:text-indigo-600 transition">About</a>
            <a href="/#kontak" class="nav-link hover:text-indigo-600 transition">Contact</a>
            <a href="{{ route('events.all') }}" class="nav-link nav-active">Events</a>
            <a href="{{ route('admin.index') }}" class="bg-[#3B5D8C] text-white px-8 py-2.5 rounded-xl hover:bg-blue-900 transition shadow-lg ml-4">
                Admin
            </a>
        </div>
    </nav>

    <header class="bg-[#083575] text-white mt-[80px] py-5 text-center">
        <h1 class="text-5xl font-extrabold mb-2">Semua Koleksi Event</h1>
        <p class="text-lg opacity-80">Jelajahi semua event seru dari Avento</p>
    </header>

    <main class="max-w-7xl mx-auto py-12 px-4">
        <div class="flex flex-wrap justify-center gap-3 mb-12">
    <a href="{{ route('events.all') }}" 
       class="px-6 py-2 rounded-full font-bold {{ !request('category') ? 'bg-[#083575] text-white' : 'bg-white text-[#083575] border' }}">
       Semua
    </a>

    <a href="{{ route('events.all', ['category' => 'Lomba']) }}" 
       class="px-6 py-2 rounded-full font-bold {{ request('category') == 'Lomba' ? 'bg-[#083575] text-white' : 'bg-white text-[#083575] border' }}">
       Lomba
    </a>

    <a href="{{ route('events.all', ['category' => 'Seminar']) }}" 
       class="px-6 py-2 rounded-full font-bold {{ request('category') == 'Seminar' ? 'bg-[#083575] text-white' : 'bg-white text-[#083575] border' }}">
       Seminar
    </a>
</div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($events as $e)
            <div data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}" class="relative bg-white rounded-[2.5rem] p-4 shadow-xl border border-gray-100 group transition-all duration-300 {{ $e->status == 'active' ? 'hover:-translate-y-2 hover:shadow-2xl' : '' }}">
                
                <div class="absolute top-6 right-6 z-20 shadow-md">
                    @if($e->status == 'inactive')
                        <span class="bg-gray-500 text-white px-4 py-1 rounded-full text-xs font-bold uppercase">Selesai</span>
                    @else
                        <span class="bg-green-500 text-white px-4 py-1 rounded-full text-xs font-bold uppercase">Buka</span>
                    @endif
                </div>

                <div class="rounded-[2rem] h-48 overflow-hidden bg-gray-200 {{ $e->status == 'inactive' ? 'grayscale opacity-50' : '' }}">
                    <img src="{{ asset('storage/'.$e->image) }}" class="w-full h-full object-cover">
                </div>

                <div class="p-4">
                    <h3 class="text-xl font-bold {{ $e->status == 'inactive' ? 'text-gray-400' : 'text-[#3B3B7A]' }}">{{ $e->title }}</h3>
                    
                    <p class="text-emerald-600 font-bold mt-1 text-sm">
                        <i class="fa-solid fa-tag mr-1"></i>
                        {{ $e->price == 0 ? 'Gratis' : 'Rp '.number_format($e->price,0,',','.') }}
                    </p>

                    <div class="text-gray-500 mt-2 text-[12px] leading-relaxed">
                        <p><i class="fa-solid fa-calendar-days text-blue-400"></i> {{ date('d M Y', strtotime($e->date)) }}</p>
                        <p><i class="fa-solid fa-clock text-blue-400"></i> {{ date('H:i', strtotime($e->time)) }} - Selesai</p>
                        <p><i class="fa-solid fa-location-dot text-blue-400"></i> {{ $e->location }}</p>    
                    </div>

                    @if($e->status == 'active')
                        <button onclick="bukaModal('{{ $e->title }}')" class="w-full mt-5 bg-[#083575] text-white py-3 rounded-2xl font-bold shadow-lg transform active:scale-95 transition">Daftar</button>
                    @else
                        <button disabled class="w-full mt-5 bg-gray-100 text-gray-400 py-3 rounded-2xl font-bold cursor-not-allowed">Sudah Berakhir</button>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-20 text-gray-400 italic text-xl">Belum ada event.</div>
            @endforelse
        </div>
    </main>

    <div id="modalDaftar" class="modal-pendaftaran">
        <div class="bg-white max-w-md mx-auto mt-20 p-8 rounded-[2rem] relative shadow-2xl">
            <button onclick="tutupModal()" class="absolute right-6 top-4 text-2xl text-gray-400 hover:text-gray-600">&times;</button>
            <h2 class="text-2xl font-bold text-[#3B3B7A] mb-2">Form Pendaftaran</h2>
            <p id="namaEvent" class="text-indigo-600 font-semibold mb-6"></p>

            <form id="formPendaftaran">
                @csrf
                <input type="hidden" name="event_name" id="inputEventName">
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Nama Lengkap</label>
                    <input type="text" name="nama" class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-indigo-500" required>
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Email</label>
                    <input type="email" name="email" class="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-indigo-500" required>
                </div>
                <button type="submit" id="btnKirim" class="w-full bg-[#3B5D8C] text-white py-4 rounded-xl font-bold shadow-lg hover:bg-blue-900 transition">Kirim Pendaftaran</button>
            </form>
        </div>
    </div>

    <script>
        function bukaModal(title) {
            document.getElementById('namaEvent').innerText = "Event: " + title;
            document.getElementById('inputEventName').value = title;
            document.getElementById('modalDaftar').style.display = 'block';
        }
        function tutupModal() {
            document.getElementById('modalDaftar').style.display = 'none';
        }
        window.onclick = function(e) {
            if (e.target == document.getElementById('modalDaftar')) tutupModal();
        }

        document.getElementById('formPendaftaran').onsubmit = function(e) {
            e.preventDefault();
            const btn = document.getElementById('btnKirim');
            const originalText = btn.innerText;
            btn.innerText = "Sedang Memproses...";
            btn.disabled = true;

            const formData = new FormData(this);

            fetch("{{ route('pendaftaran.store') }}", {
                method: "POST",
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("Pendaftaran Berhasil!");
                    tutupModal();
                    this.reset();
                } else {
                    alert("Gagal: " + (data.message || "Terjadi kesalahan"));
                }
            })
            .catch(error => {
                console.error(error);
                alert("Terjadi kesalahan koneksi atau CSRF Expired. Silakan refresh halaman.");
            })
            .finally(() => {
                btn.innerText = originalText;
                btn.disabled = false;
            });
        };
    </script>
    <footer id="kontak" class="bg-[#083575] text-white pt-3 pb-1 mt-12 scroll-mt-20">
    <div class="max-w-6xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-5 mb-10 items-start">
            <div class="md:col-span-4 flex flex-col">
                <img src="{{ asset('assets/img/aventologo.png') }}" alt="Avento" class="w-40 brightness-0 invert mb-3">
                <p class="text-blue-100 text-sm leading-relaxed pr-4">
                    Wadah terbaik untuk menemukan inspirasi, koneksi, dan pengalaman baru melalui berbagai event pilihan.
                </p>
            </div>
            <div class="md:col-span-2">
                <h4 class="text-lg font-bold mb-3 border-b-2 border-blue-400 inline-block">Menu Pintas</h4>
                <ul class="space-y-3 text-sm text-blue-100">
                    <li><a href="/" class="hover:text-white transition">› Beranda</a></li>
                    <li><a href="{{ route('events.all') }}" class="hover:text-white transition">› Semua Event</a></li>
                    <li><a href="/#tentang-kami" class="hover:text-white transition">› Tentang Kami</a></li>
                    <li><a href="/#kontak" class="nav-link hover:text-indigo-600 transition">› Hubungi Kami</a></li>
                </ul>
            </div>
            <div class="md:col-span-6 flex flex-row gap-8 items-start">
                <div class="flex flex-col">
                    <h4 class="text-lg font-bold mb-3 border-b-2 border-blue-400 inline-block">Kontak Kami</h4>
                    <div class="flex flex-col gap-4 text-sm text-blue-100">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-location-dot text-blue-400"></i> Bogor, West Java
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-envelope text-blue-400"></i> hello@avento.com
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-phone text-blue-400"></i> +62 812 3456 7890
                        </div>
                    </div>
                </div>
                <div class="flex flex-col">
                    <h4 class="text-lg font-bold mb-5 border-b-2 border-blue-400 inline-block self-start">Ikuti Kami</h4>
                    <div class="flex flex-wrap gap-3 max-w-[160px]"> 
                        <a href="#" class="w-10 h-10 bg-blue-800 rounded-xl flex items-center justify-center hover:bg-indigo-600 transition shadow-md">
                            <i class="fa-brands fa-instagram text-lg"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-blue-800 rounded-xl flex items-center justify-center hover:bg-indigo-600 transition shadow-md">
                            <i class="fa-brands fa-facebook-f text-lg"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-blue-800 rounded-xl flex items-center justify-center hover:bg-indigo-600 transition shadow-md">
                            <i class="fa-brands fa-x-twitter text-lg"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-blue-800 rounded-xl flex items-center justify-center hover:bg-indigo-600 transition shadow-md">
                            <i class="fa-brands fa-youtube text-lg"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-blue-800 rounded-xl flex items-center justify-center hover:bg-indigo-600 transition shadow-md">
                            <i class="fa-brands fa-tiktok text-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div> 
        <div class="border-t border-blue-800/50 pt-2 text-center text-blue-300 text-[12px] w-full">
            <p>&copy; 2026 Avento Event Center. All rights reserved.</p>
        </div>
    </div>
</footer>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 800, // Kecepatan animasi (ms)
    once: true,    // Animasi cuma jalan sekali pas di-scroll
  });
</script>
</body>
</html>