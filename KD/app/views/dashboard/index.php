<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Dashboard Saya</h1>

        <!-- Orders Section -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Riwayat Pesanan</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Daftar pesanan desain Anda.</p>
            </div>
            <div class="border-t border-gray-200">
                <?php if(empty($data['orders'])): ?>
                    <div class="p-6 text-center text-gray-500">
                        Belum ada pesanan. <a href="<?= BASEURL; ?>/product" class="text-primary hover:underline">Belanja sekarang</a>
                    </div>
                <?php else: ?>
                    <ul class="divide-y divide-gray-200">
                        <?php foreach($data['orders'] as $order): ?>
                        <li class="p-4 hover:bg-gray-50">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-primary truncate">
                                        Order #<?= $order->order_number; ?>
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        Total: Rp <?= number_format($order->total_amount); ?>
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        <?= $order->created_at; ?>
                                    </p>
                                </div>
                                <div class="flex flex-col items-end">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        <?= $order->status == 'paid' ? 'bg-green-100 text-green-800' : ($order->status == 'completed' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800'); ?>">
                                        <?= ucfirst($order->status); ?>
                                    </span>
                                    
                                    <?php if($order->status == 'pending'): ?>
                                        <div class="mt-2 text-sm text-gray-600">
                                            Silakan transfer ke DANA: <b>085804228735</b>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
