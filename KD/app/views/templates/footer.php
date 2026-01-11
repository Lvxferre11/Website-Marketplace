</main>

<footer class="bg-white border-t border-gray-100 mt-auto">
    <div class="max-w-7xl mx-auto py-12 px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="col-span-1 md:col-span-1">
                <div class="flex items-center gap-3 mb-6">
                    <span class="text-xl font-bold text-secondary tracking-tight">King Desain</span>
                </div>
                <p class="text-gray-500 text-sm leading-relaxed">
                    Platform premium untuk aset desain grafis berkualitas tinggi. Tingkatkan bisnis Anda dengan visual yang memukau.
                </p>
            </div>
            
            <div>
                <h3 class="text-xs font-bold text-gray-900 tracking-widest uppercase mb-4">Produk</h3>
                <ul class="space-y-3">
                    <li><a href="<?= BASEURL; ?>/product" class="text-sm text-gray-500 hover:text-primary transition-colors">Logo Premium</a></li>
                    <li><a href="<?= BASEURL; ?>/product" class="text-sm text-gray-500 hover:text-primary transition-colors">Poster & Flyer</a></li>
                    <li><a href="<?= BASEURL; ?>/product" class="text-sm text-gray-500 hover:text-primary transition-colors">Template UMKM</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-xs font-bold text-gray-900 tracking-widest uppercase mb-4">Perusahaan</h3>
                <ul class="space-y-3">
                    <li><a href="<?= BASEURL; ?>/page/about" class="text-sm text-gray-500 hover:text-primary transition-colors">Tentang Kami</a></li>
                    <li><a href="<?= BASEURL; ?>/career" class="text-sm text-gray-500 hover:text-primary transition-colors">Karir</a></li>
                    <li><a href="<?= BASEURL; ?>/blog" class="text-sm text-gray-500 hover:text-primary transition-colors">Blog</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-xs font-bold text-gray-900 tracking-widest uppercase mb-4">Bantuan</h3>
                <ul class="space-y-3">
                    <li><a href="<?= BASEURL; ?>/page/faq" class="text-sm text-gray-500 hover:text-primary transition-colors">FAQ</a></li>
                    <li><a href="<?= BASEURL; ?>/page/contact" class="text-sm text-gray-500 hover:text-primary transition-colors">Kontak</a></li>
                    <li><a href="<?= BASEURL; ?>/page/terms" class="text-sm text-gray-500 hover:text-primary transition-colors">Syarat & Ketentuan</a></li>
                </ul>
            </div>
        </div>
        <div class="mt-12 border-t border-gray-100 pt-8 flex flex-col md:flex-row justify-between items-center">
            <p class="text-sm text-gray-400">&copy; <?= date('Y'); ?> King Desain. All rights reserved.</p>
            <div class="flex space-x-6 mt-4 md:mt-0">
                <a href="javascript:void(0)" 
                   id="instagram-link"
                   class="text-gray-400 hover:text-gray-500 transition-colors"
                   role="link"
                   tabindex="0"
                   aria-label="Kunjungi Instagram King Desain">
                    <span class="sr-only">Instagram</span>
                    <svg class="h-5 w-5 cursor-pointer" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772 4.902 4.902 0 011.772-1.153c.636-.247 1.363-.416 2.427-.465 1.067-.047 1.407-.06 4.123-.06h.08zm3.543 1.998c-1.063-.049-1.791-.218-2.428-.465a3.032 3.032 0 00-1.097-.713 3.032 3.032 0 00-1.097.713c-.636.247-1.363.416-2.428.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987.012-4.043.06-1.064.049-1.791.218-2.428.465a3.032 3.032 0 00-1.097.713 3.032 3.032 0 00.713 1.097c.636.247 1.363.416 2.427.465 1.067.048 1.407.06 4.123.06h.08c2.643 0 2.987-.012 4.043-.06 1.064-.049 1.791-.218 2.427-.465a3.032 3.032 0 001.097-.713 3.032 3.032 0 00.713-1.097c.247-.636.416-1.363.465-2.427.048-1.067.06-1.407.06-4.123v-.08c0-2.643-.012-2.987-.06-4.043zM12 7a5 5 0 100 10 5 5 0 000-10zm0 1.833a3.167 3.167 0 110 6.334 3.167 3.167 0 010-6.334zM18.667 4.167a1.167 1.167 0 100 2.333 1.167 1.167 0 000-2.333z" clip-rule="evenodd" /></svg>
                </a>
            </div>
        </div>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const instagramLink = document.getElementById('instagram-link');
    const TARGET_URL = 'https://www.instagram.com/kingd.esain/';

    if (instagramLink) {
        function navigateToInstagram(e) {
            e.preventDefault(); // Mencegah perilaku default link
            try {
                // Navigasi ke URL target di tab yang sama
                window.location.href = TARGET_URL;
            } catch (err) {
                console.error('Navigasi gagal:', err);
                alert('Maaf, tidak dapat membuka tautan Instagram saat ini.');
            }
        }

        // Event Click
        instagramLink.addEventListener('click', navigateToInstagram);

        // Event Keyboard (Enter atau Spasi) untuk aksesibilitas
        instagramLink.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                navigateToInstagram(e);
            }
        });
    }
});
</script>

</body>
</html>
