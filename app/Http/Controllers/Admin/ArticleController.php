<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fafra\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index()
    {
        return view('admin.fafra.articles', ['articles' => Article::latest()->paginate(20), 'edit' => Article::find(request('edit'))]);
    }

    public function store(Request $request)
    {
        $data = $this->data($request, new Article);
        Article::create($data + ['slug' => Str::slug($data['title']).'-'.Str::lower(Str::random(4))]);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel disimpan.');
    }

    public function update(Request $request, Article $article)
    {
        $article->update($this->data($request, $article));

        return redirect()->route('admin.articles.index')->with('success', 'Artikel diperbarui.');
    }

    public function destroy(Article $article)
    {
        $article->delete();

        return back()->with('success', 'Artikel dihapus.');
    }

    private function data(Request $request, Article $article): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:160', 'category' => 'nullable|string|max:60', 'excerpt' => 'nullable|string|max:300',
            'body' => 'required|string|max:30000', 'image' => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('image')) {
            if ($article->image && ! str_starts_with($article->image, 'img/')) {
                Storage::disk('public')->delete($article->image);
            }
            $data['image'] = $request->file('image')->store('articles', 'public');
        } else {
            unset($data['image']);
        }
        $data['published_at'] = $request->boolean('publish') ? ($article->published_at ?? now()) : null;

        return $data;
    }
}
