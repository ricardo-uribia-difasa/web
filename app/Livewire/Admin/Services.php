<?php

namespace App\Livewire\Admin;

use App\Models\Service;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Servicios')]
class Services extends Component
{
    use WithFileUploads;

    public bool $showModal = false;
    public bool $editing = false;
    public ?int $editingId = null;

    public string $name = '';
    public string $description = '';
    public $price = '';
    public $duration_minutes = 30;
    public $image;
    public bool $is_active = true;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ];
    }

    public function create()
    {
        $this->resetForm();
        $this->showModal = true;
        $this->editing = false;
    }

    public function edit(Service $service)
    {
        $this->editingId = $service->id;
        $this->name = $service->name;
        $this->description = $service->description;
        $this->price = $service->price;
        $this->duration_minutes = $service->duration_minutes;
        $this->is_active = $service->is_active;
        $this->image = null;
        $this->showModal = true;
        $this->editing = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'duration_minutes' => $this->duration_minutes,
            'is_active' => $this->is_active,
        ];

        if ($this->image) {
            $data['image'] = $this->image->store('services', 'public');
        }

        if ($this->editing && $this->editingId) {
            Service::find($this->editingId)->update($data);
            session()->flash('message', 'Servicio actualizado.');
        } else {
            Service::create($data);
            session()->flash('message', 'Servicio creado.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function delete(Service $service)
    {
        $service->delete();
        session()->flash('message', 'Servicio eliminado.');
    }

    public function resetForm()
    {
        $this->reset(['name', 'description', 'price', 'duration_minutes', 'image', 'is_active', 'editingId']);
        $this->is_active = true;
        $this->duration_minutes = 30;
    }

    public function render()
    {
        return view('livewire.admin.services', [
            'services' => Service::latest()->get(),
        ]);
    }
}
