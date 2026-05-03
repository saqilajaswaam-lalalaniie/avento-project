<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Avento</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        html { 
            scroll-behavior: smooth; }
        /* Style Modal */
        .modal-custom { 
            display: none; 
            position: fixed; 
            z-index: 1000; 
            left: 0; 
            top: 0; 
            width: 100%; 
            height: 100%; 
            background: rgba(0,0,0,0.8); 
            backdrop-filter: blur(4px); 
            overflow-y: auto; }
    </style>
</head>
<body class="bg-gray-100 flex min-h-screen">
    @if(session('success'))
    <div id="success-alert" class="fixed top-5 right-5 bg-green-500 text-white px-6 py-3 rounded-lg shadow-xl z-[999] transition-opacity duration-500">
        {{ session('success') }}
    </div>
    @endif

    <div class="w-64 bg-[#192159] text-white p-6 shadow-2xl flex flex-col fixed h-full">
        <div class="mb-10">
            <img src="{{ asset('assets/img/aventologo.png') }}" alt="Logo" class="h-10 brightness-0 invert object-contain" onerror="this.style.display='none'">
            <h2 class="text-xl font-bold italic mt-2 text-[#457BDF]">Dashboard Admin</h2>
        </div>
        <nav class="space-y-4 font-medium flex-1">
            <a href="/" class="block p-3 rounded hover:bg-[#3F5F9A] transition text-sm">Website Utama</a>
            <a href="#section-event" class="block p-3 rounded hover:bg-[#3F5F9A] transition text-sm">Manajemen Event</a>
            <a href="#section-pendaftar" class="block p-3 rounded hover:bg-[#3F5F9A] transition text-sm">Lihat Pendaftar</a>
        </nav>
        <div class="pt-10 mt-10 border-t border-slate-700">
            <form action="{{ route('logout.admin') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 p-3 rounded bg-red-600/20 text-[#dc2626] hover:bg-[#dc2626] hover:text-white transition font-bold text-sm">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar (Logout)
                </button>
            </form>
        </div>
    </div>

    <div class="flex-1 ml-64 p-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-blue-500 flex items-center justify-between">
                <div><p class="text-sm text-gray-500 font-bold uppercase">Total Event</p><h3 class="text-3xl font-black text-slate-800">{{ $events->count() }}</h3></div>
                <i class="fa-solid fa-calendar-check text-blue-100 text-4xl"></i>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-indigo-500 flex items-center justify-between">
                <div><p class="text-sm text-gray-500 font-bold uppercase">Total Pendaftar</p><h3 class="text-3xl font-black text-slate-800">{{ $pendaftars->count() }}</h3></div>
                <i class="fa-solid fa-users text-indigo-100 text-4xl"></i>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-emerald-500 flex items-center justify-between">
                <div><p class="text-sm text-gray-500 font-bold uppercase">Event Aktif</p><h3 class="text-3xl font-black text-slate-800">{{ $events->where('status', 'active')->count() }}</h3></div>
                <i class="fa-solid fa-bolt text-emerald-100 text-4xl"></i>
            </div>
        </div>

        <div id="section-event" class="bg-white p-8 rounded-2xl shadow-md mb-10 border border-gray-100">
            <h1 class="text-2xl font-bold text-slate-800 mb-6 italic"><i class="fa-solid fa-plus-circle text-blue-500 mr-2"></i>Tambah Event Baru</h1>
            <form action="{{ route('event.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-2 gap-6">
                @csrf
                <div class="flex flex-col"><label class="text-sm font-semibold text-gray-600 mb-1">Nama Event</label><input type="text" name="title" required class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none text-sm"></div>
                <div class="flex flex-col"><label class="text-sm font-semibold text-gray-600 mb-1">Lokasi</label><input type="text" name="location" required class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none text-sm"></div>
                <div class="flex flex-col"><label class="text-sm font-semibold text-gray-600 mb-1">Tanggal</label><input type="date" name="date" required class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none text-sm"></div>
                <div class="flex flex-col"><label class="text-sm font-semibold text-gray-600 mb-1">Waktu</label><input type="time" name="time" required class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none text-sm"></div>
                <div class="col-span-2 md:col-span-1 flex flex-col"><label class="text-sm font-semibold text-gray-600 mb-1">Harga (Isi 0 jika Gratis)</label><input type="number" name="price" value="0" min="0" required class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-blue-400 outline-none text-sm"></div>
                <div class="col-span-2 md:col-span-1 flex flex-col"><label class="text-sm font-semibold text-gray-600 mb-1">Poster</label><input type="file" name="image" required class="text-xs"></div>
                <button class="col-span-2 bg-blue-600 text-white font-bold py-3 rounded-xl hover:bg-blue-700 transition shadow-lg">Simpan & Publikasikan</button>
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100 mb-10">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b">
                    <tr>
                        <th class="p-4 font-bold text-gray-600">Event</th>
                        <th class="p-4 font-bold text-gray-600 text-center">Status</th>
                        <th class="p-4 font-bold text-gray-600 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @foreach($events as $e)
                    <tr class="hover:bg-gray-50">
                        <td class="p-4">
                            <div class="flex items-center gap-4">
                                <img src="{{ asset('storage/'.$e->image) }}" class="w-16 h-10 object-cover rounded shadow-sm">
                                <span class="font-bold text-slate-800">{{ $e->title }}</span>
                            </div>
                        </td>
                        <td class="p-4 text-center">
                            <form action="{{ route('event.status', $e->id) }}" method="POST">@csrf
                                <button class="px-3 py-1 rounded-full text-[10px] font-black uppercase {{ $e->status == 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $e->status }} <i class="fa-solid fa-rotate ml-1"></i>
                                </button>
                            </form>
                        </td>
                        <td class="p-4 text-center">
                            <div class="flex justify-center gap-2">
                                <button onclick="openEditModal('{{ $e->id }}', '{{ $e->title }}', '{{ $e->location }}', '{{ $e->date }}', '{{ $e->time }}', '{{ $e->price }}')" class="bg-amber-100 text-amber-700 w-8 h-8 rounded-lg hover:bg-amber-200 transition"><i class="fa-solid fa-pen-to-square"></i></button>
                                
                                <form action="{{ route('event.destroy', $e->id) }}" method="POST" onsubmit="return confirm('Hapus event ini secara permanen?')">
                                    @csrf @method('DELETE')
                                    <button class="bg-red-100 text-red-600 w-8 h-8 rounded-lg hover:bg-red-600 hover:text-white transition"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div id="section-pendaftar" class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100 mt-10">
            <div class="p-6 bg-slate-800 text-white flex justify-between items-center"><h2 class="text-xl font-bold">List Pendaftar Event</h2></div>
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b">
                    <tr><th class="p-4 font-bold text-gray-600">Nama</th><th class="p-4 font-bold text-gray-600">Event</th><th class="p-4 font-bold text-gray-600 text-center">Bukti</th><th class="p-4 font-bold text-gray-600 text-center">Hapus</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($pendaftars as $p)
                    <tr>
                        <td class="p-4 font-bold">{{ $p->nama }}<br><span class="font-normal text-xs text-blue-500">{{ $p->email }}</span></td>
                        <td class="p-4"><span class="bg-gray-100 px-2 py-1 rounded text-xs">{{ $p->event_name ?? 'Umum' }}</span></td>
                        <td class="p-4 text-center">
                            @if($p->bukti_pembayaran)
                                <button onclick="openBuktiModal('{{ asset('storage/' . $p->bukti_pembayaran) }}')" class="text-emerald-600 font-bold hover:underline">Lihat Bukti</button>
                            @else <span class="text-gray-400 italic">Gratis</span> @endif
                        </td>
                        <td class="p-4 text-center">
                            <form action="{{ route('pendaftar.destroy', $p->id) }}" method="POST">@csrf @method('DELETE')<button class="text-red-400 hover:text-red-600"><i class="fa-solid fa-trash-can"></i></button></form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="p-10 text-center text-gray-400 italic">Belum ada pendaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="modalEdit" class="modal-custom">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden relative">
                <div class="p-6 bg-slate-800 text-white flex justify-between items-center">
                    <h3 class="font-bold">Edit Event</h3>
                    <button onclick="closeEditModal()" class="text-2xl">&times;</button>
                </div>
                <form id="formEdit" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 text-sm">
                    @csrf @method('PUT')
                    <div class="flex flex-col"><label class="font-bold text-gray-600">Nama Event</label><input type="text" id="edit_title" name="title" class="border p-2 rounded-lg outline-none focus:ring-2 focus:ring-blue-400"></div>
                    <div class="flex flex-col"><label class="font-bold text-gray-600">Lokasi</label><input type="text" id="edit_location" name="location" class="border p-2 rounded-lg outline-none focus:ring-2 focus:ring-blue-400"></div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex flex-col"><label class="font-bold text-gray-600">Tanggal</label><input type="date" id="edit_date" name="date" class="border p-2 rounded-lg"></div>
                        <div class="flex flex-col"><label class="font-bold text-gray-600">Waktu</label><input type="time" id="edit_time" name="time" class="border p-2 rounded-lg"></div>
                    </div>
                    <div class="flex flex-col"><label class="font-bold text-gray-600">Harga</label><input type="number" id="edit_price" name="price" class="border p-2 rounded-lg"></div>
                    <div class="flex flex-col"><label class="font-bold text-gray-600">Poster Baru (Kosongkan jika tidak diubah)</label><input type="file" name="image" class="text-xs"></div>
                    <div class="flex gap-3 pt-4">
                        <button type="button" onclick="closeEditModal()" class="flex-1 bg-gray-200 py-3 rounded-xl font-bold">Batal</button>
                        <button type="submit" class="flex-1 bg-blue-600 text-white py-3 rounded-xl font-bold">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modalBukti" class="modal-custom" onclick="closeBuktiModal()">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white p-2 rounded-2xl max-w-lg w-full relative" onclick="event.stopPropagation()">
                <button onclick="closeBuktiModal()" class="absolute -top-3 -right-3 bg-red-500 text-white w-8 h-8 rounded-full font-bold shadow-lg">X</button>
                <img id="imgBukti" src="" class="w-full h-auto rounded-xl max-h-[80vh] object-contain shadow-inner">
            </div>
        </div>
    </div>

    <script>
        // Logika Modal Edit
        function openEditModal(id, title, location, date, time, price) {
            const form = document.getElementById('formEdit');
            form.action = `/admin/event/${id}`; // Sesuaikan URL Route di Laravel kamu
            
            document.getElementById('edit_title').value = title;
            document.getElementById('edit_location').value = location;
            document.getElementById('edit_date').value = date;
            document.getElementById('edit_time').value = time;
            document.getElementById('edit_price').value = price;
            
            document.getElementById('modalEdit').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }
        function closeEditModal() {
            document.getElementById('modalEdit').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Logika Modal Bukti
        function openBuktiModal(src) {
            document.getElementById('imgBukti').src = src;
            document.getElementById('modalBukti').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }
        function closeBuktiModal() {
            document.getElementById('modalBukti').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Auto hide alert
        setTimeout(() => { 
            const alert = document.getElementById('success-alert');
            if(alert) alert.style.opacity = '0';
        }, 3000);
    </script>
</body>
</html>