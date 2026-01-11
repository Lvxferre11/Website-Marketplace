<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Konsultasi Masuk</h1>

        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <ul class="divide-y divide-gray-200">
                <?php foreach($data['consultations'] as $consultation): ?>
                <li class="p-6 hover:bg-gray-50 <?= $consultation->status == 'new' ? 'bg-blue-50' : ''; ?>">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-lg font-medium text-gray-900"><?= $consultation->name; ?></h3>
                                <?php if($consultation->status == 'new'): ?>
                                    <span class="bg-blue-100 text-blue-800 text-xs px-2 py-0.5 rounded-full">Baru</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-sm text-gray-500 mt-1">
                                <span class="font-medium">Tel:</span> <a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $consultation->phone)); ?>" target="_blank" class="text-green-600 hover:underline"><?= $consultation->phone; ?></a>
                                <span class="mx-2">•</span>
                                <?= date('d M Y H:i', strtotime($consultation->created_at)); ?>
                            </p>
                            <div class="mt-3 text-gray-700 bg-gray-50 p-3 rounded border border-gray-200">
                                <?= nl2br(htmlspecialchars($consultation->message)); ?>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $consultation->phone)); ?>?text=Halo%20<?= urlencode($consultation->name); ?>,%20terima%20kasih%20telah%20menghubungi%20King%20Desain." target="_blank" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700">
                                Balas via WA
                            </a>
                            <?php if($consultation->status == 'new'): ?>
                                <a href="<?= BASEURL; ?>/admin/mark_consultation_read/<?= $consultation->id; ?>" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                    Tandai Dibaca
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
