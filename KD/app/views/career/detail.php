<div class="bg-gray-50 min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <a href="<?= BASEURL; ?>/career" class="text-gray-500 hover:text-primary mb-6 inline-flex items-center gap-2 font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar Karir
        </a>

        <?php if(isset($_GET['status']) && $_GET['status'] == 'applied'): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm" role="alert">
                <p class="font-bold">Terima Kasih!</p>
                <p>Lamaran Anda telah berhasil dikirim. Tim kami akan segera menghubungi Anda.</p>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
            <div class="p-8 border-b border-gray-100">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2 font-display"><?= $data['job']->title; ?></h1>
                        <div class="flex flex-wrap gap-4 text-sm text-gray-500">
                            <span class="bg-gray-100 px-3 py-1 rounded-full text-gray-700 font-medium"><?= $data['job']->department; ?></span>
                            <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg> <?= $data['job']->location; ?></span>
                            <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> <?= $data['job']->type; ?></span>
                        </div>
                    </div>
                    <a href="#apply-form" class="mt-4 md:mt-0 bg-primary text-white px-8 py-3 rounded-full font-bold hover:bg-primary-dark transition-all shadow-lg transform hover:-translate-y-1">
                        Lamar Sekarang
                    </a>
                </div>
            </div>
            
            <div class="p-8">
                <div class="prose max-w-none text-gray-600 space-y-8">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Deskripsi Pekerjaan</h3>
                        <div class="whitespace-pre-line"><?= $data['job']->description; ?></div>
                    </div>
                    
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Persyaratan</h3>
                        <div class="whitespace-pre-line"><?= $data['job']->requirements; ?></div>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Benefit</h3>
                        <div class="whitespace-pre-line"><?= $data['job']->benefits; ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Application Form -->
        <div id="apply-form" class="bg-white rounded-xl shadow-lg overflow-hidden p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Formulir Lamaran</h2>
            <form action="<?= BASEURL; ?>/career/apply/<?= $data['job']->id; ?>" method="POST" enctype="multipart/form-data" class="space-y-6 max-w-2xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="name" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon/WA <span class="text-red-500">*</span></label>
                    <input type="text" name="phone" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Upload CV (PDF) <span class="text-red-500">*</span></label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-primary transition-colors cursor-pointer bg-gray-50">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex text-sm text-gray-600 justify-center">
                                <label for="cv-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-primary hover:text-primary-dark focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary">
                                    <span>Upload file</span>
                                    <input id="cv-upload" name="cv" type="file" class="sr-only" required accept=".pdf">
                                </label>
                            </div>
                            <p class="text-xs text-gray-500">PDF up to 5MB</p>
                        </div>
                    </div>
                </div>

                <div class="text-center pt-4">
                    <button type="submit" class="w-full md:w-auto px-12 py-3 bg-primary text-white font-bold rounded-full hover:bg-primary-dark shadow-lg transition-all transform hover:-translate-y-1">
                        Kirim Lamaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
