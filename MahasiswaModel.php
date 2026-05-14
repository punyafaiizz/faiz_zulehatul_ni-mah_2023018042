<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table         = 'mahasiswa';
    protected $primaryKey    = 'id';

    // PERBAIKAN: allowedFields wajib ada agar insert() dan update() bisa bekerja
    protected $allowedFields = ['nama', 'prodi'];

    protected $useTimestamps = false;
}
