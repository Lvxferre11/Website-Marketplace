<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8 font-display">Riwayat Pesanan Saya</h1>

        <?php if(empty($data['orders'])): ?>
            <div class="bg-white p-12 rounded-lg shadow text-center">
                <p class="text-xl text-gray-500 mb-6">Anda belum memiliki riwayat pesanan.</p>
                <a href="<?= BASEURL; ?>/product" class="text-primary hover:underline font-bold">Mulai Belanja Sekarang</a>
            </div>
        <?php else: ?>
            <div class="space-y-6">
                <?php foreach($data['orders'] as $order): ?>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Order ID: <span class="font-mono font-bold text-gray-900">#<?= $order->order_number; ?></span></p>
                            <p class="text-xs text-gray-400"><?= date('d F Y, H:i', strtotime($order->created_at)); ?></p>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="px-3 py-1 text-xs font-bold rounded-full uppercase tracking-wide
                                <?= $order->status == 'paid' ? 'bg-green-100 text-green-800' : 
                                   ($order->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); ?>">
                                <?= $order->status; ?>
                            </span>
                            <span class="text-lg font-bold text-primary">Rp <?= number_format($order->total_amount); ?></span>
                        </div>
                    </div>
                    
                    <div class="px-6 py-4">
                        <div class="flex flex-col sm:flex-row gap-4 justify-between items-center">
                            <div class="flex-1">
                                <p class="text-sm text-gray-600 mb-2">Metode Pembayaran: <span class="uppercase font-semibold"><?= str_replace('_', ' ', $order->payment_method); ?></span></p>
                                <?php if($order->status == 'pending'): ?>
                                    <p class="text-sm text-yellow-600 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        Menunggu pembayaran
                                    </p>
                                <?php endif; ?>
                            </div>
                            
                            <div class="flex gap-3">
                                <?php if($order->status == 'pending'): ?>
                                    <a href="<?= BASEURL; ?>/order/payment/<?= $order->id; ?>" class="px-4 py-2 bg-primary text-white text-sm font-bold rounded hover:bg-primary-dark transition-colors">
                                        Bayar Sekarang
                                    </a>
                                <?php elseif($order->status == 'paid'): ?>
                                    <a href="<?= BASEURL; ?>/order/success/<?= $order->id; ?>" class="px-4 py-2 bg-green-600 text-white text-sm font-bold rounded hover:bg-green-700 transition-colors flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                        Download Produk
                                    </a>
                                <?php endif; ?>
                                
                                <a href="https://wa.me/6285804228735?text=Halo%20Admin,%20saya%20ingin%20bertanya%20tentang%20Order%20%23<?= $order->order_number; ?>" target="_blank" class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded hover:bg-gray-50">
                                    Bantuan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
