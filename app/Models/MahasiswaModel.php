<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table      = 'mahasiswa';
    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'nama',
        'nim',
        'prodi',
        'kampus',
        'angkatan',
        'email',
        'no_hp',
        'alamat'
    ];
}
