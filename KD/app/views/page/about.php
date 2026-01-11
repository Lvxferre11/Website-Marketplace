<div class="bg-white">
    <!-- Hero Section -->
    <div class="relative bg-secondary text-white py-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto text-center">
            <h1 class="text-4xl font-extrabold font-display sm:text-5xl">Tentang King Desain</h1>
            <p class="mt-4 text-xl text-gray-300 max-w-3xl mx-auto">
                Platform aset digital premium terdepan yang memberdayakan kreativitas Anda.
            </p>
        </div>
    </div>

    <!-- History & Mission -->
    <div class="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 font-display mb-6">Perjalanan Kami</h2>
                <div class="prose text-gray-500">
                    <p class="mb-4">
                        Didirikan pada tahun 2024, King Desain bermula dari sebuah studio desain kecil dengan mimpi besar: 
                        membuat aset desain berkualitas tinggi dapat diakses oleh semua orang, mulai dari freelancer hingga korporasi besar.
                    </p>
                    <p>
                        Dalam waktu singkat, kami telah berkembang menjadi marketplace terpercaya yang menghubungkan ratusan desainer berbakat 
                        dengan ribuan pelanggan di seluruh Indonesia. Kami percaya bahwa desain yang baik adalah kunci kesuksesan bisnis di era digital.
                    </p>
                </div>
            </div>
            <div class="bg-gray-50 p-8 rounded-xl border border-gray-100">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Visi & Misi</h3>
                <ul class="space-y-4">
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-primary mt-1 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-gray-600">Menjadi platform aset digital #1 di Indonesia.</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-primary mt-1 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-gray-600">Memberdayakan desainer lokal untuk berkarya dan berpenghasilan.</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-primary mt-1 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-gray-600">Menyediakan layanan pelanggan bintang 5 yang responsif dan solutif.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="bg-primary py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-4xl font-bold text-white mb-2">10K+</div>
                    <div class="text-white/80">Produk Terjual</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-white mb-2">500+</div>
                    <div class="text-white/80">Desainer Aktif</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-white mb-2">50+</div>
                    <div class="text-white/80">Kategori Aset</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-white mb-2">4.9</div>
                    <div class="text-white/80">Rating Rata-rata</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Team -->
    <div class="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <h2 class="text-3xl font-bold text-center text-gray-900 font-display mb-12">Tim Kami</h2>
        
        <?php if(empty($data['team'])): ?>
            <p class="text-center text-gray-500">Data tim belum tersedia.</p>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach($data['team'] as $member): ?>
                <div class="bg-white rounded-lg overflow-hidden shadow-soft hover:shadow-hover transition-all text-center group">
                    <div class="relative h-64 overflow-hidden">
                        <img class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500" 
                             src="<?= $member->photo_url ? BASEURL . '/uploads/team/' . $member->photo_url : 'https://via.placeholder.com/400x400?text=' . urlencode($member->name); ?>" 
                             alt="<?= $member->name; ?>">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900"><?= $member->name; ?></h3>
                        <p class="text-primary font-medium mb-4"><?= $member->position; ?></p>
                        <p class="text-gray-500 text-sm"><?= $member->bio; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
