<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8 font-display">Keranjang Belanja</h1>

        <?php if(empty($data['items'])): ?>
            <div class="bg-white p-12 rounded-lg shadow text-center">
                <svg class="mx-auto h-24 w-24 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                <p class="text-xl text-gray-500 mt-4 mb-6">Keranjang Anda masih kosong.</p>
                <a href="<?= BASEURL; ?>/product" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-primary hover:bg-primary-dark">
                    Mulai Belanja
                </a>
            </div>
        <?php else: ?>
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
                <ul class="divide-y divide-gray-200">
                    <?php foreach($data['items'] as $item): ?>
                    <li class="px-6 py-6 flex items-center justify-between">
                        <div class="flex items-center flex-1">
                            <img src="<?= BASEURL; ?>/uploads/<?= $item->image_url; ?>" alt="<?= $item->title; ?>" class="h-20 w-20 object-cover rounded-md shadow-sm">
                            <div class="ml-6 flex-1">
                                <h3 class="text-lg font-bold text-gray-900"><?= $item->title; ?></h3>
                                <p class="text-gray-500 text-sm mb-2"><?= $item->category_name; ?></p>
                                <p class="text-primary font-bold">Rp <?= number_format($item->price); ?></p>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-6">
                            <form action="<?= BASEURL; ?>/order/update_cart" method="POST" class="flex items-center border border-gray-300 rounded-md">
                                <input type="hidden" name="product_id" value="<?= $item->id; ?>">
                                <input type="number" name="qty" value="<?= $item->qty; ?>" min="1" class="w-16 p-2 text-center text-sm border-none focus:ring-0" onchange="this.form.submit()">
                            </form>
                            
                            <span class="font-bold text-gray-900 w-32 text-right">
                                Rp <?= number_format($item->price * $item->qty); ?>
                            </span>
                            
                            <a href="<?= BASEURL; ?>/order/remove_cart/<?= $item->id; ?>" class="text-red-500 hover:text-red-700 p-2 hover:bg-red-50 rounded-full transition-colors" title="Hapus item">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </a>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <div class="px-6 py-6 bg-gray-50 border-t border-gray-200">
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-medium text-gray-900">Total Pembayaran</span>
                        <span class="text-3xl font-bold text-primary">Rp <?= number_format($data['total']); ?></span>
                    </div>
                    <p class="text-sm text-gray-500 mt-1 text-right">*Belum termasuk biaya admin pembayaran (jika ada)</p>
                </div>
            </div>

            <div class="flex justify-between items-center">
                <a href="<?= BASEURL; ?>/product" class="text-gray-600 hover:text-primary font-medium flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Lanjut Belanja
                </a>
                
                <a href="<?= BASEURL; ?>/order/checkout" class="px-8 py-3 bg-primary text-white rounded-md hover:bg-primary-dark font-bold shadow-lg transform transition hover:-translate-y-1">
                    Lanjut ke Pembayaran
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
