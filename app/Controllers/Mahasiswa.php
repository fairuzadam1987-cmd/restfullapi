<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\MahasiswaModel;

class Mahasiswa extends ResourceController
{
    protected $modelName = MahasiswaModel::class;
    protected $format    = 'json';

    public function index()
    {
        return $this->respond($this->model->findAll(), 200);
    }

    public function show($id = null)
    {
        $row = $this->model->find($id);
        if (!$row) return $this->failNotFound('Mahasiswa tidak ditemukan');
        return $this->respond($row, 200);
    }

    public function create()
    {
        $payload = $this->request->getJSON(true) ?? $this->request->getPost();
        if (!$payload) return $this->failValidationErrors('Body kosong');

        $rules = [
            'nama'     => 'required|min_length[3]',
            'nim'      => 'required|min_length[5]|is_unique[mahasiswa.nim]',
            'prodi'    => 'required',
            'kampus'   => 'required',
            'angkatan' => 'required|integer'
        ];

        if (!$this->validateData($payload, $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $id = $this->model->insert($payload);
        return $this->respondCreated(['message' => 'Berhasil tambah', 'id' => $id]);
    }

    public function update($id = null)
    {
        if (!$this->model->find($id)) return $this->failNotFound('Mahasiswa tidak ditemukan');

        $payload = $this->request->getJSON(true) ?? $this->request->getRawInput();
        if (!$payload) return $this->failValidationErrors('Body kosong');

        if (isset($payload['nim'])) {
            $exists = $this->model->where('nim', $payload['nim'])->where('id !=', $id)->first();
            if ($exists) return $this->failValidationErrors(['nim' => 'NIM sudah dipakai']);
        }

        $this->model->update($id, $payload);
        return $this->respond(['message' => 'Berhasil update'], 200);
    }

    public function delete($id = null)
    {
        if (!$this->model->find($id)) return $this->failNotFound('Mahasiswa tidak ditemukan');

        $this->model->delete($id);
        return $this->respondDeleted(['message' => 'Berhasil hapus']);
    }
}
