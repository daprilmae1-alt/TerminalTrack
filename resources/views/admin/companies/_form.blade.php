{{-- Gigamit sa create ug edit. $company = Company model (edit) o wala (create). --}}
@php $c = $company ?? null; @endphp

<div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1rem;">
    <div class="tt-field" style="grid-column:1/-1;">
        <label for="name">Company Name</label>
        <input type="text" id="name" name="name" class="tt-input" value="{{ old('name', $c?->name) }}" required>
        @error('name') <small style="color:#b3261e;">{{ $message }}</small> @enderror
    </div>

    <div class="tt-field">
        <label for="contact_person">Contact Person</label>
        <input type="text" id="contact_person" name="contact_person" class="tt-input" value="{{ old('contact_person', $c?->contact_person) }}" required>
        @error('contact_person') <small style="color:#b3261e;">{{ $message }}</small> @enderror
    </div>

    <div class="tt-field">
        <label for="contact_number">Contact Number</label>
        <input type="text" id="contact_number" name="contact_number" class="tt-input" value="{{ old('contact_number', $c?->contact_number) }}" required>
        @error('contact_number') <small style="color:#b3261e;">{{ $message }}</small> @enderror
    </div>

    <div class="tt-field" style="grid-column:1/-1;">
        <label for="email">Email (also the login email)</label>
        <input type="email" id="email" name="email" class="tt-input" value="{{ old('email', $c?->user?->email) }}" required>
        @error('email') <small style="color:#b3261e;">{{ $message }}</small> @enderror
    </div>

    <div class="tt-field" style="grid-column:1/-1;">
        <label for="address">Address</label>
        <input type="text" id="address" name="address" class="tt-input" value="{{ old('address', $c?->address) }}">
        @error('address') <small style="color:#b3261e;">{{ $message }}</small> @enderror
    </div>

    @unless ($c)
        <div class="tt-field" style="grid-column:1/-1;">
            <label for="password">Password (optional)</label>
            <input type="text" id="password" name="password" class="tt-input" minlength="8" autocomplete="off">
            <small>Kung blangko, ang system mag-generate ug temporary password.</small>
            @error('password') <br><small style="color:#b3261e;">{{ $message }}</small> @enderror
        </div>
    @endunless
</div>