<?php

namespace App\Controllers;

use App\Models\PostModel;

class PostController extends BaseController
{
    public function index()
    {
        $postModel = new PostModel();
        
        // Mengubah urutan: berdasarkan 'upload_date' secara Ascending (awal ke akhir)
        $data['posts'] = $postModel->orderBy('upload_date', 'ASC')->findAll();
        
        // Mengirim data $posts ke tampilan post_form
        return view('post_form', $data);
    }

    public function store()
    {
        $postModel = new PostModel();

        $data = [
            'post_url'         => $this->request->getPost('post_url'),
            'post_type'        => $this->request->getPost('post_type'),
            'post_theme'       => $this->request->getPost('post_theme'),
            'upload_date'      => $this->request->getPost('upload_date'),
            'duration_seconds' => $this->request->getPost('duration_seconds') ?: null,
            'views_count'      => $this->request->getPost('views_count'),
            'likes_count'      => $this->request->getPost('likes_count'),
            'comments_count'   => $this->request->getPost('comments_count'),
            'shares_count'     => $this->request->getPost('shares_count'),
            'reposts_count'    => $this->request->getPost('reposts_count'),
            'saves_count'      => $this->request->getPost('saves_count'),
            'profile_visits'   => $this->request->getPost('profile_visits'),
            'hook_type'        => $this->request->getPost('hook_type'),
            'audio_type'       => $this->request->getPost('audio_type'),
        ];

        $postModel->insert($data);
        return redirect()->to('/')->with('success', 'Data postingan berhasil disimpan!');
    }

    // Fungsi baru untuk menghapus data
    public function delete($id)
    {
        $postModel = new PostModel();
        $postModel->delete($id);
        
        return redirect()->to('/')->with('success', 'Data berhasil dihapus.');
    }
    
    public function analisis()
    {
        $postModel = new PostModel();

        // 1. Hitung Total Data Keseluruhan
        $totalData = $postModel->countAllResults();

        // 2. Hitung Data Tembus Target (> 200 Likes)
        $targetLikes = 200;
        $suksesData = $postModel->where('likes_count >=', $targetLikes)->countAllResults();

        // 3. Cari Rekor Likes Tertinggi
        $rekorRow = $postModel->selectMax('likes_count')->first();
        $rekorLikes = $rekorRow ? $rekorRow['likes_count'] : 0;

        // --- MENCARI POLA FYP (Dari Postingan yang sukses) ---
        
        // A. Mencari Format Tersukses
        $formatRow = $postModel->select('post_type, COUNT(post_type) as total')
                               ->where('likes_count >=', $targetLikes)
                               ->groupBy('post_type')
                               ->orderBy('total', 'DESC')
                               ->first();
        $formatSukses = $formatRow ? $formatRow['post_type'] : 'Belum Ada Data';

        // B. Mencari Hook Tersukses
        $hookRow = $postModel->select('hook_type, COUNT(hook_type) as total')
                             ->where('likes_count >=', $targetLikes)
                             ->groupBy('hook_type')
                             ->orderBy('total', 'DESC')
                             ->first();
        $hookSukses = $hookRow ? $hookRow['hook_type'] : 'Belum Ada Data';

        // C. Mencari Tema Tersukses
        $themeRow = $postModel->select('post_theme, COUNT(post_theme) as total')
                              ->where('likes_count >=', $targetLikes)
                              ->groupBy('post_theme')
                              ->orderBy('total', 'DESC')
                              ->first();
        $temaSukses = $themeRow ? $themeRow['post_theme'] : 'Belum Ada Data';

        // Kemas semua data untuk dikirim ke View
        $data = [
            'totalData'    => $totalData,
            'suksesData'   => $suksesData,
            'rekorLikes'   => $rekorLikes,
            'formatSukses' => $formatSukses,
            'hookSukses'   => $hookSukses,
            'temaSukses'   => $temaSukses
        ];

        return view('dashboard_analisis', $data); 
    }
}