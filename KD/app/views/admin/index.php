<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Admin Dashboard</h1>
            <div class="space-x-2">
                <a href="<?= BASEURL; ?>/admin/backup_content" class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 text-sm">
                    <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Backup Data
                </a>
                <a href="<?= BASEURL; ?>/admin/add_product" class="bg-primary text-white px-4 py-2 rounded-md hover:bg-primary-dark">
                    + Tambah Produk
                </a>
            </div>
        </div>

        <!-- Content Management Shortcuts -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
            <a href="<?= BASEURL; ?>/admin/orders" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow text-center border-l-4 border-primary">
                <span class="block text-xl font-bold text-gray-800 mb-1">Pesanan</span>
                <span class="text-xs text-gray-500">Kelola Order Masuk</span>
            </a>
            <a href="<?= BASEURL; ?>/admin/reviews" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow text-center">
                <span class="block text-xl font-bold text-gray-800 mb-1">Ulasan</span>
                <span class="text-xs text-gray-500">Moderasi Review</span>
            </a>
            <a href="<?= BASEURL; ?>/admin/free_content" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow text-center border-l-4 border-green-500">
                <span class="block text-xl font-bold text-gray-800 mb-1">Konten Gratis</span>
                <span class="text-xs text-gray-500">Kelola Freebies</span>
            </a>
            <a href="<?= BASEURL; ?>/admin/team" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow text-center">
                <span class="block text-xl font-bold text-gray-800 mb-1">Tim</span>
                <span class="text-xs text-gray-500">Kelola Anggota</span>
            </a>
            <a href="<?= BASEURL; ?>/admin/jobs" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow text-center">
                <span class="block text-xl font-bold text-gray-800 mb-1">Karir</span>
                <span class="text-xs text-gray-500">Kelola Lowongan</span>
            </a>
            <a href="<?= BASEURL; ?>/admin/blog" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow text-center">
                <span class="block text-xl font-bold text-gray-800 mb-1">Blog</span>
                <span class="text-xs text-gray-500">Kelola Artikel</span>
            </a>
            <a href="<?= BASEURL; ?>/admin/faq" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow text-center">
                <span class="block text-xl font-bold text-gray-800 mb-1">FAQ</span>
                <span class="text-xs text-gray-500">Kelola Pertanyaan</span>
            </a>
            <a href="<?= BASEURL; ?>/admin/contact" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow text-center">
                <span class="block text-xl font-bold text-gray-800 mb-1">Kontak</span>
                <span class="text-xs text-gray-500">Info Perusahaan</span>
            </a>
            <a href="<?= BASEURL; ?>/admin/page/terms" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow text-center">
                <span class="block text-xl font-bold text-gray-800 mb-1">T & C</span>
                <span class="text-xs text-gray-500">Syarat Ketentuan</span>
            </a>
            <a href="<?= BASEURL; ?>/admin/licenses" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow text-center">
                <span class="block text-xl font-bold text-gray-800 mb-1">Lisensi</span>
                <span class="text-xs text-gray-500">Metode Pembayaran</span>
            </a>
            <a href="<?= BASEURL; ?>/admin/refund_settings" class="bg-white p-4 rounded-lg shadow hover:shadow-md transition-shadow text-center">
                <span class="block text-xl font-bold text-gray-800 mb-1">Refund</span>
                <span class="text-xs text-gray-500">Kebijakan & Settings</span>
            </a>
        </div>

        <!-- Products Section -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-8">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Daftar Produk</h3>
            </div>
            <div class="border-t border-gray-200">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach($data['products'] as $product): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?= $product->title; ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $product->category_name; ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp <?= number_format($product->price); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $product->status == 'approved' ? 'bg-green-100 text-green-800' : ($product->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); ?>">
                                    <?= $product->status; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="<?= BASEURL; ?>/admin/edit_product/<?= $product->id; ?>" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</a>
                                <a href="<?= BASEURL; ?>/admin/delete_product/<?= $product->id; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini? Data yang dihapus tidak dapat dikembalikan.');" class="text-red-600 hover:text-red-900">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Orders Section -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Pesanan Masuk</h3>
            </div>
            <div class="border-t border-gray-200">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach($data['orders'] as $order): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#<?= $order->order_number; ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $order->user_name; ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp <?= number_format($order->total_amount); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $order->status == 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                                    <?= $order->status; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
