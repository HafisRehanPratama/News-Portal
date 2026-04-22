<?php

namespace App\Services;

use App\Models\News;

class NewsService
{
    public function getAll()
    {
        return News::latest()->get();
    }

    public function getById($id)
    {
        return News::find($id);
    }

    public function create($data)
    {
        return News::create($data);
    }

    public function update($id, $data)
    {
        $news = News::find($id);

        if ($news) {
            $news->update($data);
        }

        return $news;
    }

    public function delete($id)
    {
        $news = News::find($id);

        if ($news) {
            $news->delete();
        }

        return $news;
    }
}
