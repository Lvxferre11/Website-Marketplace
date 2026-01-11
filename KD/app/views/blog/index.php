<div class="bg-gray-50 min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-extrabold text-gray-900 font-display mb-4">Blog & Artikel</h1>
            <p class="text-xl text-gray-500 max-w-2xl mx-auto">
                Wawasan terbaru seputar dunia desain, tips kreatif, dan update industri.
            </p>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Main Content -->
            <div class="flex-1">
                <?php if(empty($data['posts'])): ?>
                    <div class="bg-white rounded-lg shadow p-12 text-center">
                        <p class="text-gray-500 text-lg">Belum ada artikel yang dipublikasikan.</p>
                    </div>
                <?php else: ?>
                    <div class="grid gap-8">
                        <?php foreach($data['posts'] as $post): ?>
                        <div class="bg-white rounded-xl shadow-soft overflow-hidden hover:shadow-lg transition-all duration-300">
                            <div class="md:flex">
                                <div class="md:flex-shrink-0">
                                    <img class="h-48 w-full md:w-48 object-cover" src="<?= $post->image_url ? BASEURL . '/uploads/blog/' . $post->image_url : 'https://via.placeholder.com/300x200?text=' . urlencode($post->title); ?>" alt="<?= $post->title; ?>">
                                </div>
                                <div class="p-8 w-full">
                                    <div class="flex items-center text-sm text-gray-500 mb-2">
                                        <span class="bg-indigo-100 text-indigo-800 px-2 py-0.5 rounded text-xs font-bold uppercase tracking-wide mr-3"><?= $post->category_name; ?></span>
                                        <span><?= date('d M Y', strtotime($post->published_at)); ?></span>
                                        <span class="mx-2">&bull;</span>
                                        <span>Oleh <?= $post->author_name; ?></span>
                                    </div>
                                    <a href="<?= BASEURL; ?>/blog/detail/<?= $post->slug; ?>" class="block mt-1">
                                        <h2 class="text-xl font-bold text-gray-900 hover:text-primary transition-colors"><?= $post->title; ?></h2>
                                        <p class="mt-2 text-gray-500"><?= $post->excerpt; ?></p>
                                    </a>
                                    <div class="mt-4 flex items-center justify-between">
                                        <a href="<?= BASEURL; ?>/blog/detail/<?= $post->slug; ?>" class="text-primary font-bold hover:text-primary-dark text-sm">Baca Selengkapnya &rarr;</a>
                                        <div class="flex items-center text-gray-400 text-sm">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                            <?= number_format($post->view_count); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <!-- Pagination (Static for now) -->
                <div class="mt-8 flex justify-center">
                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                        <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">Previous</a>
                        <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">1</a>
                        <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">2</a>
                        <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">3</a>
                        <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">Next</a>
                    </nav>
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
            </div>
        </div>
    </div>
</div>
