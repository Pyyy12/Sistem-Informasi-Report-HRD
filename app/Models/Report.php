<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang digunakan oleh model ini.
     * (Opsional jika nama tabel Anda adalah 'reports')
     */
    protected $table = 'reports';

    /**
     * Kolom yang dapat diisi secara massal.
     * Ini harus sesuai dengan kolom yang ada di file migration Anda.
     */
    protected $fillable = [
        'title',        // Judul Laporan
        'type',         // Jenis: absensi, payroll, kinerja, atau rekrutmen
        'report_date',  // Tanggal Laporan
        'file_path',    // Lokasi penyimpanan file di storage
        'description',  // Catatan tambahan (opsional)
    ];

    /**
     * Casting atribut.
     * Ini memastikan report_date diperlakukan sebagai objek tanggal.
     */
    protected $casts = [
        'report_date' => 'date',
    ];
}