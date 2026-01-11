<div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
            Verifikasi Kode
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
            Kami telah mengirimkan kode 6 digit ke email Anda.
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
            <?php if(isset($_SESSION['flash_message'])): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline"><?= $_SESSION['flash_message']; ?></span>
                </div>
                <?php unset($_SESSION['flash_message']); ?>
            <?php endif; ?>

            <?php if(isset($data['error'])): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline"><?= $data['error']; ?></span>
                </div>
            <?php endif; ?>

            <form class="space-y-6" action="<?= BASEURL; ?>/auth/verify_code" method="POST">
                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700">
                        Kode Verifikasi
                    </label>
                    <div class="mt-1">
                        <input id="code" name="code" type="text" pattern="[0-9]*" maxlength="6" required class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm tracking-widest text-center text-xl">
                    </div>
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors">
                        Verifikasi
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    Tidak menerima kode? 
                    <a href="<?= BASEURL; ?>/auth/forgot_password" class="font-medium text-primary hover:text-primary-dark">
                        Kirim Ulang
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
