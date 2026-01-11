<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto text-center">
        <div class="bg-white p-10 rounded-xl shadow-lg mb-8">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Pembayaran Berhasil!</h1>
            <p class="text-gray-500 mb-8">Terima kasih telah berbelanja di King Desain. Pesanan Anda telah diverifikasi.</p>

            <div class="border-t border-gray-100 pt-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Unduh Produk Anda</h3>
                <div class="grid gap-4">
                    <?php foreach($data['items'] as $item): ?>
                    <div class="bg-gray-50 p-4 rounded-lg flex items-center justify-between border border-gray-200">
                        <div class="flex items-center gap-4">
                            <div class="bg-white p-2 rounded shadow-sm">
                                <svg class="w-8 h-8 text-primary" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd" /></svg>
                            </div>
                            <div class="text-left">
                                <h4 class="font-bold text-gray-900"><?= $item->title; ?></h4>
                                <p class="text-xs text-gray-500">Siap diunduh</p>
                            </div>
                        </div>
                        <a href="<?= BASEURL; ?>/order/download/<?= $data['order']->download_token; ?>/<?= $item->product_id; ?>" class="bg-primary text-white px-6 py-2 rounded-md text-sm font-bold hover:bg-primary-dark transition-colors shadow-sm flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            Download
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="text-center">
            <a href="<?= BASEURL; ?>/product" class="text-primary hover:text-primary-dark font-medium">Kembali ke Katalog Produk</a>
        </div>
    </div>
</div>
