<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WellnessArticle;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WellnessArticleController extends Controller
{
    public function index()
    {
        return WellnessArticle::with('user')->latest()->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required',
            'content' => 'required'
        ]);

        $article = WellnessArticle::create([
            'title'   => $request->title,
            'slug'    => Str::slug($request->title),
            'content' => $request->content,
            'user_id' => auth()->id()
        ]);

        return response()->json($article, 201);
    }

    public function show($slug)
    {
        return WellnessArticle::where('slug', $slug)
            ->with('user')
            ->firstOrFail();
    }

    public function update(Request $request, $slug)
    {
        $article = WellnessArticle::where('slug', $slug)->firstOrFail();
        $article->update($request->only('title','content'));

        return response()->json($article);
    }

    public function destroy($slug)
    {
        WellnessArticle::where('slug', $slug)->delete();
        return response()->json(['message' => 'Artikel dihapus']);
    }
}
