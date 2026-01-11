<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Pengaturan Kebijakan Refund</h1>
        
        <form action="<?= BASEURL; ?>/admin/refund_settings" method="POST" class="space-y-6">
            <input type="hidden" name="id" value="<?= $data['settings']->id ?? ''; ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Periode Refund (Hari)</label>
                    <input type="number" name="refund_period_days" value="<?= $data['settings']->refund_period_days ?? 30; ?>" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    <p class="text-xs text-gray-500 mt-1">Batas waktu pengajuan refund setelah pembelian.</p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Syarat & Ketentuan Refund</label>
                <textarea name="conditions" rows="4" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"><?= $data['settings']->conditions ?? ''; ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Template Email Refund Otomatis</label>
                <textarea name="email_template" rows="6" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 font-mono text-sm"><?= $data['settings']->email_template ?? ''; ?></textarea>
                <p class="text-xs text-gray-500 mt-1">Gunakan {name} untuk nama user dan {order_id} untuk nomor pesanan.</p>
            </div>

            <div class="bg-blue-50 border-l-4 border-blue-400 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-blue-700">
                            Kebijakan refund ini akan ditampilkan di halaman detail produk dan email konfirmasi pesanan.
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <a href="<?= BASEURL; ?>/admin/page/refund_policy" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md mr-4 hover:bg-gray-300">Edit Halaman Lengkap</a>
                <button type="submit" class="bg-primary text-white px-6 py-2 rounded-md hover:bg-primary-dark">Simpan Pengaturan</button>
            </div>
        </form>
    </div>
</div>
