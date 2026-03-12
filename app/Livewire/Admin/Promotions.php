<?php

namespace App\Livewire\Admin;

use App\Models\Promotion;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Promociones')]
class Promotions extends Component
{
    use WithFileUploads;

    public bool $showModal = false;
    public bool $editing = false;
    public ?int $editingId = null;

    public string $title = '';
    public string $description = '';
    public string $type = 'porcentaje';
    public $discount_percentage = '';
    public $discount_amount = '';
    public string $start_date = '';
    public string $end_date = '';
    public $image;
    public bool $is_active = true;

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:porcentaje,monto_fijo,combo',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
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

    public function edit(Promotion $promotion)
    {
        $this->editingId = $promotion->id;
        $this->title = $promotion->title;
        $this->description = $promotion->description;
        $this->type = $promotion->type;
        $this->discount_percentage = $promotion->discount_percentage ?? '';
        $this->discount_amount = $promotion->discount_amount ?? '';
        $this->start_date = $promotion->start_date->format('Y-m-d');
        $this->end_date = $promotion->end_date->format('Y-m-d');
        $this->is_active = $promotion->is_active;
        $this->image = null;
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
            'discount_percentage' => $this->type === 'porcentaje' ? $this->discount_percentage : null,
            'discount_amount' => $this->type === 'monto_fijo' ? $this->discount_amount : null,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'is_active' => $this->is_active,
        ];

        if ($this->image) {
            $data['image'] = $this->image->store('promotions', 'public');
        }

        if ($this->editing && $this->editingId) {
            Promotion::find($this->editingId)->update($data);
            session()->flash('message', 'Promoción actualizada.');
        } else {
            Promotion::create($data);
            session()->flash('message', 'Promoción creada.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function delete(Promotion $promotion)
    {
        $promotion->delete();
        session()->flash('message', 'Promoción eliminada.');
    }

    public function resetForm()
    {
        $this->reset(['title', 'description', 'type', 'discount_percentage', 'discount_amount', 'start_date', 'end_date', 'image', 'is_active', 'editingId']);
        $this->is_active = true;
        $this->type = 'porcentaje';
    }

    public function render()
    {
        return view('livewire.admin.promotions', [
            'promotions' => Promotion::latest()->get(),
        ]);
    }
}
