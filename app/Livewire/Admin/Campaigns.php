<?php

namespace App\Livewire\Admin;

use App\Models\Campaign;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Campañas')]
class Campaigns extends Component
{
    use WithFileUploads;

    public bool $showModal = false;
    public bool $editing = false;
    public ?int $editingId = null;

    public string $name = '';
    public string $description = '';
    public string $type = 'descuento';
    public $discount_percentage = '';
    public string $start_date = '';
    public string $end_date = '';
    public $image;
    public bool $is_active = true;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:descuento,combo,temporada',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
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

    public function edit(Campaign $campaign)
    {
        $this->editingId = $campaign->id;
        $this->name = $campaign->name;
        $this->description = $campaign->description;
        $this->type = $campaign->type;
        $this->discount_percentage = $campaign->discount_percentage ?? '';
        $this->start_date = $campaign->start_date->format('Y-m-d');
        $this->end_date = $campaign->end_date->format('Y-m-d');
        $this->is_active = $campaign->is_active;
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
            'type' => $this->type,
            'discount_percentage' => $this->discount_percentage ?: null,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'is_active' => $this->is_active,
        ];

        if ($this->image) {
            $data['image'] = $this->image->store('campaigns', 'public');
        }

        if ($this->editing && $this->editingId) {
            Campaign::find($this->editingId)->update($data);
            session()->flash('message', 'Campaña actualizada.');
        } else {
            Campaign::create($data);
            session()->flash('message', 'Campaña creada.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function delete(Campaign $campaign)
    {
        $campaign->delete();
        session()->flash('message', 'Campaña eliminada.');
    }

    public function resetForm()
    {
        $this->reset(['name', 'description', 'type', 'discount_percentage', 'start_date', 'end_date', 'image', 'is_active', 'editingId']);
        $this->is_active = true;
        $this->type = 'descuento';
    }

    public function render()
    {
        return view('livewire.admin.campaigns', [
            'campaigns' => Campaign::latest()->get(),
        ]);
    }
}
