<div class="bg-white min-h-screen">
    <!-- Hero Contact -->
    <div class="bg-secondary py-16">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
            <h1 class="text-3xl font-bold text-white mb-4 font-display">Hubungi Kami</h1>
            <p class="text-gray-300 max-w-2xl mx-auto">Kami siap membantu Anda. Silakan hubungi kami melalui formulir di bawah ini atau kunjungi kantor kami.</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 -mt-10 pb-16">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Contact Info -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white p-6 rounded-xl shadow-soft border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-4">Informasi Kontak</h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="bg-primary/10 p-2 rounded-lg text-primary">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Alamat</p>
                                <p class="text-sm text-gray-500"><?= $data['contact']->address ?? 'Jl. Desain Kreatif No. 10, Jakarta Selatan, Indonesia'; ?></p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="bg-primary/10 p-2 rounded-lg text-primary">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Telepon</p>
                                <p class="text-sm text-gray-500"><?= $data['contact']->phone ?? '+62 812 3456 7890'; ?></p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="bg-primary/10 p-2 rounded-lg text-primary">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Email</p>
                                <p class="text-sm text-gray-500"><?= $data['contact']->email ?? 'support@kingdesain.com'; ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- WhatsApp Button -->
                <div class="bg-green-50 p-6 rounded-xl shadow-soft border border-green-100 text-center">
                    <h3 class="font-bold text-green-800 mb-2">Konsultasi Cepat?</h3>
                    <p class="text-sm text-green-600 mb-4">Chat langsung dengan admin kami via WhatsApp.</p>
                    <a href="https://wa.me/6285804228735?text=Halo%20King%20Desain,%20saya%20ingin%20konsultasi%20tentang%20produk..." target="_blank" class="inline-flex items-center justify-center gap-2 bg-green-600 text-white px-6 py-3 rounded-full hover:bg-green-700 transition-colors w-full font-bold">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.536 0 1.52 1.115 2.988 1.264 3.186.149.198 2.19 3.349 5.296 4.693 2.197.948 2.645.761 3.116.714.47-.048 1.506-.614 1.718-1.207.212-.594.212-1.103.149-1.207-.062-.104-.235-.166-.532-.314zM12 2C6.486 2 2 6.486 2 12c0 1.846.477 3.57 1.303 5.08L2.05 22l5.088-1.217C8.582 21.602 10.25 22 12 22c5.514 0 10-4.486 10-10S17.514 2 12 2z"/></svg>
                        Chat WhatsApp
                    </a>
                </div>

                <?php if(isset($data['contact']->operating_hours)): ?>
                <div class="bg-white p-6 rounded-xl shadow-soft border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-4">Jam Operasional</h3>
                    <p class="text-sm text-gray-500"><?= $data['contact']->operating_hours; ?></p>
                </div>
                <?php endif; ?>
            </div>

            <!-- Contact Form -->
            <div class="lg:col-span-2">
                <div class="bg-white p-8 rounded-xl shadow-soft border border-gray-100 h-full">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Kirim Pesan Konsultasi</h2>
                    
                    <?php if(isset($data['success'])): ?>
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                            <?= $data['success']; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(isset($data['error'])): ?>
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                            <?= $data['error']; ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= BASEURL; ?>/page/contact" method="POST" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                <input type="text" name="name" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp</label>
                                <input type="tel" name="phone" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pertanyaan / Pesan</label>
                            <textarea name="message" rows="5" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors" required placeholder="Tuliskan pertanyaan atau kebutuhan desain Anda..."></textarea>
                        </div>
                        <button type="submit" class="bg-primary text-white px-8 py-3 rounded-lg hover:bg-primary-dark transition-colors font-medium w-full md:w-auto">
                            Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <?php if(isset($data['contact']->map_embed_code)): ?>
        <div class="mt-8 rounded-xl overflow-hidden shadow-soft h-96">
            <?= $data['contact']->map_embed_code; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
