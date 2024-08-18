<!-- resources/views/xyz/form.blade.php -->

@csrf

<!-- Boolean Input -->
<div>
    <label for="is_active">Is Active:</label>
    <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $xyz->is_active ?? '') ? 'checked' : '' }}>
</div>

<!-- Very Large Text Input -->
<div>
    <label for="description">Description:</label>
    <textarea id="description" name="description" rows="10" cols="30">{{ old('description', $xyz->description ?? '') }}</textarea>
</div>

<!-- JSON Data Input -->
<div>
    <label for="json_data">JSON Data:</label>
    <textarea type="json" id="json_data" name="json_data" rows="10" cols="30" value="{{ old('json_data', $xyz->json_data ?? '') }}">{{ old('json_data', $xyz->json_data ?? '') }}</textarea>
</div>
