<!DOCTYPE html>
<html lang="id">
<head>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Avento Event Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .hero-gradient {
            background: linear-gradient(180deg, #083575 0%, #0e4f91 15%, #3a80c6 35%, #5fa2cc 60%, #D0EFFF 85%, #FFFFFF 100%);
            min-height: 80vh;
            display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; width: 100%;
        }
        .upcoming-section { 
            background-color: #ffffff; 
            padding-top: 50px; 
            padding-bottom: 80px; }

        body { 
            background-color: #ffffff; 
            margin: 0; }
        .fixed-nav { 
            position: fixed; 
            top: 0; 
            left: 0; 
            right: 0; 
            background: white; 
            z-index: 100; 
            height: 80px; 
            display: flex; 
            align-items: center; 
            box-shadow: 0 2px 15px rgba(0,0,0,0.1); }

        .logo-container { 
            position: absolute; 
            top: 50%; 
            transform: translateY(-50%); 
            left: 30px; 
            z-index: 110; }

        .logo-img { 
            height: 65px; 
            width: auto; 
            display: block; }

        .modal-pendaftaran { 
            display: none; 
            position: fixed; 
            z-index: 200; 
            left: 0; 
            top: 0; 
            width: 100%; 
            height: 100%; 
            background-color: rgba(0,0,0,0.6); 
            backdrop-filter: blur(5px); }

        .nav-link { 
            position: relative; }

        .nav-active { 
            color: #4f46e5 !important; }

        .nav-active::after { 
            content: ""; 
            position: absolute; 
            bottom: -5px; 
            left: 0; 
            width: 100%; 
            height: 2px; 
            background-color: #4f46e5; 
            border-radius: 2px; }

        html { 
            scroll-behavior: smooth; }

        #tentang-kami { 
            scroll-margin-top: 100px; }
    </style>
</head>
<body class="bg-gray-50 font-sans m-0 p-0">
    <nav class="fixed-nav px-12">
        <div class="logo-container">
            <img src="{{ asset('assets/img/aventologo.png') }}" alt="Avento" class="logo-img">
        </div>
        <div class="ml-auto hidden md:flex gap-8 items-center font-bold text-slate-700">
            <a href="/" class="nav-link nav-active">Home</a>
            <a href="#tentang-kami" id="link-about" class="nav-link hover:text-indigo-600 transition">About</a>
            <a href="/#kontak" class="nav-link hover:text-indigo-600 transition">Contact</a>
            <a href="{{ route('events.all') }}" class="nav-link hover:text-indigo-600 transition">Events</a>
            <a href="{{ route('admin.index') }}" class="bg-[#3B5D8C] text-white px-8 py-2.5 rounded-xl hover:bg-blue-900 transition shadow-lg ml-4">Admin</a>
        </div>
    </nav>

    <header class="hero-gradient text-white mt-[80px]">
        <div class="text-center px-4">
            <h1 class="text-6xl font-extrabold mb-4 drop-shadow-2xl">Selamat Datang di<br>Avento Event Center</h1>
            <p class="text-xl opacity-90 max-w-2xl mx-auto font-medium drop-shadow-lg">Jelajahi berbagai acara seru di dekatmu dan buat hari-harimu makin asyik!</p>
            <a href="{{ route('events.all') }}" class="mt-8 bg-gradient-to-r from-[#083575] to-[#3a80c6] text-white px-12 py-4 rounded-full font-bold text-lg shadow-[0_10px_25px_rgba(100,100,250,0.4)] hover:shadow-[0_15px_30px_rgba(100,100,250,0.6)] transition-all duration-300 transform hover:scale-105 active:scale-95 inline-block">See Events</a>
        </div>
    </header>

    <main class="max-w-6xl mx-auto -mt-16 px-4 pb-20 relative z-10">
    <h2 class="text-center text-4xl font-bold text-[#4A4A8E] mb-12 drop-shadow-sm" data-aos="fade-down">Upcoming Events</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @forelse($events as $index => $e)
            <div data-aos="fade-up" 
                 data-aos-delay="{{ ($index + 1) * 200 }}" 
                 class="bg-white rounded-[2.5rem] p-4 shadow-2xl border border-gray-100 transform transition hover:-translate-y-2">
                
                <div class="rounded-[2rem] h-48 overflow-hidden bg-gray-200">
                    <img src="{{ asset('storage/'.$e->image) }}" class="w-full h-full object-cover">
                </div>

                <div class="p-4">
                    <h3 class="text-2xl font-bold text-[#3B3B7A]">{{ $e->title }}</h3>
                    
                    <p class="text-emerald-600 font-bold mt-1">
                        <i class="fa-solid fa-tag mr-1"></i>
                        {{ $e->price == 0 ? 'Gratis' : 'Rp '.number_format($e->price,0,',','.') }}
                    </p>

                    <div class="text-gray-500 mt-3 text-sm">
                        <p><i class="fa-solid fa-calendar-days text-blue-400"></i> {{ date('d M Y', strtotime($e->date)) }} | {{ date('H:i', strtotime($e->time)) }} - Selesai</p>
                        <p><i class="fa-solid fa-location-dot text-blue-400"></i> {{ $e->location }}</p>
                    </div>
                    
                    <button onclick="bukaModal('{{ $e->title }}', {{ $e->price }})" class="w-full mt-5 bg-gradient-to-r from-[#083575] to-[#3a80c6] text-white py-3 rounded-2xl font-bold shadow-lg transform active:scale-95 transition">Daftar</button>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-20 text-gray-400 italic text-xl">Belum ada event.</div>
        @endforelse
    </div>
</main>

    <section id="tentang-kami" class="bg-white py-20 px-4">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center gap-12">
            <div class="md:w-1/2 relative">
                <div class="absolute -bottom-6 -left-6 w-64 h-64 bg-indigo-100 rounded-full -z-10 opacity-70"></div>
                <img src="https://images.unsplash.com/photo-1505373877841-8d25f7d46678?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="About Avento" class="rounded-[3rem] shadow-2xl w-full object-cover h-[400px]">
                <div class="absolute -top-4 -right-4 bg-white p-6 rounded-2xl shadow-xl flex items-center gap-4">
                    <div class="bg-indigo-600 p-3 rounded-xl text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-lg">30+ Event</p>
                        <p class="text-gray-500 text-sm">Telah Sukses Diselenggarakan</p>
                    </div>
                </div>
            </div>
            <div class="md:w-1/2">
                <span class="text-indigo-600 font-bold uppercase tracking-widest text-sm">Tentang Kami</span>
                <h2 class="text-4xl md:text-5xl font-extrabold text-[#083575] mt-4 mb-6 leading-tight">Avento: Wadah Kreativitas & Komunitas</h2>
                <p class="text-gray-600 text-lg leading-relaxed mb-6">Avento Event Center adalah platform terpercaya untuk menemukan dan mengikuti berbagai event menarik mulai dari kompetisi, workshop, seminar, hingga festival musik. Kami percaya bahwa setiap pertemuan membawa inspirasi baru.</p>
                <div class="space-y-4 mb-8">
                    <div class="flex items-center gap-4"><div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600">✓</div><p class="font-semibold text-gray-700">Pendaftaran Mudah & Cepat</p></div>
                    <div class="flex items-center gap-4"><div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600">✓</div><p class="font-semibold text-gray-700">Event Terkurasi & Berkualitas</p></div>
                    <div class="flex items-center gap-4"><div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600">✓</div><p class="font-semibold text-gray-700">Akses Informasi Terupdate</p></div>
                </div>
                <a href="#" class="inline-block bg-[#083575] text-white px-10 py-4 rounded-2xl font-bold shadow-lg hover:bg-blue-900 transition-all hover:px-12">Pelajari Selengkapnya</a>
            </div>
        </div>
    </section>

    <div id="modalDaftar" class="modal-pendaftaran">
        <div class="bg-white max-w-md mx-auto mt-10 p-8 rounded-[2rem] relative shadow-2xl overflow-y-auto max-h-[90vh]">
            <button onclick="tutupModal()" class="absolute right-6 top-4 text-2xl text-gray-400 hover:text-gray-600">&times;</button>
            <h2 class="text-2xl font-bold text-[#3B3B7A] mb-2">Form Pendaftaran</h2>
            <p id="namaEvent" class="text-indigo-600 font-semibold mb-6"></p>

            <form id="formPendaftaran" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="event_name" id="inputEventName">
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Nama Lengkap</label>
                    <input type="text" name="nama" id="inputNama" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 outline-none" placeholder="Masukkan nama kamu" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Email</label>
                    <input type="email" name="email" id="inputEmail" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 outline-none" placeholder="email@contoh.com" required>
                </div>

                <div id="wrapperBukti" class="mb-6 hidden p-4 bg-blue-50 rounded-2xl border border-blue-100">
                    <label class="block text-[#083575] font-bold mb-2 text-sm">Upload Bukti Pembayaran</label>
                    <p class="text-[10px] text-blue-600 mb-2 italic">*Kirim ke Rek Bank ABC: 12345678 a/n Avento</p>
                    <input type="file" name="bukti_pembayaran" id="inputBukti" class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700">
                </div>

                <button type="submit" id="btnKirim" class="w-full bg-[#3B5D8C] text-white py-4 rounded-xl font-bold shadow-lg hover:bg-blue-900 transition">Kirim Pendaftaran</button>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modalDaftar');
        const form = document.getElementById('formPendaftaran');
        const namaEventDisplay = document.getElementById('namaEvent');
        const inputEventName = document.getElementById('inputEventName');
        const wrapperBukti = document.getElementById('wrapperBukti');
        const inputBukti = document.getElementById('inputBukti');

        function bukaModal(title, price) {
            namaEventDisplay.innerText = "Event: " + title;
            inputEventName.value = title;
            
            if (price > 0) {
                wrapperBukti.classList.remove('hidden');
                inputBukti.required = true;
            } else {
                wrapperBukti.classList.add('hidden');
                inputBukti.required = false;
            }
            modal.style.display = 'block';
        }

        function tutupModal() { modal.style.display = 'none'; form.reset(); }
        window.onclick = function(event) { if (event.target == modal) tutupModal(); }

        form.onsubmit = async function(e) {
            e.preventDefault();
            const btn = document.getElementById('btnKirim');
            btn.innerText = "Sedang Memproses...";
            btn.disabled = true;
            const formData = new FormData(this);
            try {
                const response = await fetch("{{ route('daftar.store') }}", {
                    method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const result = await response.json();
                if(response.ok) {
                    alert("Berhasil! " + result.message);
                    tutupModal();
                } else {
                    alert("Gagal: " + (result.message || "Terjadi kesalahan."));
                }
            } catch (error) {
                alert("Koneksi gagal.");
            } finally {
                btn.innerText = "Kirim Pendaftaran";
                btn.disabled = false;
            }
        }
    </script>

    <footer id="kontak" class="bg-[#192159] text-white pt-3 pb-1 mt-12 scroll-mt-20">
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
    duration: 1000,     // Kecepatan geraknya (1 detik)
    once: true,         // Cuma sekali pas discroll
    easing: 'ease-out-back', // Ada efek sedikit "mantul" pas berhenti, biar makin kelihatan gerak
  });
</script>
</body>
</html>