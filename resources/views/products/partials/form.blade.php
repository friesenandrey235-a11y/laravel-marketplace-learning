<form method="POST" action="{{ $formAction }}">
    {{-- Browser forms only send GET or POST; Laravel uses hidden fields for CSRF protection and PUT. --}}
    @csrf
    @if ($isEditing)
        @method('PUT')
    @endif

    <div class="field">
        <label for="name">Product name</label>
        <input id="name" name="name" type="text" maxlength="160" value="{{ old('name', $product->name) }}" required aria-describedby="name-help" @if ($errors->has('name')) aria-invalid="true" @endif>
        <p class="field-help" id="name-help">The name buyers see in the catalog.</p>
        @error('name')
            <p class="field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="category_id">Category</label>
        <select id="category_id" name="category_id" required aria-describedby="category-help" @if ($errors->has('category_id')) aria-invalid="true" @endif>
            <option value="">Choose a category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <p class="field-help" id="category-help">A category can contain many products; this product belongs to one.</p>
        @error('category_id')
            <p class="field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="slug">URL slug</label>
        <input id="slug" name="slug" type="text" maxlength="180" value="{{ old('slug', $product->slug) }}" required aria-describedby="slug-help" @if ($errors->has('slug')) aria-invalid="true" @endif>
        <p class="field-help" id="slug-help">A unique URL-friendly name, such as <code>wireless-study-mouse</code>. This first version still opens listings by ID.</p>
        @error('slug')
            <p class="field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="8" maxlength="10000" required aria-describedby="description-help" @if ($errors->has('description')) aria-invalid="true" @endif>{{ old('description', $product->description) }}</textarea>
        <p class="field-help" id="description-help">Explain what the product is and who might find it useful.</p>
        @error('description')
            <p class="field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="field-grid">
        <div class="field">
            <label for="price">Price (USD)</label>
            <input id="price" name="price" type="number" min="0.01" step="0.01" value="{{ old('price', $product->price) }}" required aria-describedby="price-help" @if ($errors->has('price')) aria-invalid="true" @endif>
            <p class="field-help" id="price-help">Enter a positive amount with up to two decimal places.</p>
            @error('price')
                <p class="field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="stock">Units in stock</label>
            <input id="stock" name="stock" type="number" min="0" step="1" value="{{ old('stock', $product->stock ?? 0) }}" required aria-describedby="stock-help" @if ($errors->has('stock')) aria-invalid="true" @endif>
            <p class="field-help" id="stock-help">Stock is a whole number and can be zero.</p>
            @error('stock')
                <p class="field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="field checkbox-field">
        {{-- The hidden zero makes an unchecked checkbox send an explicit false value. --}}
        <input type="hidden" name="is_available" value="0">
        <input id="is_available" name="is_available" type="checkbox" value="1" @checked(old('is_available', $product->is_available ?? true))>
        <label for="is_available">Show as available</label>
        <p class="field-help">Clear this box to keep the listing in the catalog but mark it unavailable.</p>
        @error('is_available')
            <p class="field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-actions">
        <button class="button" type="submit">{{ $isEditing ? 'Save changes' : 'Create listing' }}</button>
        <a class="text-link" href="{{ $isEditing ? route('products.show', $product) : route('products.index') }}">Cancel</a>
    </div>
</form>
