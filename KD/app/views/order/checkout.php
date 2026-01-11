<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Checkout</h1>

        <?php if(empty($data['items'])): ?>
            <div class="bg-white p-8 rounded-lg shadow text-center">
                <p class="text-gray-500 mb-4">Keranjang belanja Anda kosong.</p>
                <a href="<?= BASEURL; ?>/product" class="text-primary hover:underline">Kembali ke Katalog</a>
            </div>
        <?php else: ?>
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
                <ul class="divide-y divide-gray-200">
                    <?php foreach($data['items'] as $item): ?>
                    <li class="px-6 py-4 flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="<?= BASEURL; ?>/uploads/<?= $item->image_url; ?>" alt="<?= $item->title; ?>" class="h-16 w-16 object-cover rounded-md">
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900"><?= $item->title; ?></h3>
                                <p class="text-gray-500">Rp <?= number_format($item->price); ?> x <?= $item->qty; ?></p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <span class="font-bold text-gray-900 mr-4">Rp <?= number_format($item->price * $item->qty); ?></span>
                            <a href="<?= BASEURL; ?>/order/remove_cart/<?= $item->id; ?>" class="text-red-500 hover:text-red-700">Hapus</a>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <div class="px-6 py-4 bg-gray-50 flex justify-between items-center border-t border-gray-200">
                    <span class="text-lg font-bold text-gray-900">Total Pembayaran</span>
                    <span class="text-2xl font-bold text-primary">Rp <?= number_format($data['total']); ?></span>
                </div>
            </div>

            <div class="flex justify-end gap-4">
                <a href="<?= BASEURL; ?>/product" class="px-6 py-3 border border-gray-300 rounded-md text-gray-700 bg-white hover:bg-gray-50">Lanjut Belanja</a>
                
                <form action="<?= BASEURL; ?>/order/place_order" method="POST">
                    <button type="submit" class="px-8 py-3 bg-primary text-white rounded-md hover:bg-primary-dark font-bold shadow-lg">
                        Bayar Sekarang
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>
