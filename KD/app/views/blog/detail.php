<div class="bg-gray-50 min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Main Content -->
            <div class="flex-1">
                <article class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <img class="w-full h-96 object-cover" src="<?= $data['post']->image_url ? BASEURL . '/uploads/blog/' . $data['post']->image_url : 'https://via.placeholder.com/1200x600?text=' . urlencode($data['post']->title); ?>" alt="<?= $data['post']->title; ?>">
                    
                    <div class="p-8 md:p-12">
                        <div class="flex items-center text-sm text-gray-500 mb-6">
                            <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide mr-4"><?= $data['post']->category_name; ?></span>
                            <span><?= date('d F Y', strtotime($data['post']->published_at)); ?></span>
                            <span class="mx-3">&bull;</span>
                            <span>Ditulis oleh <span class="text-gray-900 font-bold"><?= $data['post']->author_name; ?></span></span>
                        </div>

                        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-8 font-display leading-tight"><?= $data['post']->title; ?></h1>

                        <div class="prose max-w-none text-gray-700 leading-relaxed">
                            <?= $data['post']->content; ?>
                        </div>

                        <!-- Share & Tags -->
                        <div class="mt-12 pt-8 border-t border-gray-100 flex justify-between items-center">
                            <div class="flex gap-2">
                                <span class="text-gray-500 font-medium">Bagikan:</span>
                                <a href="#" class="text-gray-400 hover:text-blue-600"><i class="fab fa-facebook"></i> FB</a>
                                <a href="#" class="text-gray-400 hover:text-blue-400"><i class="fab fa-twitter"></i> Twitter</a>
                                <a href="#" class="text-gray-400 hover:text-green-500"><i class="fab fa-whatsapp"></i> WA</a>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- Related Posts -->
                <?php if(!empty($data['related'])): ?>
                <div class="mt-12">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Artikel Terkait</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php foreach($data['related'] as $related): ?>
                        <a href="<?= BASEURL; ?>/blog/detail/<?= $related->slug; ?>" class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-all group">
                            <img class="h-48 w-full object-cover group-hover:opacity-90" src="<?= $related->image_url ? BASEURL . '/uploads/blog/' . $related->image_url : 'https://via.placeholder.com/400x300'; ?>" alt="<?= $related->title; ?>">
                            <div class="p-6">
                                <h4 class="font-bold text-gray-900 group-hover:text-primary transition-colors line-clamp-2"><?= $related->title; ?></h4>
                                <p class="text-sm text-gray-500 mt-2"><?= date('d M Y', strtotime($related->published_at)); ?></p>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Comments Section (Placeholder) -->
                <div class="mt-12 bg-white rounded-xl shadow-lg p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Komentar</h3>
                    <div class="text-center py-8 text-gray-500 bg-gray-50 rounded-lg">
                        Fitur komentar akan segera hadir.
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="w-full lg:w-80 flex-shrink-0 space-y-8">
                <!-- Search -->
                <div class="bg-white p-6 rounded-lg shadow-soft">
                    <h3 class="font-bold text-gray-900 mb-4">Cari Artikel</h3>
                    <form action="<?= BASEURL; ?>/blog" method="GET">
                        <div class="relative">
                            <input type="text" name="search" class="w-full border-gray-300 rounded-md pl-10 focus:ring-primary focus:border-primary" placeholder="Kata kunci...">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Categories -->
                <div class="bg-white p-6 rounded-lg shadow-soft">
                    <h3 class="font-bold text-gray-900 mb-4">Kategori</h3>
                    <ul class="space-y-2">
                        <li><a href="<?= BASEURL; ?>/blog" class="text-gray-600 hover:text-primary block">Semua Kategori</a></li>
                        <?php foreach($data['categories'] as $cat): ?>
                            <li><a href="<?= BASEURL; ?>/blog?category=<?= $cat->id; ?>" class="text-gray-600 hover:text-primary block"><?= $cat->name; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <!-- CTA -->
                <div class="bg-primary text-white p-6 rounded-lg shadow-lg text-center">
                    <h3 class="font-bold text-xl mb-2">Ingin Desain Eksklusif?</h3>
                    <p class="text-sm text-white/90 mb-4">Dapatkan akses ke ribuan aset premium kami.</p>
                    <a href="<?= BASEURL; ?>/product" class="block bg-white text-primary font-bold py-2 px-4 rounded hover:bg-gray-100 transition-colors">
                        Lihat Katalog
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
