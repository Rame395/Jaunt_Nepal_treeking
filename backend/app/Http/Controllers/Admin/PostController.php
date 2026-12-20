<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesForms;
use App\Http\Controllers\Admin\Concerns\ProvidesSeoFields;
use App\Http\Controllers\Admin\Concerns\SanitizesRichText;
use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    use HandlesForms, ProvidesSeoFields, SanitizesRichText;

    public function index(): View
    {
        return view('admin.posts.index', ['posts' => Post::orderByDesc('published_at')->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.posts.form', ['post' => new Post(['is_published' => true, 'published_at' => today()])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $post = new Post;
        $post->fill($this->validated($request, $post))->save();

        return redirect()->route('admin.posts.index')->with('success', 'Post published.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $post->update($this->validated($request, $post));

        return redirect()->route('admin.posts.index')->with('success', 'Post updated.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Post::deleteUploadedImage($post->image);
        $post->delete();

        return back()->with('success', 'Post deleted.');
    }

    private function validated(Request $request, Post $post): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['nullable', 'string'],
            'published_at' => ['nullable', 'date'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,bmp,tif,tiff,svg,ico,svgz,avif,heic,heif', 'max:4096'],
            ...$this->seoRules(),
        ]);
        $data['slug'] = $this->uniqueSlug(Post::class, $data['title'], $post->id);
        $data['image'] = $this->storeImage($request, 'image', 'posts', $post->exists ? $post : null);
        $data['is_published'] = $request->boolean('is_published');
        $data['body'] = $this->sanitizeRichText($data['body'] ?? null);

        return $data;
    }
}
