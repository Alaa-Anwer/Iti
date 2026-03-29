<?php

namespace App\Http\Controllers;

use App\Services\PostService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function __construct(
        private readonly PostService $postService
    ) {}

    public function index(): View
    {
        return view('admin.pages.posts.index', [
            'posts' => $this->postService->all(),
        ]);
    }

    public function show($id): View|RedirectResponse
    {
        $post = $this->postService->findById($this->normalizeId($id));

        if (! $post) {
            return $this->redirectPostNotFound();
        }

        return view('admin.pages.posts.show', [
            'post' => $post,
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.posts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        $this->postService->create($validated);

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post created successfully.');
    }

    public function edit($id): View|RedirectResponse
    {
        $post = $this->postService->findById($this->normalizeId($id));

        if (! $post) {
            return $this->redirectPostNotFound();
        }

        return view('admin.pages.posts.edit', [
            'post' => $post,
        ]);
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        if (! $this->postService->update($this->normalizeId($id), $validated)) {
            return $this->redirectPostNotFound();
        }

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        if (! $this->postService->delete($this->normalizeId($id))) {
            return $this->redirectPostNotFound();
        }

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post deleted successfully.');
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'min:3'],
            'description' => ['required', 'min:5'],
        ];
    }

    private function redirectPostNotFound(): RedirectResponse
    {
        return redirect()
            ->route('admin.posts.index')
            ->with('error', 'Post not found.');
    }

    private function normalizeId(mixed $id): int
    {
        return max((int) $id, 0);
    }
}
