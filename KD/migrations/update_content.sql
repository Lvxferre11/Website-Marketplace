-- 1. Hapus kategori 'illustrations' (akan otomatis menghapus produk terkait jika ada ON DELETE CASCADE)
-- Namun, untuk amannya kita hapus produk dulu jika foreign key constraint ketat
DELETE FROM products 
WHERE category_id IN (SELECT id FROM categories WHERE slug = 'illustrations');

DELETE FROM categories WHERE slug = 'illustrations';

-- 2. Update deskripsi kategori 'social-media' (jika ada deskripsi di tabel kategori, tapi struktur saat ini hanya nama & slug)
-- Kita asumsikan update dilakukan di kode tampilan (View) karena database categories hanya menyimpan nama/slug.
-- Jika ada tabel products yang spesifik "Template Sosial Media", kita bisa update deskripsi produknya.
-- Contoh update massal untuk produk dalam kategori social-media:

UPDATE products 
SET description = CONCAT(description, '\n\n[UMKM-friendly] Template ini dirancang khusus untuk kebutuhan UMKM. Fitur unggulan: mudah diedit, layout profesional, dan optimal untuk pemasaran produk. Cocok untuk usaha kuliner, fashion, dan jasa.')
WHERE category_id IN (SELECT id FROM categories WHERE slug = 'social-media');
