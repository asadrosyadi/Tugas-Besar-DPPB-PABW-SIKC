<input type="text" name="name" class="form-control" value="{{ $penginapan->name }}" required>
<textarea name="description" class="form-control" rows="3">{{ $penginapan->description }}</textarea>
<input type="text" name="location" class="form-control" value="{{ $penginapan->location }}" required>
<input type="text" name="facilities" class="form-control" value="{{ $penginapan->facilities }}">
<input type="file" name="image" class="form-control">
<input type="checkbox" name="is_active" class="form-check-input" {{ $penginapan->is_active ? 'checked' : '' }}>
