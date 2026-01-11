<div class="bg-gray-50 min-h-screen py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-extrabold text-gray-900 sm:text-4xl font-display">
                Katalog Desain Premium
            </h1>
            <p class="mt-3 max-w-2xl mx-auto text-xl text-gray-500">
                Temukan aset digital berkualitas tinggi untuk kebutuhan kreatif Anda.
            </p>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Filter -->
            <div class="w-full lg:w-64 flex-shrink-0">
                <div class="bg-white p-6 rounded-lg shadow-soft sticky top-24">
                    <h3 class="font-bold text-gray-900 mb-4 text-lg">Filter Produk</h3>
                    
                    <form action="<?= BASEURL; ?>/product" method="GET" class="space-y-6">
                        <!-- Category Filter -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                            <select name="category" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary text-sm">
                                <option value="">Semua Kategori</option>
                                <?php foreach($data['categories'] as $cat): ?>
                                    <option value="<?= $cat->id; ?>" <?= (isset($data['filters']['category']) && $data['filters']['category'] == $cat->id) ? 'selected' : ''; ?>>
                                        <?= $cat->name; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Price Range -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Harga (Rp)</label>
                            <div class="flex gap-2 items-center">
                                <input type="number" name="min_price" placeholder="Min" value="<?= $data['filters']['min_price']; ?>" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary text-sm">
                                <span class="text-gray-400">-</span>
                                <input type="number" name="max_price" placeholder="Max" value="<?= $data['filters']['max_price']; ?>" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary text-sm">
                            </div>
                        </div>

                        <!-- Rating Filter -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Rating Minimal</label>
                            <select name="rating" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary text-sm">
                                <option value="">Semua Rating</option>
                                <option value="4" <?= (isset($data['filters']['rating']) && $data['filters']['rating'] == 4) ? 'selected' : ''; ?>>4 Bintang ke atas</option>
                                <option value="3" <?= (isset($data['filters']['rating']) && $data['filters']['rating'] == 3) ? 'selected' : ''; ?>>3 Bintang ke atas</option>
                            </select>
                        </div>

                        <!-- Sort By -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Urutkan</label>
                            <select name="sort" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary text-sm">
                                <option value="newest" <?= (isset($data['filters']['sort']) && $data['filters']['sort'] == 'newest') ? 'selected' : ''; ?>>Terbaru</option>
                                <option value="popular" <?= (isset($data['filters']['sort']) && $data['filters']['sort'] == 'popular') ? 'selected' : ''; ?>>Terpopuler</option>
                                <option value="rating" <?= (isset($data['filters']['sort']) && $data['filters']['sort'] == 'rating') ? 'selected' : ''; ?>>Rating Tertinggi</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full bg-primary text-white py-2 px-4 rounded-md hover:bg-primary-dark transition-colors text-sm font-bold">
                            Terapkan Filter
                        </button>
                        
                        <?php if(!empty(array_filter($data['filters']))): ?>
                            <a href="<?= BASEURL; ?>/product" class="block text-center text-xs text-gray-500 hover:text-red-500 mt-2">
                                Reset Filter
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="flex-1">
                <?php if(empty($data['products'])): ?>
                    <div class="bg-white rounded-lg shadow p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada produk ditemukan</h3>
                        <p class="mt-1 text-sm text-gray-500">Coba sesuaikan filter pencarian Anda.</p>
                    </div>
                <?php else: ?>
                    <div class="grid gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
                        <?php foreach($data['products'] as $product): ?>
                        <div class="group flex flex-col rounded-lg shadow-sm hover:shadow-hover overflow-hidden bg-white transition-shadow duration-300 border border-gray-100">
                            <div class="relative flex-shrink-0 h-48 overflow-hidden">
                                <img class="h-full w-full object-cover transform group-hover:scale-105 transition-transform duration-500" src="<?= $product->image_url ? BASEURL . '/uploads/' . $product->image_url : 'https://via.placeholder.com/400x300?text=No+Image'; ?>" alt="<?= $product->title; ?>">
                                <?php if($product->is_free): ?>
                                    <span class="absolute top-2 right-2 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded">GRATIS</span>
                                <?php endif; ?>
                            </div>
                            <div class="flex-1 p-5 flex flex-col justify-between">
                                <div>
                                    <div class="flex justify-between items-start">
                                        <p class="text-xs font-medium text-primary uppercase tracking-wide">
                                            <?= $product->category_name; ?>
                                        </p>
                                        <?php if(isset($product->avg_rating) && $product->avg_rating > 0): ?>
                                            <div class="flex items-center">
                                                <svg class="w-3 h-3 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                <span class="text-xs text-gray-500 ml-1"><?= number_format($product->avg_rating, 1); ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <a href="<?= BASEURL; ?>/product/detail/<?= $product->id; ?>" class="block mt-2 group-hover:text-primary transition-colors">
                                        <h3 class="text-lg font-bold text-gray-900 line-clamp-1">
                                            <?= $product->title; ?>
                                        </h3>
                                        <p class="mt-2 text-sm text-gray-500 line-clamp-2">
                                            <?= $product->description; ?>
                                        </p>
                                    </a>
                                </div>
                                <div class="mt-4 flex items-center justify-between border-t border-gray-100 pt-4">
                                    <p class="text-lg font-bold text-gray-900">
                                        <?= $product->is_free ? 'GRATIS' : 'Rp ' . number_format($product->price, 0, ',', '.'); ?>
                                    </p>
                                    <a href="<?= BASEURL; ?>/product/detail/<?= $product->id; ?>" class="text-sm font-medium text-primary hover:text-primary-dark">
                                        Lihat Detail &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
