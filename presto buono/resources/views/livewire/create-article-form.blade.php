<form wire:submit.prevent="store" class="card p-4 shadow">

    <div class="mb-3">
        <label class="form-label">Titolo</label>
        <input type="text" class="form-control" wire:model="title">
        @error('title') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Descrizione</label>
        <textarea class="form-control" wire:model="description"></textarea>
        @error('description') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Prezzo</label>
        <input type="number" class="form-control" wire:model="price">
        @error('price') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Categoria</label>
        <select class="form-control" wire:model="category_id">
            <option value="">Seleziona categoria</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    <button class="btn btn-primary w-100 mt-3">
        Crea Annuncio
    </button>

    @if(session()->has('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

</form>