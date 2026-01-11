<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Lisensi Pembayaran</h1>
            <button onclick="document.getElementById('addLicenseModal').classList.remove('hidden')" class="bg-primary text-white px-4 py-2 rounded-md hover:bg-primary-dark">
                + Tambah Lisensi
            </button>
        </div>

        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Provider</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor Lisensi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Berlaku Hingga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach($data['licenses'] as $license): ?>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?= $license->provider_name; ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono"><?= $license->license_number; ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $license->valid_until; ?></td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $license->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                <?= strtoupper($license->status); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <form action="<?= BASEURL; ?>/admin/licenses" method="POST" class="inline">
                                <input type="hidden" name="license_id" value="<?= $license->id; ?>">
                                <button type="submit" name="verify_license" class="text-indigo-600 hover:text-indigo-900 mr-4">Verifikasi</button>
                            </form>
                            <form action="<?= BASEURL; ?>/admin/licenses" method="POST" class="inline" onsubmit="return confirm('Hapus lisensi ini?');">
                                <input type="hidden" name="license_id" value="<?= $license->id; ?>">
                                <button type="submit" name="delete_license" class="text-red-600 hover:text-red-900">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Lisensi -->
<div id="addLicenseModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 hidden flex items-center justify-center">
    <div class="bg-white rounded-lg p-8 max-w-md w-full">
        <h3 class="text-lg font-bold mb-4">Tambah Lisensi Baru</h3>
        <form action="<?= BASEURL; ?>/admin/licenses" method="POST">
            <input type="hidden" name="add_license" value="1">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Nama Provider (Misal: Midtrans)</label>
                <input type="text" name="provider_name" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Nomor Lisensi / API Key</label>
                <input type="text" name="license_number" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Berlaku Hingga</label>
                <input type="date" name="valid_until" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
            </div>
            <div class="flex justify-end">
                <button type="button" onclick="document.getElementById('addLicenseModal').classList.add('hidden')" class="mr-2 px-4 py-2 text-gray-700 bg-gray-200 rounded-md">Batal</button>
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md">Simpan</button>
            </div>
        </form>
    </div>
</div>
