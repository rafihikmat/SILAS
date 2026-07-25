<?php
defined('BASEPATH') or exit('No direct script access allowed');

// Load model traits
require_once __DIR__ . '/traits/AdminPendaftarTrait.php';
require_once __DIR__ . '/traits/AdminPembayaranTrait.php';
require_once __DIR__ . '/traits/AdminPerpanjanganTrait.php';
require_once __DIR__ . '/traits/AdminManagementTrait.php';

/**
 * Admin_model
 *
 * Model utama admin yang mendelegasikan tanggung jawab ke traits modular:
 * - AdminPendaftarTrait   : Query & mutasi data pendaftar/pengguna
 * - AdminPembayaranTrait  : Verifikasi pembayaran, rekap, laporan
 * - AdminPerpanjanganTrait: Perpanjangan KTA, hitung expiry
 * - AdminManagementTrait  : CRUD akun admin
 *
 * Pengumuman dan Lokasi telah dipindahkan ke model tersendiri:
 * - Pengumuman_model
 * - Lokasi_model
 */
class Admin_model extends CI_Model
{
    use AdminPendaftarTrait;
    use AdminPembayaranTrait;
    use AdminPerpanjanganTrait;
    use AdminManagementTrait;
}
