<?php

namespace App\Livewire\Admin;

use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Productos')]
class Products extends Component
{
    use WithFileUploads;

    public bool $showModal = false;
    public bool $editing = false;
    public ?int $editingId = null;

    public string $name = '';
    public string $description = '';
    public $price = '';
    public $image;
    public bool $is_active = true;
    public bool $has_promotion = false;
    public $promotion_price = '';

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
            'has_promotion' => 'boolean',
            'promotion_price' => 'nullable|numeric|min:0',
        ];
    }

    public function create()
    {
        $this->resetForm();
        $this->showModal = true;
        $this->editing = false;
    }

    public function edit(Product $product)
    {
        $this->editingId = $product->id;
        $this->name = $product->name;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->is_active = $product->is_active;
        $this->has_promotion = $product->has_promotion;
        $this->promotion_price = $product->promotion_price ?? '';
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
            'is_active' => $this->is_active,
            'has_promotion' => $this->has_promotion,
            'promotion_price' => $this->has_promotion ? $this->promotion_price : null,
        ];

        if ($this->image) {
            $data['image'] = $this->image->store('products', 'public');
        }

        if ($this->editing && $this->editingId) {
            Product::find($this->editingId)->update($data);
            session()->flash('message', 'Producto actualizado.');
        } else {
            Product::create($data);
            session()->flash('message', 'Producto creado.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function delete(Product $product)
    {
        $product->delete();
        session()->flash('message', 'Producto eliminado.');
    }

    public function resetForm()
    {
        $this->reset(['name', 'description', 'price', 'image', 'is_active', 'has_promotion', 'promotion_price', 'editingId']);
        $this->is_active = true;
        $this->has_promotion = false;
    }

    public function render()
    {
        return view('livewire.admin.products', [
            'products' => Product::latest()->get(),
        ]);
    }
}
