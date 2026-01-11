<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Manajemen FAQ</h1>
            <button onclick="document.getElementById('addFaqModal').classList.remove('hidden')" class="bg-primary text-white px-4 py-2 rounded-md hover:bg-primary-dark">
                + Tambah FAQ
            </button>
        </div>

        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pertanyaan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach($data['faqs'] as $faq): ?>
                    <tr>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900"><?= $faq->question; ?></div>
                            <div class="text-sm text-gray-500"><?= substr($faq->answer, 0, 100); ?>...</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                <?= $faq->category; ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="<?= BASEURL; ?>/admin/delete_faq/<?= $faq->id; ?>" onclick="return confirm('Hapus FAQ ini?')" class="text-red-600 hover:text-red-900">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah FAQ -->
<div id="addFaqModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 hidden flex items-center justify-center">
    <div class="bg-white rounded-lg p-8 max-w-md w-full">
        <h3 class="text-lg font-bold mb-4">Tambah FAQ Baru</h3>
        <form action="<?= BASEURL; ?>/admin/add_faq" method="POST">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Pertanyaan</label>
                <input type="text" name="question" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Jawaban</label>
                <textarea name="answer" rows="3" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"></textarea>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Kategori</label>
                <select name="category" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    <option value="Umum">Umum</option>
                    <option value="Pembayaran">Pembayaran</option>
                    <option value="Akun">Akun</option>
                    <option value="Produk">Produk</option>
                </select>
            </div>
            <div class="flex justify-end">
                <button type="button" onclick="document.getElementById('addFaqModal').classList.add('hidden')" class="mr-2 px-4 py-2 text-gray-700 bg-gray-200 rounded-md">Batal</button>
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md">Simpan</button>
            </div>
        </form>
    </div>
</div>
