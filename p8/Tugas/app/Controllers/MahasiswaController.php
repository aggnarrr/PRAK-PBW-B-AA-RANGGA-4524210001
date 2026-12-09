<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class MahasiswaController extends BaseController
{
    private function validationRules(?int $id = null): array
    {
        $nimUnique = $id === null
            ? 'is_unique[mahasiswa.nim]'
            : "is_unique[mahasiswa.nim,id,{$id}]";

        return [
            'nim'   => ['label' => 'NIM', 'rules' => 'required|min_length[8]|max_length[15]|' . $nimUnique],
            'nama'  => ['label' => 'Nama', 'rules' => 'required|min_length[3]'],
            'prodi' => ['label' => 'Program Studi', 'rules' => 'required'],
            'ipk'   => ['label' => 'IPK', 'rules' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[4]'],
        ];
    }

    public function index()
    {
        $model = new MahasiswaModel();
        return view('mahasiswa/index', ['mahasiswa' => $model->findAll()]);
    }

    public function create()
    {
        return view('mahasiswa/create');
    }

    public function store()
    {
        if (! $this->validate($this->validationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new MahasiswaModel())->insert([
            'nim'   => trim($this->request->getPost('nim')),
            'nama'  => trim($this->request->getPost('nama')),
            'prodi' => trim($this->request->getPost('prodi')),
            'ipk'   => $this->request->getPost('ipk'),
        ]);

        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $mahasiswa = (new MahasiswaModel())->find($id);
        if ($mahasiswa === null) {
            return redirect()->to('/mahasiswa')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        return view('mahasiswa/edit', ['mahasiswa' => $mahasiswa]);
    }

    public function update($id)
    {
        $model = new MahasiswaModel();
        if ($model->find($id) === null) {
            return redirect()->to('/mahasiswa')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        if (! $this->validate($this->validationRules((int) $id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'nim'   => trim($this->request->getPost('nim')),
            'nama'  => trim($this->request->getPost('nama')),
            'prodi' => trim($this->request->getPost('prodi')),
            'ipk'   => $this->request->getPost('ipk'),
        ]);

        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function delete($id)
    {
        $model = new MahasiswaModel();
        if ($model->find($id) === null) {
            return redirect()->to('/mahasiswa')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $model->delete($id);
        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
