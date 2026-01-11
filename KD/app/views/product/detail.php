<div class="bg-white min-h-screen">
    <div class="max-w-2xl mx-auto py-16 px-4 sm:py-24 sm:px-6 lg:max-w-7xl lg:px-8">
        <div class="lg:grid lg:grid-cols-2 lg:gap-x-8 lg:items-start">
            <!-- Image gallery -->
            <div class="flex flex-col-reverse">
                <div class="w-full aspect-w-1 aspect-h-1">
                    <img src="<?= $data['product']->image_url ? BASEURL . '/uploads/' . $data['product']->image_url : 'https://via.placeholder.com/600x600?text=No+Image'; ?>" alt="<?= $data['product']->title; ?>" class="w-full h-full object-center object-cover sm:rounded-lg shadow-lg">
                </div>
            </div>

            <!-- Product info -->
            <div class="mt-10 px-4 sm:px-0 sm:mt-16 lg:mt-0">
                <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 font-display"><?= $data['product']->title; ?></h1>
                
                <div class="mt-3 flex justify-between items-center">
                    <div>
                        <h2 class="sr-only">Product information</h2>
                        <p class="text-3xl text-primary font-bold">
                            <?= $data['product']->is_free ? 'GRATIS' : 'Rp ' . number_format($data['product']->price, 0, ',', '.'); ?>
                        </p>
                    </div>
                    <?php if(isset($data['product']->avg_rating)): ?>
                    <div class="flex items-center bg-yellow-50 px-3 py-1 rounded-full">
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <span class="ml-1 text-lg font-bold text-gray-900"><?= number_format($data['product']->avg_rating, 1); ?></span>
                        <span class="ml-1 text-sm text-gray-500">(<?= $data['product']->review_count; ?> ulasan)</span>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="mt-6">
                    <h3 class="sr-only">Description</h3>
                    <div class="text-base text-gray-700 space-y-6">
                        <p><?= nl2br($data['product']->description); ?></p>
                    </div>
                </div>

                <div class="mt-6 border-t border-gray-200 pt-6">
                    <div class="flex items-center">
                        <span class="text-sm text-gray-500">Kategori: </span>
                        <span class="ml-2 text-sm font-medium text-gray-900 bg-gray-100 px-2 py-1 rounded"><?= $data['product']->category_name; ?></span>
                    </div>
                    <div class="flex items-center mt-2">
                        <span class="text-sm text-gray-500">Penjual: </span>
                        <span class="ml-2 text-sm font-medium text-gray-900"><?= $data['product']->seller_name; ?></span>
                    </div>
                </div>

                <div class="mt-10 flex flex-col gap-4 sm:flex-row">
                    <?php if($data['product']->is_free): ?>
                        <a href="<?= BASEURL; ?>/order/download_free/<?= $data['product']->id; ?>" class="flex-1 bg-primary border border-transparent rounded-md py-3 px-8 flex items-center justify-center text-base font-bold text-white hover:bg-primary-dark shadow-lg">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            Download Gratis
                        </a>
                        <a href="<?= BASEURL; ?>/editor/<?= $data['product']->id; ?>" class="flex-1 bg-indigo-600 border border-transparent rounded-md py-3 px-8 flex items-center justify-center text-base font-bold text-white hover:bg-indigo-700 shadow-lg">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            Edit Desain
                        </a>
                    <?php else: ?>
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <a href="<?= BASEURL; ?>/order/add_to_cart/<?= $data['product']->id; ?>" class="flex-1 bg-primary border border-transparent rounded-md py-3 px-8 flex items-center justify-center text-base font-bold text-white hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary shadow-lg transform transition hover:-translate-y-1">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                Beli Sekarang
                            </a>
                        <?php else: ?>
                            <a href="<?= BASEURL; ?>/auth/login" class="flex-1 bg-gray-600 border border-transparent rounded-md py-3 px-8 flex items-center justify-center text-base font-medium text-white hover:bg-gray-700">
                                Login untuk Membeli
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <a href="https://wa.me/6285804228735?text=Halo,%20saya%20tertarik%20dengan%20produk%20<?= urlencode($data['product']->title); ?>.%20Boleh%20tanya-tanya%20dulu?" target="_blank" class="flex-1 bg-green-600 border border-transparent rounded-md py-3 px-8 flex items-center justify-center text-base font-bold text-white hover:bg-green-700 shadow-lg transform transition hover:-translate-y-1">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.536 0 1.52 1.115 2.988 1.264 3.186.149.198 2.19 3.349 5.296 4.693 2.197.948 2.645.761 3.116.714.47-.048 1.506-.614 1.718-1.207.212-.594.212-1.103.149-1.207-.062-.104-.235-.166-.532-.314zM12 2C6.486 2 2 6.486 2 12c0 1.846.477 3.57 1.303 5.08L2.05 22l5.088-1.217C8.582 21.602 10.25 22 12 22c5.514 0 10-4.486 10-10S17.514 2 12 2z"/></svg>
                        Konsultasi via WA
                    </a>
                </div>
            </div>
        </div>

        <!-- Reviews Section -->
        <div class="mt-16 border-t border-gray-200 pt-10">
            <h3 class="text-2xl font-bold text-gray-900 mb-8">Ulasan Pelanggan</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <!-- Review List -->
                <div>
                    <?php if(empty($data['reviews'])): ?>
                        <p class="text-gray-500 italic">Belum ada ulasan untuk produk ini.</p>
                    <?php else: ?>
                        <div class="space-y-8">
                            <?php foreach($data['reviews'] as $review): ?>
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                                        <span class="font-bold text-gray-500"><?= substr($review->user_name, 0, 1); ?></span>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="flex items-center">
                                        <h4 class="text-sm font-bold text-gray-900 mr-2"><?= $review->user_name; ?></h4>
                                        <div class="flex items-center">
                                            <?php for($i=1; $i<=5; $i++): ?>
                                                <svg class="w-4 h-4 <?= $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300'; ?>" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <p class="mt-1 text-sm text-gray-600"><?= $review->comment; ?></p>
                                    <p class="mt-1 text-xs text-gray-400"><?= date('d M Y', strtotime($review->created_at)); ?></p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Review Form -->
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h4 class="text-lg font-bold text-gray-900 mb-4">Tulis Ulasan Anda</h4>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <?php if(isset($data['success'])): ?>
                            <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-sm"><?= $data['success']; ?></div>
                        <?php endif; ?>
                        <?php if(isset($data['error'])): ?>
                            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm"><?= $data['error']; ?></div>
                        <?php endif; ?>

                        <form action="<?= BASEURL; ?>/product/detail/<?= $data['product']->id; ?>" method="POST">
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Rating</label>
                                <div class="flex items-center gap-2">
                                    <select name="rating" required class="border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary">
                                        <option value="5">5 - Sempurna</option>
                                        <option value="4">4 - Bagus</option>
                                        <option value="3">3 - Cukup</option>
                                        <option value="2">2 - Kurang</option>
                                        <option value="1">1 - Buruk</option>
                                    </select>
                                    <span class="text-yellow-400">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    </span>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Komentar</label>
                                <textarea name="comment" rows="4" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary" placeholder="Bagikan pengalaman Anda menggunakan produk ini..."></textarea>
                            </div>
                            <button type="submit" name="submit_review" class="w-full bg-primary text-white py-2 px-4 rounded-md hover:bg-primary-dark font-bold">Kirim Ulasan</button>
                        </form>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <p class="text-gray-500 mb-4">Silakan login untuk memberikan ulasan.</p>
                            <a href="<?= BASEURL; ?>/auth/login" class="inline-block bg-white border border-gray-300 text-gray-700 py-2 px-6 rounded-md hover:bg-gray-50 font-medium">
                                Login Sekarang
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
