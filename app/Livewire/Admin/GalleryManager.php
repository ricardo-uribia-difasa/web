<?php

namespace App\Livewire\Admin;

use App\Models\Gallery;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Galería')]
class GalleryManager extends Component
{
    use WithFileUploads;

    public bool $showModal = false;
    public bool $editing = false;
    public ?int $editingId = null;
    public string $typeFilter = '';

    public string $title = '';
    public string $description = '';
    public string $type = 'foto';
    public $file;
    public string $category = '';
    public bool $is_active = true;

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:foto,video,reel',
            'file' => $this->editing ? 'nullable|file|max:51200' : 'required|file|max:51200',
            'category' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ];
    }

    public function create()
    {
        $this->resetForm();
        $this->showModal = true;
        $this->editing = false;
    }

    public function edit(Gallery $gallery)
    {
        $this->editingId = $gallery->id;
        $this->title = $gallery->title;
        $this->description = $gallery->description ?? '';
        $this->type = $gallery->type;
        $this->category = $gallery->category ?? '';
        $this->is_active = $gallery->is_active;
        $this->file = null;
        $this->showModal = true;
        $this->editing = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'category' => $this->category,
            'is_active' => $this->is_active,
        ];

        if ($this->file) {
            $data['file_path'] = $this->file->store('gallery', 'public');
        }

        if ($this->editing && $this->editingId) {
            Gallery::find($this->editingId)->update($data);
            session()->flash('message', 'Elemento actualizado.');
        } else {
            Gallery::create($data);
            session()->flash('message', 'Elemento creado.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function delete(Gallery $gallery)
    {
        $gallery->delete();
        session()->flash('message', 'Elemento eliminado.');
    }

    public function resetForm()
    {
        $this->reset(['title', 'description', 'type', 'file', 'category', 'is_active', 'editingId']);
        $this->is_active = true;
        $this->type = 'foto';
    }

    public function render()
    {
        $query = Gallery::latest();

        if ($this->typeFilter) {
            $query->where('type', $this->typeFilter);
        }

        return view('livewire.admin.gallery-manager', [
            'items' => $query->get(),
        ]);
    }
}
