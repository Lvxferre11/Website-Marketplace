<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
    <div class="md:grid md:grid-cols-3 md:gap-6">
        <div class="md:col-span-1">
            <div class="px-4 sm:px-0">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Profil</h3>
                <p class="mt-1 text-sm text-gray-600">
                    Informasi profil publik Anda.
                </p>
            </div>
        </div>
        <div class="mt-5 md:mt-0 md:col-span-2">
            <?php if(isset($data['success'])): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline"><?= $data['success']; ?></span>
                </div>
            <?php endif; ?>
            <?php if(isset($data['error'])): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline"><?= $data['error']; ?></span>
                </div>
            <?php endif; ?>

            <form action="<?= BASEURL; ?>/user/settings" method="POST" enctype="multipart/form-data">
                <div class="shadow sm:rounded-md sm:overflow-hidden">
                    <div class="px-4 py-5 bg-white space-y-6 sm:p-6">
                        <div class="grid grid-cols-3 gap-6">
                            <div class="col-span-3 sm:col-span-2">
                                <label for="name" class="block text-sm font-medium text-gray-700">
                                    Nama Lengkap
                                </label>
                                <div class="mt-1 flex rounded-md shadow-sm">
                                    <input type="text" name="name" id="name" value="<?= $data['user']->name; ?>" class="focus:ring-primary focus:border-primary flex-1 block w-full rounded-md sm:text-sm border-gray-300 px-3 py-2 border">
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-6">
                            <div class="col-span-3 sm:col-span-2">
                                <label for="phone" class="block text-sm font-medium text-gray-700">
                                    Nomor Telepon
                                </label>
                                <div class="mt-1 flex rounded-md shadow-sm">
                                    <input type="text" name="phone" id="phone" value="<?= $data['user']->phone ?? ''; ?>" class="focus:ring-primary focus:border-primary flex-1 block w-full rounded-md sm:text-sm border-gray-300 px-3 py-2 border">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Foto Profil
                            </label>
                            <div class="mt-1 flex items-center">
                                <span class="inline-block h-12 w-12 rounded-full overflow-hidden bg-gray-100">
                                    <img id="avatar-preview" 
                                         src="<?= (isset($data['user']->avatar) && $data['user']->avatar) ? BASEURL . '/' . $data['user']->avatar : 'data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' fill=\'%23D1D5DB\' viewBox=\'0 0 24 24\'%3E%3Cpath d=\'M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z\'/%3E%3C/svg%3E'; ?>" 
                                         alt="Profile Preview" 
                                         class="h-full w-full object-cover">
                                </span>
                                <div class="ml-5">
                                    <input type="file" 
                                           name="avatar" 
                                           id="avatar-upload"
                                           accept="image/png, image/jpeg, image/jpg"
                                           class="bg-white py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary w-full"
                                           onchange="previewImage(this)">
                                    <p class="mt-1 text-xs text-gray-500">JPG atau PNG. Maksimal 2MB.</p>
                                </div>
                            </div>
                        </div>

                        <script>
                        function previewImage(input) {
                            const preview = document.getElementById('avatar-preview');
                            const file = input.files[0];
                            const maxSize = 2 * 1024 * 1024; // 2MB

                            if (file) {
                                if (file.size > maxSize) {
                                    alert('Ukuran file terlalu besar. Maksimal 2MB.');
                                    input.value = ''; // Reset input
                                    return;
                                }

                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    preview.src = e.target.result;
                                }
                                reader.readAsDataURL(file);
                            }
                        }
                        </script>
                    </div>
                    <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
                        <button type="submit" name="update_profile" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="hidden sm:block" aria-hidden="true">
        <div class="py-5">
            <div class="border-t border-gray-200"></div>
        </div>
    </div>

    <div class="mt-10 sm:mt-0">
        <div class="md:grid md:grid-cols-3 md:gap-6">
            <div class="md:col-span-1">
                <div class="px-4 sm:px-0">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Keamanan</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Update password akun Anda.
                    </p>
                </div>
            </div>
            <div class="mt-5 md:mt-0 md:col-span-2">
                <?php if(isset($data['success_password'])): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline"><?= $data['success_password']; ?></span>
                    </div>
                <?php endif; ?>
                <?php if(isset($data['error_password'])): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline"><?= $data['error_password']; ?></span>
                    </div>
                <?php endif; ?>

                <form action="<?= BASEURL; ?>/user/settings" method="POST">
                    <div class="shadow overflow-hidden sm:rounded-md">
                        <div class="px-4 py-5 bg-white space-y-6 sm:p-6">
                            <div class="grid grid-cols-6 gap-6">
                                <div class="col-span-6 sm:col-span-4">
                                    <label for="current_password" class="block text-sm font-medium text-gray-700">Password Saat Ini</label>
                                    <input type="password" name="current_password" id="current_password" required class="mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-300 rounded-md px-3 py-2 border">
                                </div>

                                <div class="col-span-6 sm:col-span-4">
                                    <label for="new_password" class="block text-sm font-medium text-gray-700">Password Baru</label>
                                    <input type="password" name="new_password" id="new_password" required class="mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-300 rounded-md px-3 py-2 border">
                                    <p class="mt-1 text-xs text-gray-500">Minimal 6 karakter.</p>
                                </div>

                                <div class="col-span-6 sm:col-span-4">
                                    <label for="confirm_password" class="block text-sm font-medium text-gray-700">Konfirmasi Password Baru</label>
                                    <input type="password" name="confirm_password" id="confirm_password" required class="mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-300 rounded-md px-3 py-2 border">
                                </div>
                            </div>
                        </div>
                        <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
                            <button type="submit" name="change_password" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors">
                                Ubah Password
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
