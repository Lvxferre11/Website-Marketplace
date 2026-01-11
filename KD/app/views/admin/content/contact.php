<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Edit Informasi Kontak</h1>
        
        <form action="<?= BASEURL; ?>/admin/contact" method="POST" class="space-y-6">
            <input type="hidden" name="id" value="<?= $data['contact']->id ?? ''; ?>">
            
            <div>
                <label class="block text-sm font-medium text-gray-700">Alamat Perusahaan</label>
                <textarea name="address" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"><?= $data['contact']->address ?? ''; ?></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
                    <input type="text" name="phone" value="<?= $data['contact']->phone ?? ''; ?>" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email Resmi</label>
                    <input type="email" name="email" value="<?= $data['contact']->email ?? ''; ?>" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Jam Operasional</label>
                <input type="text" name="operating_hours" value="<?= $data['contact']->operating_hours ?? ''; ?>" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Embed Code Peta (Google Maps)</label>
                <textarea name="map_embed_code" rows="4" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 font-mono text-xs"><?= $data['contact']->map_embed_code ?? ''; ?></textarea>
                <p class="text-xs text-gray-500 mt-1">Paste kode iframe dari Google Maps di sini.</p>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-primary text-white px-6 py-2 rounded-md hover:bg-primary-dark">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
