<x-layouts.app title="Home">

    <!-- Hero Section -->
    <section class="bg-blue-600 text-white py-32 text-center px-4">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-5xl font-extrabold mb-6 leading-tight">
                Exporter of Premium Shrimp
            </h1>

            <p class="text-xl text-blue-100 mb-10">
                PT. COUNTENG PAES adalah perusahaan eksportir bahan laut dengan fokus utama pada udang berkualitas tinggi.
            </p>

            <a href="{{ route('products') }}" 
                class="inline-block bg-white text-blue-700 font-semibold px-8 py-4 rounded-xl
                shadow-[0_6px_0_0_rgba(0,0,0,0.2)] 
                transition duration-300 transform
                border border-transparent
                hover:shadow-[0_2px_0_0_rgba(0,0,0,0.2)]
                hover:translate-y-1
                hover:bg-blue-600 hover:text-white
                hover:border hover:border-white-600">
                Lihat Produk
            </a>
        </div>
    </section>

    <!-- About Snapshot -->
    <section class="py-20 bg-gray-50 px-4">
        <div class="max-w-5xl mx-auto text-center">
            <h2 class="text-3xl font-bold mb-6">Tentang Perusahaan</h2>

            <p class="max-w-3xl mx-auto text-gray-700 leading-relaxed">
                COUNTENG PAES memiliki dua lokasi operasional: Lamongan untuk pengolahan dan Surabaya untuk dekat dengan sumber bahan laut.
                Kami menekankan kualitas, higienis, dan pengiriman tepat waktu untuk pelanggan internasional.
            </p>
            <a href="{{ route('about') }}" 
                class="mt-8 inline-block 
                    bg-blue-600 text-white 
                    px-6 py-3 rounded-lg shadow 
                    transition duration-300 transform
                    border border-transparent
                    hover:bg-white hover:text-blue-600 
                    hover:scale-95 hover:shadow-2xl hover:-translate-y-0.5
                    hover:border hover:border-blue-600">
                Selengkapnya
            </a>
        </div>
    </section>

    <!-- Products Snapshot -->
    <section class="py-20 px-4">
        <div class="max-w-5xl mx-auto text-center">
            <h2 class="text-3xl font-bold mb-6">Produk Unggulan</h2>

            <p class="max-w-2xl mx-auto text-gray-700 mb-8">
                Fokus utama pada ekspor udang berkualitas tinggi dan ikan laut sebagai produk pendukung.
            </p>

<a href="{{ route('processing') }}"
   class="inline-block bg-transparent font-bold text-green-600 px-6 py-3 rounded-lg shadow 
          border border-green-700 border-transparent transition duration-300
          hover:bg-green-600 hover:text-white">
    our process
</a>


        </div>
    </section>
</x-layouts.app>
