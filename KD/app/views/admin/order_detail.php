<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6 flex items-center gap-4">
            <a href="<?= BASEURL; ?>/admin/orders" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Detail Pesanan #<?= $data['order']->order_number; ?></h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Order Info -->
            <div class="md:col-span-2 space-y-6">
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Item Produk</h3>
                    </div>
                    <ul class="divide-y divide-gray-200">
                        <?php foreach($data['items'] as $item): ?>
                        <li class="px-4 py-4 flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="h-10 w-10 flex-shrink-0 bg-gray-100 rounded overflow-hidden">
                                     <!-- Assuming we might add images to order items later or fetch from product -->
                                     <svg class="h-full w-full text-gray-300" fill="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-sm font-bold text-gray-900"><?= $item->title; ?></h4>
                                    <p class="text-xs text-gray-500">Product ID: <?= $item->product_id; ?></p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-900">Rp <?= number_format($item->price); ?></p>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="px-4 py-4 bg-gray-50 border-t border-gray-200 flex justify-between items-center">
                        <span class="font-bold text-gray-700">Total Amount</span>
                        <span class="text-xl font-bold text-primary">Rp <?= number_format($data['order']->total_amount); ?></span>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Customer Info -->
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Pelanggan</h3>
                    <div class="space-y-3 text-sm">
                        <div>
                            <span class="block text-gray-500">Nama</span>
                            <span class="font-medium text-gray-900"><?= $data['order']->user_name; ?></span>
                        </div>
                        <div>
                            <span class="block text-gray-500">Email</span>
                            <a href="mailto:<?= $data['order']->user_email; ?>" class="text-indigo-600 hover:underline"><?= $data['order']->user_email; ?></a>
                        </div>
                        <div>
                            <span class="block text-gray-500">Telepon</span>
                            <a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $data['order']->user_phone)); ?>" target="_blank" class="text-green-600 hover:underline flex items-center gap-1">
                                <?= $data['order']->user_phone; ?>
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.536 0 1.52 1.115 2.988 1.264 3.186.149.198 2.19 3.349 5.296 4.693 2.197.948 2.645.761 3.116.714.47-.048 1.506-.614 1.718-1.207.212-.594.212-1.103.149-1.207-.062-.104-.235-.166-.532-.314zM12 2C6.486 2 2 6.486 2 12c0 1.846.477 3.57 1.303 5.08L2.05 22l5.088-1.217C8.582 21.602 10.25 22 12 22c5.514 0 10-4.486 10-10S17.514 2 12 2z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Status Update -->
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Update Status</h3>
                    <form action="<?= BASEURL; ?>/admin/update_order_status/<?= $data['order']->id; ?>" method="POST">
                        <div class="mb-4">
                            <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Status Saat Ini</label>
                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                                <?= $data['order']->status == 'paid' ? 'bg-green-100 text-green-800' : 
                                   ($data['order']->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); ?>">
                                <?= strtoupper($data['order']->status); ?>
                            </span>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Ubah Status</label>
                            <select name="status" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm">
                                <option value="pending" <?= $data['order']->status == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="paid" <?= $data['order']->status == 'paid' ? 'selected' : ''; ?>>Paid (Selesai)</option>
                                <option value="failed" <?= $data['order']->status == 'failed' ? 'selected' : ''; ?>>Failed (Gagal)</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full bg-primary text-white py-2 px-4 rounded hover:bg-primary-dark transition-colors font-medium">
                            Update Status
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
