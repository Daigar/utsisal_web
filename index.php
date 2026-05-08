<?php
// Di sini nantinya Anda bisa menambahkan koneksi database PHP (XAMPP)
// $conn = new mysqli("localhost", "root", "", "db_katalog_buku");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IsalLibrary - Katalog Buku Modern</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome untuk Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Animasi Modal */
        .modal-enter { opacity: 0; transform: scale(0.95); }
        .modal-enter-active { opacity: 1; transform: scale(1); transition: all 0.2s ease-out; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen">

    <!-- Navbar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-10 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                
                <!-- Logo -->
                <div class="flex items-center gap-2 text-indigo-600">
                    <i class="fa-solid fa-book-open-reader text-3xl"></i>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">Pustaka<span class="text-indigo-600">Hub</span></h1>
                </div>

                <!-- Search Bar -->
                <div class="relative w-full md:w-96">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fa-solid fa-search text-slate-400"></i>
                    </div>
                    <input
                        type="text"
                        id="searchInput"
                        placeholder="Cari judul, penulis, atau genre..."
                        class="block w-full pl-10 pr-3 py-2 border border-slate-300 rounded-full leading-5 bg-slate-50 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition-colors duration-200"
                    >
                </div>

                <!-- Add Button -->
                <button
                    onclick="openModal()"
                    class="w-full md:w-auto flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-full font-medium transition-colors shadow-sm shadow-indigo-200"
                >
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Buku</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Section Header -->
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-bookmark text-indigo-500"></i>
                Koleksi Buku (<span id="bookCount">0</span>)
            </h2>
        </div>

        <!-- Empty State (Hidden by default) -->
        <div id="emptyState" class="hidden text-center py-20 bg-white rounded-2xl border border-slate-200 border-dashed">
            <i class="fa-solid fa-book-open text-5xl text-slate-300 mb-4"></i>
            <h3 class="text-lg font-medium text-slate-900">Buku tidak ditemukan</h3>
            <p class="text-slate-500 mt-1">Coba gunakan kata kunci lain atau tambah buku baru.</p>
        </div>

        <!-- Book Grid -->
        <div id="bookGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <!-- Data buku akan dirender di sini oleh JavaScript -->
        </div>
    </main>

    <!-- Modal Tambah/Edit -->
    <div id="formModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeModal()"></div>
        
        <!-- Modal Content -->
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md relative z-10 overflow-hidden modal-enter" id="modalContent">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <h3 class="text-lg font-bold text-slate-800" id="modalTitle">Tambah Buku Baru</h3>
                <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 transition-colors p-1 rounded-full hover:bg-slate-100">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            
            <form id="bookForm" onsubmit="handleSubmit(event)" class="p-6 space-y-4">
                <input type="hidden" id="bookId">
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Judul Buku</label>
                    <input type="text" id="title" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all" placeholder="Masukkan judul buku">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Penulis</label>
                    <input type="text" id="author" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all" placeholder="Nama penulis">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Genre</label>
                        <select id="genre" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all bg-white">
                            <option value="" disabled selected>Pilih Genre</option>
                            <option value="Fiksi">Fiksi</option>
                            <option value="Non-Fiksi">Non-Fiksi</option>
                            <option value="Sains & Teknologi">Sains & Teknologi</option>
                            <option value="Sastra">Sastra</option>
                            <option value="Pengembangan Diri">Pengembangan Diri</option>
                            <option value="Bisnis">Bisnis</option>
                            <option value="Sejarah">Sejarah</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tahun Terbit</label>
                        <input type="number" id="year" required class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all" placeholder="Contoh: 2024">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">URL Gambar Sampul (Opsional)</label>
                    <input type="url" id="cover" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all" placeholder="https://contoh.com/gambar.jpg">
                </div>

                <div class="pt-4 mt-6 flex justify-end gap-3 border-t border-slate-100">
                    <button type="button" onclick="closeModal()" class="px-5 py-2 text-slate-600 font-medium hover:bg-slate-100 rounded-lg transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition-colors shadow-sm shadow-indigo-200">
                        Simpan Buku
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JavaScript Native -->
    <script>
        // Simulasi Data Awal (Ganti dengan Fetch API ke file PHP nanti)
        let books = [
            { id: 1, title: 'Laskar Pelangi', author: 'Andrea Hirata', genre: 'Fiksi', year: '2005', cover: 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&q=80&w=400' },
            { id: 2, title: 'Belajar React Modern', author: 'Budi Santoso', genre: 'Teknologi', year: '2023', cover: 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&q=80&w=400' },
            { id: 3, title: 'Filosofi Teras', author: 'Henry Manampiring', genre: 'Pengembangan Diri', year: '2018', cover: 'https://images.unsplash.com/photo-1589829085413-56de8ae18c73?auto=format&fit=crop&q=80&w=400' },
            { id: 4, title: 'Bumi Manusia', author: 'Pramoedya Ananta Toer', genre: 'Sastra', year: '1980', cover: 'https://images.unsplash.com/photo-1476275466078-4007374efac4?auto=format&fit=crop&q=80&w=400' }
        ];

        const bookGrid = document.getElementById('bookGrid');
        const emptyState = document.getElementById('emptyState');
        const bookCount = document.getElementById('bookCount');
        const searchInput = document.getElementById('searchInput');
        
        // Modal Elements
        const modal = document.getElementById('formModal');
        const modalContent = document.getElementById('modalContent');
        const bookForm = document.getElementById('bookForm');
        const modalTitle = document.getElementById('modalTitle');

        // Fungsi Render Buku
        function renderBooks(data) {
            bookGrid.innerHTML = '';
            bookCount.innerText = data.length;

            if (data.length === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
                data.forEach(book => {
                    const fallbackImg = 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?auto=format&fit=crop&q=80&w=400';
                    const coverImg = book.cover || fallbackImg;

                    const card = document.createElement('div');
                    card.className = "bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group flex flex-col";
                    card.innerHTML = `
                        <div class="relative aspect-[3/4] overflow-hidden bg-slate-100">
                            <img src="${coverImg}" alt="${book.title}" onerror="this.src='${fallbackImg}'" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"/>
                            
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-3 backdrop-blur-[2px]">
                                <button onclick="openModal(${book.id})" class="p-3 bg-white/90 text-indigo-600 rounded-full hover:bg-white hover:scale-110 transition-all shadow-lg" title="Edit Buku">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <button onclick="deleteBook(${book.id})" class="p-3 bg-white/90 text-rose-600 rounded-full hover:bg-white hover:scale-110 transition-all shadow-lg" title="Hapus Buku">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                            
                            <div class="absolute top-3 right-3">
                                <span class="px-3 py-1 bg-white/90 backdrop-blur-sm text-xs font-semibold text-slate-700 rounded-full shadow-sm">
                                    ${book.genre}
                                </span>
                            </div>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <h3 class="font-bold text-lg text-slate-900 line-clamp-1 mb-1">${book.title}</h3>
                            <p class="text-slate-500 text-sm mb-3">${book.author}</p>
                            <div class="mt-auto flex items-center justify-between text-sm">
                                <span class="text-slate-400 font-medium">${book.year}</span>
                            </div>
                        </div>
                    `;
                    bookGrid.appendChild(card);
                });
            }
        }

        // Pencarian
        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase();
            const filtered = books.filter(book => 
                book.title.toLowerCase().includes(query) || 
                book.author.toLowerCase().includes(query) || 
                book.genre.toLowerCase().includes(query)
            );
            renderBooks(filtered);
        });

        // Manajemen Modal
        function openModal(id = null) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            // Trigger animasi
            setTimeout(() => {
                modalContent.classList.add('modal-enter-active');
                modalContent.classList.remove('modal-enter');
            }, 10);

            if (id) {
                // Mode Edit
                const book = books.find(b => b.id === id);
                modalTitle.innerText = "Edit Data Buku";
                document.getElementById('bookId').value = book.id;
                document.getElementById('title').value = book.title;
                document.getElementById('author').value = book.author;
                document.getElementById('genre').value = book.genre;
                document.getElementById('year').value = book.year;
                document.getElementById('cover').value = book.cover;
            } else {
                // Mode Tambah
                modalTitle.innerText = "Tambah Buku Baru";
                bookForm.reset();
                document.getElementById('bookId').value = '';
            }
        }

        function closeModal() {
            modalContent.classList.remove('modal-enter-active');
            modalContent.classList.add('modal-enter');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 200);
        }

        // Handler Submit Form (Tambah / Edit)
        function handleSubmit(e) {
            e.preventDefault();
            
            const id = document.getElementById('bookId').value;
            const newBook = {
                id: id ? parseInt(id) : Date.now(),
                title: document.getElementById('title').value,
                author: document.getElementById('author').value,
                genre: document.getElementById('genre').value,
                year: document.getElementById('year').value,
                cover: document.getElementById('cover').value
            };

            if (id) {
                // Update
                const index = books.findIndex(b => b.id === parseInt(id));
                books[index] = newBook;
            } else {
                // Insert
                books.unshift(newBook);
            }

            // Refresh tampilan & reset
            searchInput.value = '';
            renderBooks(books);
            closeModal();
        }

        // Handler Hapus
        function deleteBook(id) {
            if(confirm("Apakah Anda yakin ingin menghapus buku ini?")) {
                books = books.filter(b => b.id !== id);
                renderBooks(books);
            }
        }

        // Render awal
        renderBooks(books);
    </script>
</body>
</html>