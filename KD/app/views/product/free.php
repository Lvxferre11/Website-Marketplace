<div class="bg-white min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto text-center mb-12">
        <h1 class="text-4xl font-extrabold text-gray-900 font-display mb-4">Konten Gratis Spesial</h1>
        <p class="text-xl text-gray-500 max-w-2xl mx-auto">
            Unduh template dan aset desain gratis tanpa syarat. Bebas digunakan untuk kebutuhan personal maupun komersial.
        </p>
    </div>

    <div class="max-w-7xl mx-auto grid gap-8 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach($data['products'] as $product): ?>
        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
            <div class="relative h-56">
                <img class="w-full h-full object-cover" src="<?= $product->image_url ? BASEURL . '/uploads/' . $product->image_url : 'https://via.placeholder.com/400x300?text=No+Image'; ?>" alt="<?= $product->title; ?>">
                <div class="absolute top-4 right-4 bg-green-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-md">
                    FREE
                </div>
            </div>
            
            <div class="p-6">
                <p class="text-xs font-bold text-primary uppercase tracking-wide mb-2"><?= $product->category_name; ?></p>
                <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-1"><?= $product->title; ?></h3>
                <p class="text-gray-500 text-sm mb-6 line-clamp-2"><?= $product->description; ?></p>
                
                <div class="space-y-3">
                    <a href="<?= BASEURL; ?>/order/download_free/<?= $product->id; ?>" class="w-full flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-primary-dark transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Download Langsung
                    </a>
                    
                    <div class="grid grid-cols-2 gap-3">
                        <a href="<?= BASEURL; ?>/editor/<?= $product->id; ?>" class="flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                            <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            Edit
                        </a>
                        <a href="https://wa.me/6285804228735?text=Halo,%20saya%20ingin%20konsultasi%20tentang%20desain%20gratis%20<?= urlencode($product->title); ?>" target="_blank" class="flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-green-700 bg-white hover:bg-green-50 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.536 0 1.52 1.115 2.988 1.264 3.186.149.198 2.19 3.349 5.296 4.693 2.197.948 2.645.761 3.116.714.47-.048 1.506-.614 1.718-1.207.212-.594.212-1.103.149-1.207-.062-.104-.235-.166-.532-.314zM12 2C6.486 2 2 6.486 2 12c0 1.846.477 3.57 1.303 5.08L2.05 22l5.088-1.217C8.582 21.602 10.25 22 12 22c5.514 0 10-4.486 10-10S17.514 2 12 2z"/></svg>
                            Tanya
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
