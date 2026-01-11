<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Manajemen Pesanan</h1>

        <!-- Filter & Search -->
        <div class="bg-white p-4 rounded-lg shadow mb-6">
            <form action="" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="text" name="search" placeholder="Cari Order ID / Nama User" value="<?= $data['filters']['search']; ?>" class="border rounded p-2">
                <select name="status" class="border rounded p-2">
                    <option value="">Semua Status</option>
                    <option value="pending" <?= $data['filters']['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="paid" <?= $data['filters']['status'] == 'paid' ? 'selected' : ''; ?>>Paid</option>
                    <option value="failed" <?= $data['filters']['status'] == 'failed' ? 'selected' : ''; ?>>Failed</option>
                </select>
                <input type="date" name="date" value="<?= $data['filters']['date']; ?>" class="border rounded p-2">
                <button type="submit" class="bg-primary text-white rounded p-2 hover:bg-primary-dark">Filter</button>
            </form>
        </div>

        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <table class="min-w-full divide-y divide-gray-200" id="ordersTable">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Metode</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach($data['orders'] as $order): ?>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#<?= $order->order_number; ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $order->user_name; ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= date('d M Y H:i', strtotime($order->created_at)); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp <?= number_format($order->total_amount); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 uppercase"><?= str_replace('_', ' ', $order->payment_method); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                <?= $order->status == 'paid' ? 'bg-green-100 text-green-800' : 
                                   ($order->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); ?>">
                                <?= strtoupper($order->status); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="<?= BASEURL; ?>/admin/order_detail/<?= $order->id; ?>" class="text-indigo-600 hover:text-indigo-900 mr-2">Detail</a>
                            <form action="<?= BASEURL; ?>/admin/update_order_status/<?= $order->id; ?>" method="POST" class="inline-flex items-center gap-2">
                                <select name="status" class="text-xs border-gray-300 rounded shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                    <option value="pending" <?= $order->status == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="paid" <?= $order->status == 'paid' ? 'selected' : ''; ?>>Paid</option>
                                    <option value="failed" <?= $order->status == 'failed' ? 'selected' : ''; ?>>Failed</option>
                                </select>
                                <button type="submit" class="text-indigo-600 hover:text-indigo-900 text-xs font-bold">Update</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // Simple polling for real-time like effect (every 30 seconds)
    setInterval(function() {
        location.reload();
    }, 30000);
</script>
