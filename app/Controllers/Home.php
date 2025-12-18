<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Home extends BaseController
{
    public function index()
    {
        $model = new MahasiswaModel();

        return view('index', [
            'mahasiswa' => $model->findAll()
        ]);
    }
}
