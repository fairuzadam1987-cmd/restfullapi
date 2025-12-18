<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class MahasiswaWeb extends BaseController
{
    public function index()
    {
        $model = new MahasiswaModel();

        $data = [
            'title' => 'Data Mahasiswa',
            'rows'  => $model->orderBy('id', 'DESC')->findAll(),
        ];

        return view('mahasiswa_web', $data);
    }
}
