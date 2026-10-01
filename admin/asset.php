<?php
/**
 * HELPER ASSET FINAL
 * ==================
 * - Cocok untuk Hostinger
 * - Project di ROOT folder: public_html
 * - Folder uploads langsung berisi file (tanpa subfolder)
 * - Database menyimpan path RELATIF
 *   contoh: uploads/abc123.jpg
 */

require_once 'auth.php';
require_once 'config.php';

function asset(?string $path): string
{
    // Jika kosong, kembalikan string kosong (hindari error <img>)
    if (empty($path)) {
        return '';
    }

    // Pastikan tidak ada slash ganda di awal
    $path = ltrim($path, '/');

    // Deteksi protocol
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        ? 'https'
        : 'http';

    // Domain
    $host = $_SERVER['HTTP_HOST'];

    // PERUBAHAN PENTING: Hapus /safesiaga/ dan ganti dengan /
    // Karena project Anda ada di root public_html
    return $protocol . '://' . $host . '/' . $path;
}