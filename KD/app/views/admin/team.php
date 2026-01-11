<div class="bg-gray-50 min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Manajemen Tim</h1>

        <!-- Add Team Member Form -->
        <div class="bg-white shadow sm:rounded-lg mb-8">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Tambah Anggota Tim</h3>
                <form action="<?= BASEURL; ?>/admin/team" method="POST" enctype="multipart/form-data">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama</label>
                            <input type="text" name="name" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jabatan</label>
                            <input type="text" name="position" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Bio Singkat</label>
                            <textarea name="bio" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary sm:text-sm"></textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Foto</label>
                            <input type="file" name="photo" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-primary-dark">
                        </div>
                    </div>
                    <div class="mt-5">
                        <button type="submit" name="add" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-primary-dark focus:outline-none">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Team List -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <ul class="divide-y divide-gray-200">
                <?php foreach($data['team'] as $member): ?>
                <li class="px-4 py-4 flex items-center justify-between">
                    <div class="flex items-center">
                        <img class="h-10 w-10 rounded-full object-cover" src="<?= $member->photo_url ? BASEURL . '/uploads/team/' . $member->photo_url : 'https://via.placeholder.com/100'; ?>" alt="">
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-900"><?= $member->name; ?></div>
                            <div class="text-sm text-gray-500"><?= $member->position; ?></div>
                        </div>
                    </div>
                    <form action="<?= BASEURL; ?>/admin/team" method="POST" onsubmit="return confirm('Hapus anggota ini?');">
                        <input type="hidden" name="id" value="<?= $member->id; ?>">
                        <button type="submit" name="delete" class="text-red-600 hover:text-red-900 text-sm font-medium">Hapus</button>
                    </form>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
