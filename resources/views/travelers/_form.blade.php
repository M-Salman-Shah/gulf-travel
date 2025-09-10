<div class="card-header">
    <h2>Traveler info</h2>
</div>
<div class="card-body row">
    <div class="col-md-6 col-sm-12 mt-3">
        <label for="travelerName">Name</label>
        <input type="text" name="name" id="travelerName" class="form-control" value="{{ old('name', $traveler->name ?? '') }}"
               required>
        @error('name')
        <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 col-sm-12 mt-3">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" class="form-control"
               value="{{ old('email', $traveler->email ?? '') }}" required>
        @error('email')
        <div class="text-danger">{{ $message }}</div> @enderror
    </div>


    <div class="col-md-6 col-sm-12 mt-3">
        <label for="address">Address</label>
        <textarea name="address" id="address" class="form-control" required>{{ old('address', $traveler->address ?? '') }}</textarea>
        @error('address')
        <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 col-sm-12 mt-3">
        <label for="contact_no">Contact Number</label>
        <input type="text" name="contact_no" id="contact_no" class="form-control" value="{{ old('contact_no', $traveler->contact_no ?? '') }}" required>
        @error('contact_no')
        <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 col-sm-12 mt-3">
        <label for="website">Website</label>
        <input type="url" name="website" id="website" class="form-control" value="{{ old('website', $traveler->website ?? '') }}">
        @error('website')
        <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    @can('travelers.create')
        <div class="col-md-6 col-sm-12 mt-3">
            <label for="user_id">Admin</label>
            <select id="user_id" name="user_id" class="form-control select2">
                <option value="">Select Admin</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{($traveler->id??'') == $user->traveler_id ? 'selected' : ''}}>{{ $user->name }} ({{ $user->email }})</option>
                @endforeach
            </select>
            @error('user_id')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
    @endcan

    <div class="col-md-6 col-sm-12 mt-3">
        <label>Logo</label><br>
        @if(!empty($traveler?->logo))
            <img src="{{ asset(STORAGE . $traveler->logo) }}" width="60" class="mb-2" alt="logo_img"><br>
        @endif
        <input type="file" name="logo" class="form-control">
        @error('logo')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 col-sm-12 mt-3">
        <label>Signature</label><br>
        @if(!empty($traveler?->signature))
            <img src="{{ asset(STORAGE . $traveler->signature) }}" width="60" class="mb-2" alt="Signature"><br>
        @endif
        <input type="file" name="signature" class="form-control">
        @error('signature')
        <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 col-sm-12 mt-3">
        <label>Stamp</label><br>
        @if(!empty($traveler?->stamp))
            <img src="{{ asset(STORAGE . $traveler->stamp) }}" width="60" class="mb-2" alt="Stamp"><br>
        @endif
        <input type="file" name="stamp" class="form-control">
        @error('stamp')
        <div class="text-danger">{{ $message }}</div> @enderror
    </div>
</div>
