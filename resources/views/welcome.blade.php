<!DOCTYPE html>
<title>Peternakan Ayam Kampung</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">


    <!-- Navbar -->
    <nav class="bg-green-600 text-white">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold">Peternakan Ayam Kampung</h1>
            <div class="space-x-4">
                <a href="/" class="hover:underline">Home</a>
                <a href="/tentang" class="hover:underline">Tentang</a>
                <a href="/produk" class="hover:underline">Produk</a>
                <a href="/edukasi" class="hover:underline">Edukasi</a>
                <a href="/kontak" class="hover:underline">Kontak</a>
            </div>
        </div>
    </nav>


    <!-- Hero Section -->
    <section class="container mx-auto px-6 py-16 grid md:grid-cols-2 gap-8 items-center">
        <div>
            <h2 class="text-3xl font-bold mb-4">Peternakan Ayam Kampung Sehat & Edukatif</h2>
            <p class="text-gray-700 mb-6 leading-5">
                Kami menyediakan ayam kampung berkualitas sekaligus program edukasi
                kunjungan peternakan untuk pelajar dan masyarakat umum.
            </p>
            <a href="/edukasi" class="bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700">
                Daftar Edukasi
            </a>
        </div>
        <div class="flex justify-center">
            <img src="https://images.unsplash.com/photo-1589927986089-35812386b94c"
                alt="Ayam Kampung"
                class="rounded-lg shadow-lg w-md">
        </div>
    </section>


    <!-- Fitur -->
    <section class="bg-white py-16">
        <div class="container mx-auto px-6 grid md:grid-cols-3 gap-8 text-center">
            <div class="p-6 border rounded-lg">
                <h3 class="font-bold text-lg mb-2">Ayam Sehat</h3>
                <p class="text-gray-600">Dipelihara alami tanpa hormon berbahaya.</p>
            </div>
            <div class="p-6 border rounded-lg">
                <h3 class="font-bold text-lg mb-2">Produk Berkualitas</h3>
                <p class="text-gray-600">Telur & ayam kampung pilihan.</p>
            </div>
            <div class="p-6 border rounded-lg">
                <h3 class="font-bold text-lg mb-2">Edukasi Peternakan</h3>
                <p class="text-gray-600">Belajar langsung dari peternak.</p>
            </div>
        </div>
    </section>


    <!-- Footer -->
    <footer class="bg-green-600 text-white text-center py-4">
        &copy; {{ date('Y') }} Peternakan Ayam Kampung
    </footer>


</body>

</html>