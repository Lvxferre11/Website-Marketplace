<div class="bg-gray-50 min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-extrabold text-gray-900 font-display mb-4">Bergabung dengan Tim Kami</h1>
            <p class="text-xl text-gray-500 max-w-2xl mx-auto">
                Temukan peluang karir impian Anda dan bertumbuh bersama King Desain.
            </p>
        </div>

        <!-- Filter (Simplified) -->
        <div class="bg-white p-4 rounded-lg shadow-sm mb-8 flex flex-col md:flex-row gap-4 items-center justify-between">
            <div class="text-gray-700 font-medium">Filter Pekerjaan:</div>
            <div class="flex gap-4 w-full md:w-auto">
                <select class="border-gray-300 rounded-md text-sm focus:ring-primary focus:border-primary">
                    <option>Semua Departemen</option>
                    <option>Engineering</option>
                    <option>Design</option>
                    <option>Marketing</option>
                </select>
                <select class="border-gray-300 rounded-md text-sm focus:ring-primary focus:border-primary">
                    <option>Semua Lokasi</option>
                    <option>Remote</option>
                    <option>Jakarta</option>
                    <option>Bandung</option>
                </select>
            </div>
        </div>

        <?php if(empty($data['jobs'])): ?>
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <p class="text-gray-500 text-lg">Saat ini belum ada lowongan pekerjaan yang tersedia.</p>
                <p class="text-gray-400 mt-2">Silakan cek kembali nanti.</p>
            </div>
        <?php else: ?>
            <div class="grid gap-6">
                <?php foreach($data['jobs'] as $job): ?>
                <div class="bg-white rounded-lg shadow-soft hover:shadow-md transition-shadow p-6 flex flex-col md:flex-row justify-between items-start md:items-center border-l-4 border-primary">
                    <div class="mb-4 md:mb-0">
                        <h3 class="text-xl font-bold text-gray-900 mb-1"><?= $job->title; ?></h3>
                        <div class="flex flex-wrap gap-3 text-sm text-gray-500">
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                <?= $job->department; ?>
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <?= $job->location; ?>
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <?= $job->type; ?>
                            </span>
                        </div>
                    </div>
                    <a href="<?= BASEURL; ?>/career/detail/<?= $job->id; ?>" class="px-6 py-2 bg-white border border-primary text-primary font-bold rounded-full hover:bg-primary hover:text-white transition-colors">
                        Lihat Detail
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Recruitment Process -->
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-900 mb-8 text-center">Proses Rekrutmen</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white p-6 rounded-lg shadow-sm text-center relative">
                    <div class="w-10 h-10 bg-primary text-white rounded-full flex items-center justify-center font-bold mx-auto mb-4 text-lg">1</div>
                    <h3 class="font-bold text-gray-900 mb-2">Aplikasi Online</h3>
                    <p class="text-sm text-gray-500">Kirim CV dan portofolio Anda melalui website ini.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm text-center relative">
                    <div class="w-10 h-10 bg-primary text-white rounded-full flex items-center justify-center font-bold mx-auto mb-4 text-lg">2</div>
                    <h3 class="font-bold text-gray-900 mb-2">Review & Screening</h3>
                    <p class="text-sm text-gray-500">Tim HR akan mereview kualifikasi Anda.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm text-center relative">
                    <div class="w-10 h-10 bg-primary text-white rounded-full flex items-center justify-center font-bold mx-auto mb-4 text-lg">3</div>
                    <h3 class="font-bold text-gray-900 mb-2">Interview</h3>
                    <p class="text-sm text-gray-500">Wawancara user dan teknikal.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm text-center relative">
                    <div class="w-10 h-10 bg-primary text-white rounded-full flex items-center justify-center font-bold mx-auto mb-4 text-lg">4</div>
                    <h3 class="font-bold text-gray-900 mb-2">Offering</h3>
                    <p class="text-sm text-gray-500">Selamat bergabung dengan King Desain!</p>
                </div>
            </div>
        </div>
    </div>
</div>
