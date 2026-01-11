<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Moderasi Ulasan</h1>

        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rating</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Komentar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach($data['reviews'] as $review): ?>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?= $review->product_title; ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $review->user_name; ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-yellow-500 font-bold"><?= $review->rating; ?>/5</td>
                        <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate" title="<?= $review->comment; ?>"><?= $review->comment; ?></td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                <?= $review->status == 'approved' ? 'bg-green-100 text-green-800' : 
                                   ($review->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); ?>">
                                <?= strtoupper($review->status); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <form action="<?= BASEURL; ?>/admin/reviews" method="POST" class="inline-flex gap-2">
                                <input type="hidden" name="review_id" value="<?= $review->id; ?>">
                                <?php if($review->status != 'approved'): ?>
                                    <button type="submit" name="status" value="approved" class="text-green-600 hover:text-green-900 font-bold">Terima</button>
                                <?php endif; ?>
                                <?php if($review->status != 'rejected'): ?>
                                    <button type="submit" name="status" value="rejected" class="text-red-600 hover:text-red-900">Tolak</button>
                                <?php endif; ?>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
