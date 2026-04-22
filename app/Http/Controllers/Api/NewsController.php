<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\NewsService;

class NewsController extends Controller
{
    protected $newsService;

    public function __construct(NewsService $newsService)
    {
        $this->newsService = $newsService;
    }

    public function index()
    {
        $data = $this->newsService->getAll();

        return response()->json([
            'status' => true,
            'message' => 'Data berita berhasil diambil',
            'data' => $data
        ]);
    }

    public function show($id)
    {
        $news = $this->newsService->getById($id);

        if (!$news) {
            return response()->json([
                'status' => false,
                'message' => 'Berita tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail berita ditemukan',
            'data' => $news
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'category_id' => 'required'
        ]);

        $news = $this->newsService->create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Berita berhasil ditambahkan',
            'data' => $news
        ]);
    }

    public function update(Request $request, $id)
    {
        $news = $this->newsService->update($id, $request->all());

        if (!$news) {
            return response()->json([
                'status' => false,
                'message' => 'Berita tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Berita berhasil diupdate',
            'data' => $news
        ]);
    }

    public function destroy($id)
    {
        $news = $this->newsService->delete($id);

        if (!$news) {
            return response()->json([
                'status' => false,
                'message' => 'Berita tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Berita berhasil dihapus'
        ]);
    }
}
