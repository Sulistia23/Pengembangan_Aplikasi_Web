<?php

namespace App\Controllers;

class Home extends BaseController
{
    // HOMEPAGE (SUDAH DINAMIS + FILTER KATEGORI)
    public function index()
    {
        $postModel = new \App\Models\PostModel();

        $category = $this->request->getGet('category');

        if ($category) {
            $data['posts'] = $postModel->where('category', $category)->findAll();
        } else {
            $data['posts'] = $postModel->findAll();
        }

        return view('home', $data);
    }

    // OPTIONAL (boleh dihapus kalau tidak dipakai)
    public function rumahAdat()
    {
        $postModel = new \App\Models\PostModel();

        $category = $this->request->getGet('category');

        if ($category) {
            $data['posts'] = $postModel->where('category', $category)->findAll();
        } else {
            $data['posts'] = $postModel->findAll();
        }

        return view('rumah_adat_home', $data);
    }
}