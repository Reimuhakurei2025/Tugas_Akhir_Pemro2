<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class WriterController extends Controller
{
    public function index()
    {
        $articles = Article::with('category')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('dashboards.writer', compact('articles'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('writer.articles.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'featured_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $imagePath = $request->file('featured_image')
            ? $request->file('featured_image')->store('articles', 'public')
            : null;

        Article::create([
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug($validated['title']),
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'],
            'featured_image' => $imagePath,
            'status' => 'draft',
            'published_at' => null,
        ]);

        return redirect()
            ->route('writer.dashboard')
            ->with('success', 'Artikel berhasil disimpan sebagai draft.');
    }

    public function edit(Article $article)
    {
        $this->authorizeArticle($article);

        abort_unless(
            in_array($article->status, ['draft', 'rejected'], true),
            403,
            'Artikel ini tidak dapat diedit pada status sekarang.'
        );

        $categories = Category::orderBy('name')->get();

        return view('writer.articles.edit', compact('article', 'categories'));
    }

    public function update(Request $request, Article $article)
    {
        $this->authorizeArticle($article);

        abort_unless(
            in_array($article->status, ['draft', 'rejected'], true),
            403,
            'Artikel ini tidak dapat diedit pada status sekarang.'
        );

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'featured_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $article->title = $validated['title'];
        $article->slug = $this->uniqueSlug(
            $validated['title'],
            $article->id
        );
        $article->category_id = $validated['category_id'];
        $article->excerpt = $validated['excerpt'] ?? null;
        $article->content = $validated['content'];

        if ($request->hasFile('featured_image')) {
            $newImage = $request->file('featured_image')
                ->store('articles', 'public');

            if ($article->featured_image) {
                \Illuminate\Support\Facades\Storage::disk('public')
                    ->delete($article->featured_image);
            }

            $article->featured_image = $newImage;
        }

        // Artikel yang ditolak kembali menjadi draft setelah diedit.
        if ($article->status === 'rejected') {
            $article->status = 'draft';
            $article->rejection_reason = null;
        }

        $article->save();

        return redirect()
            ->route('writer.dashboard')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article)
    {
        $this->authorizeArticle($article);

        abort_unless(
            in_array($article->status, ['draft', 'rejected'], true),
            403,
            'Hanya artikel draft atau rejected yang dapat dihapus.'
        );

        if ($article->featured_image) {
            \Illuminate\Support\Facades\Storage::disk('public')
                ->delete($article->featured_image);
        }

        $article->delete();

        return redirect()
            ->route('writer.dashboard')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    private function authorizeArticle(Article $article): void
    {
        abort_unless(
            $article->user_id === Auth::id(),
            403,
            'Anda tidak memiliki akses ke artikel ini.'
        );
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'artikel';
        $slug = $base;
        $number = 1;

        while (
            Article::where('slug', $slug)
            ->when($ignoreId, fn($query) => $query->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $base . '-' . $number;
            $number++;
        }

        return $slug;
    
    }
    
    public function submit(Article $article)
    {
        $this->authorizeArticle($article);

        abort_unless(
            in_array($article->status, ['draft', 'rejected'], true),
            403,
            'Artikel ini tidak dapat diajukan pada status sekarang.'
        );

        abort_unless(
            trim($article->title) !== '' &&
                trim($article->content) !== '',
            422,
            'Judul dan isi artikel wajib diisi.'
        );

        $article->status = 'pending';
        $article->rejection_reason = null;
        $article->published_at = null;
        $article->save();

        return redirect()
            ->route('writer.dashboard')
            ->with('success', 'Artikel berhasil diajukan untuk ditinjau Admin.');
    }
}