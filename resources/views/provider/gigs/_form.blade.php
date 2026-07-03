<div class="mb-3">
  <label class="form-label">Gig title</label>
  <input type="text" name="title" value="{{ old('title', $gig->title ?? '') }}"
         class="form-control @error('title') is-invalid @enderror"
         placeholder="e.g. Professional Logo & Brand Identity Design" required>
  @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
  <label class="form-label">Category</label>
  <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
    <option value="">Select category</option>
    @foreach($categories as $c)
      <option value="{{ $c->id }}" @selected(old('category_id', $gig->category_id ?? '') == $c->id)>{{ $c->name }}</option>
    @endforeach
  </select>
  @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
  <label class="form-label">Description</label>
  <textarea name="description" rows="6" class="form-control @error('description') is-invalid @enderror"
            placeholder="Describe what you deliver, your process, and turnaround time…" required>{{ old('description', $gig->description ?? '') }}</textarea>
  @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-4">
  <label class="form-label">Price (TZS)</label>
  <input type="number" name="price" value="{{ old('price', $gig->price ?? '') }}"
         class="form-control @error('price') is-invalid @enderror" min="1000" step="500" required>
  <small class="form-hint">Pricing near your category's average improves your Price Fit score.</small>
  @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
