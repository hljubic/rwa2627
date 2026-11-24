@csrf

<label for="first_name">Ime</label>
<input type="text" id="first_name" name="first_name"
       value="{{ old('first_name', $author->first_name) }}"
       @error('first_name') aria-invalid="true" @enderror>
@error('first_name') <small>{{ $message }}</small> @enderror

<label for="last_name">Prezime</label>
<input type="text" id="last_name" name="last_name"
       value="{{ old('last_name', $author->last_name) }}"
       @error('last_name') aria-invalid="true" @enderror>
@error('last_name') <small>{{ $message }}</small> @enderror

<label for="email">E-mail (nije obavezan)</label>
<input type="email" id="email" name="email"
       value="{{ old('email', $author->email) }}"
       @error('email') aria-invalid="true" @enderror>
@error('email') <small>{{ $message }}</small> @enderror

<label for="birth_year">Godina rođenja</label>
<input type="number" id="birth_year" name="birth_year"
       value="{{ old('birth_year', $author->birth_year) }}"
       @error('birth_year') aria-invalid="true" @enderror>
@error('birth_year') <small>{{ $message }}</small> @enderror

<label for="bio">Biografija</label>
<textarea id="bio" name="bio" rows="4"
          @error('bio') aria-invalid="true" @enderror>{{ old('bio', $author->bio) }}</textarea>
@error('bio') <small>{{ $message }}</small> @enderror

<input type="hidden" name="is_active" value="0">
<label>
    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $author->is_active))>
    Aktivan autor
</label>
