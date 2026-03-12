<?php

namespace App\Livewire\Admin;

use App\Models\BarbershopSetting;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Configuración')]
class Settings extends Component
{
    use WithFileUploads;

    public string $shop_name = '';
    public string $font_family = 'Inter';
    public string $theme = 'dark';
    public string $primary_color = '#f59e0b';
    public $logo;
    public ?string $current_logo = null;

    public array $availableFonts = [
        'Inter' => 'Inter (Moderna)',
        'Playfair Display' => 'Playfair Display (Elegante)',
        'Roboto' => 'Roboto (Limpia)',
        'Oswald' => 'Oswald (Bold)',
        'Montserrat' => 'Montserrat (Geométrica)',
        'Lora' => 'Lora (Serif Clásica)',
        'Poppins' => 'Poppins (Redondeada)',
        'Bebas Neue' => 'Bebas Neue (Impactante)',
    ];

    public function mount(): void
    {
        $settings = BarbershopSetting::current();
        $this->shop_name = $settings->shop_name;
        $this->font_family = $settings->font_family;
        $this->theme = $settings->theme;
        $this->primary_color = $settings->primary_color;
        $this->current_logo = $settings->logo_url;
    }

    public function save(): void
    {
        $this->validate([
            'shop_name' => 'required|string|max:100',
            'font_family' => 'required|string',
            'theme' => 'required|in:dark,light',
            'primary_color' => 'required|string|max:7',
            'logo' => 'nullable|image|max:2048',
        ]);

        $settings = BarbershopSetting::first() ?? new BarbershopSetting();
        $settings->shop_name = $this->shop_name;
        $settings->font_family = $this->font_family;
        $settings->theme = $this->theme;
        $settings->primary_color = $this->primary_color;

        if ($this->logo) {
            $settings->logo_path = $this->logo->store('logos', 'public');
        }

        $settings->save();
        BarbershopSetting::clearCache();

        $this->current_logo = $settings->logo_url;

        session()->flash('success', 'Configuración guardada correctamente.');
        $this->dispatch('settings-updated');
    }

    public function removeLogo(): void
    {
        $settings = BarbershopSetting::first();
        if ($settings && $settings->logo_path) {
            Storage::disk('public')->delete($settings->logo_path);
            $settings->logo_path = null;
            $settings->save();
            BarbershopSetting::clearCache();
            $this->current_logo = null;
        }
    }

    public function render()
    {
        return view('livewire.admin.settings');
    }
}
