<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    public function index()
    {
        return view('Mahasiswa/mahasiswa_view');
    }

    public function getData()
    {
        $model = new MahasiswaModel();
        $data  = $model->findAll();

        // PERBAIKAN: Gunakan setJSON() agar Content-Type otomatis application/json
        return $this->response->setJSON($data);
    }

    public function simpan()
    {
        $model = new MahasiswaModel();
        $model->insert([
            'nama'  => $this->request->getPost('nama'),
            'prodi' => $this->request->getPost('prodi'),
        ]);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Data berhasil disimpan'
        ]);
    }

    public function hapus($id)
    {
        $model = new MahasiswaModel();
        $model->delete($id);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
