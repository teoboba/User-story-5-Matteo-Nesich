<?php

use App\Models\Announcement;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    public $title = '';

    public $price = '';

    public $description = '';

    public $category_id = '';

    public $photos = [];

    public $categories;

    public function mount()
    {
        $this->categories = Category::orderBy('name')->get();
    }

    public function save()
    {
        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['required', 'string', 'min:10'],
            'category_id' => ['required', 'exists:categories,id'],
            'photos' => ['nullable', 'array'],
            'photos.*' => ['image', 'max:2048'],
        ]);

        $announcement = Announcement::create([
            'title' => $validated['title'],
            'price' => $validated['price'],
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'user_id' => auth()->id(),
        ]);

        foreach ($this->photos as $photo) {
            $path = $photo->store('announcements', 'public');

            $announcement->images()->create([
                'path' => $path,
            ]);
        }

        $this->reset('title', 'price', 'description', 'category_id', 'photos');
        session()->flash('success', __('ui.ad_created'));
    }

    public function removePhoto($index)
    {
        unset($this->photos[$index]);
        $this->photos = array_values($this->photos);
    }
};
?>

<div class="form-shell">
    @if (session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    <form wire:submit="save" class="form">
        <label>
            {{ __('ui.title') }}
            <input type="text" wire:model.blur="title" placeholder="Es. Scrivania in legno">
            @error('title') <span class="error">{{ $message }}</span> @enderror
        </label>

        <label>
            {{ __('ui.price') }}
            <input type="number" step="0.01" min="0" wire:model.blur="price" placeholder="Es. 49.90">
            @error('price') <span class="error">{{ $message }}</span> @enderror
        </label>

        <label>
            {{ __('ui.category') }}
            <select wire:model.blur="category_id">
                <option value="">{{ __('ui.choose_category') }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id') <span class="error">{{ $message }}</span> @enderror
        </label>

        <label>
            {{ __('ui.description') }}
            <textarea rows="6" wire:model.blur="description" placeholder="Descrivi lo stato dell'oggetto e le informazioni utili"></textarea>
            @error('description') <span class="error">{{ $message }}</span> @enderror
        </label>

        <label>
            {{ __('ui.photos') }}
            <input type="file" wire:model="photos" accept="image/*" multiple>
            @error('photos.*') <span class="error">{{ $message }}</span> @enderror
        </label>

        @if ($photos)
            <div class="photo-preview-grid">
                @foreach ($photos as $index => $photo)
                    <div class="photo-preview-card">
                        <img src="{{ $photo->temporaryUrl() }}" alt="{{ __('ui.photo_preview') }}">
                        <button type="button" class="danger-button" wire:click="removePhoto({{ $index }})">
                            {{ __('ui.remove_photo') }}
                        </button>
                    </div>
                @endforeach
            </div>
        @endif

        <button type="submit" class="primary-button" wire:loading.attr="disabled">
            {{ __('ui.create_ad') }}
        </button>
    </form>
</div>
