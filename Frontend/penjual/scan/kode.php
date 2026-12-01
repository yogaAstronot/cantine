<?php
// Format kode: angka depan harga + 2 huruf tengah nama + ProdukID
// Contoh: Kabel, 15000, ID 12 -> 1AB12
function buatKode(int $id, $harga, string $nama): string {
    $h = substr((string)(int)$harga, 0, 1);
    $n = strtoupper(preg_replace('/[^A-Za-z]/', '', $nama));
    $n = str_pad($n, 2, 'X');
    $mid = intdiv(strlen($n) - 2, 2);
    return $h . substr($n, $mid, 2) . $id;
}