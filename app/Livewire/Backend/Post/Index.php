<?php

namespace App\Livewire\Backend\Post;

use App\Livewire\Backend\Concerns\SelectsImage;
use App\Models\Image;
use App\Models\Post;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination, SelectsImage;

    public $page = "Post", $search = "", $deleteId, $showForm = false;
    public $postId, $title, $slug, $category, $excerpt, $body, $is_published = true, $published_at;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatedTitle($value)
    {
        if (!$this->postId) {
            $this->slug = Str::slug($value);
        }
    }

    public function resetFields()
    {
        $this->reset(['postId', 'title', 'slug', 'category', 'excerpt', 'body', 'published_at']);
        $this->is_published = true;
        $this->resetImage();
        $this->resetValidation();
        $this->dispatch('post-body-reset');
    }

    public function create()
    {
        $this->resetFields();
        $this->showForm = true;
    }

    public function cancel()
    {
        $this->resetFields();
        $this->showForm = false;
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $this->postId = $post->id;
        $this->title = $post->title;
        $this->slug = $post->slug;
        $this->category = $post->category;
        $this->excerpt = $post->excerpt;
        $this->body = $post->body;
        $this->image = $post->image;
        $this->is_published = $post->is_published;
        $this->published_at = $post->published_at?->format('Y-m-d\TH:i');
        $this->showForm = true;
    }

    public function store()
    {
        $data = $this->validate([
            'title' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:255', Rule::unique('posts', 'slug')->ignore($this->postId)],
            'category' => 'nullable|string|max:100',
            'excerpt' => 'nullable|string|max:500',
            'body' => 'required|string',
            'image' => 'nullable|string',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
        ]);
        $data['slug'] = Str::slug($data['slug']);
        $data['image'] = $data['image'] ?: null;
        $data['published_at'] = $data['published_at'] ?: now();

        if ($this->postId) {
            Post::findOrFail($this->postId)->update($data);
            $msg = 'updated';
        } else {
            Post::create($data);
            $msg = 'created';
        }

        $this->cancel();
        $this->dispatch('alert', ['type' => 'success', 'message' => $this->page . " has been $msg successfully!"]);
    }

    public function getDeleteId($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        Post::find($this->deleteId)?->delete();
        $this->dispatch('alert', ['type' => 'success', 'message' => $this->page . ' has been deleted successfully!']);
    }

    public function render()
    {
        return view('livewire.backend.post.index', [
            'posts' => Post::when($this->search, fn($q) => $q->where('title', 'like', "%{$this->search}%"))
                ->orderByDesc('id')->paginate(12),
            'images' => Image::orderBy('id', 'DESC')->paginate(12, ['*'], 'mediaPage'),
        ]);
    }
}
