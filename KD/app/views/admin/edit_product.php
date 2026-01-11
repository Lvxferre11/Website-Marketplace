<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-6">Edit Produk</h2>
        
        <form action="<?= BASEURL; ?>/admin/edit_product/<?= $data['product']->id; ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Judul Produk</label>
                <input type="text" name="title" value="<?= $data['product']->title; ?>" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:ring-primary focus:border-primary sm:text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Kategori</label>
                <select name="category_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:ring-primary focus:border-primary sm:text-sm">
                    <?php foreach($data['categories'] as $category): ?>
                        <option value="<?= $category->id; ?>" <?= ($category->id == $data['product']->category_id) ? 'selected' : ''; ?>>
                            <?= $category->name; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <textarea name="description" rows="4" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:ring-primary focus:border-primary sm:text-sm"><?= $data['product']->description; ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
                <input type="number" name="price" value="<?= $data['product']->price; ?>" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:ring-primary focus:border-primary sm:text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:ring-primary focus:border-primary sm:text-sm">
                    <option value="pending" <?= ($data['product']->status == 'pending') ? 'selected' : ''; ?>>Pending</option>
                    <option value="approved" <?= ($data['product']->status == 'approved') ? 'selected' : ''; ?>>Approved</option>
                    <option value="rejected" <?= ($data['product']->status == 'rejected') ? 'selected' : ''; ?>>Rejected</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Gambar Thumbnail (Biarkan kosong jika tidak ingin mengubah)</label>
                <?php if($data['product']->image_url): ?>
                    <div class="mb-2">
                        <img src="<?= BASEURL; ?>/uploads/<?= $data['product']->image_url; ?>" alt="Current Image" class="h-20 w-20 object-cover rounded">
                    </div>
                <?php endif; ?>
                <input type="file" name="image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary hover:file:bg-primary-100">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">File Produk (Biarkan kosong jika tidak ingin mengubah)</label>
                <?php if($data['product']->file_url): ?>
                    <p class="text-xs text-gray-500 mb-2">File saat ini: <?= $data['product']->file_url; ?></p>
                <?php endif; ?>
                <input type="file" name="file_product" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary hover:file:bg-primary-100">
            </div>

            <div class="flex justify-end">
                <a href="<?= BASEURL; ?>/admin" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md mr-2 hover:bg-gray-300">Batal</a>
                <button type="submit" class="bg-primary text-white px-4 py-2 rounded-md hover:bg-primary-dark">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
