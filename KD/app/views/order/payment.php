<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow text-center">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Pembayaran DANA</h2>
        <p class="text-gray-500 mb-6">Order ID: #<?= $data['order']->order_number; ?></p>

        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
            <p class="text-sm text-blue-800 mb-2">Total yang harus dibayar:</p>
            <p class="text-3xl font-bold text-blue-900 mb-4">Rp <?= number_format($data['order']->total_amount); ?></p>
            
            <div class="flex justify-center mb-4">
                <!-- Placeholder for QR Code -->
                <div class="w-48 h-48 bg-white p-2 rounded shadow-sm border border-gray-200 flex items-center justify-center">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=085804228735" alt="QR DANA">
                </div>
            </div>
            
            <p class="text-sm text-gray-600 mb-1">Scan QR di atas atau transfer ke nomor:</p>
            <p class="text-lg font-bold text-gray-900">0858-0422-8735</p>
            <p class="text-xs text-gray-500">(a.n. King Desain)</p>
        </div>

        <div class="space-y-4">
            <a href="<?= BASEURL; ?>/order/verify_payment/<?= $data['order']->id; ?>" class="block w-full bg-primary text-white py-3 rounded-md font-bold hover:bg-primary-dark transition-colors shadow-lg">
                Saya Sudah Bayar (Simulasi Verifikasi)
            </a>
            
            <a href="https://wa.me/6285804228735?text=Halo%20Admin,%20saya%20sudah%20melakukan%20pembayaran%20untuk%20Order%20%23<?= $data['order']->order_number; ?>" target="_blank" class="block w-full border border-green-500 text-green-600 py-3 rounded-md font-medium hover:bg-green-50 transition-colors">
                Konfirmasi Manual via WhatsApp
            </a>
        </div>
    </div>
</div>
