{{-- Shared form fields for create and edit --}}
@php $p = $patient; @endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $p?->name) }}" required
               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-400 @enderror">
        @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
        <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $p?->date_of_birth?->format('Y-m-d')) }}"
               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
        <select name="gender" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">— Select —</option>
            @foreach(['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $val => $label)
                <option value="{{ $val }}" {{ old('gender', $p?->gender) === $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $p?->phone) }}"
               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
               placeholder="01012345678">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Blood Type</label>
        <select name="blood_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">— Unknown —</option>
            @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
                <option value="{{ $bt }}" {{ old('blood_type', $p?->blood_type) === $bt ? 'selected' : '' }}>{{ $bt }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">National ID</label>
        <input type="text" name="national_id" value="{{ old('national_id', $p?->national_id) }}"
               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
        <input type="text" name="address" value="{{ old('address', $p?->address) }}"
               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

</div>

<div class="border-t border-gray-100 pt-5 space-y-4">
    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Medical Background</h3>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Known Allergies
            <span class="text-xs font-normal text-red-500 ml-1">⚠ Will appear as a warning on every visit</span>
        </label>
        <textarea name="known_allergies" rows="2"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
                  placeholder="e.g. Penicillin, Sulfa drugs, NSAIDs…">{{ old('known_allergies', $p?->known_allergies) }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Chronic Conditions</label>
        <textarea name="chronic_conditions" rows="2"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
                  placeholder="e.g. Type 2 Diabetes, Hypertension, Asthma…">{{ old('chronic_conditions', $p?->chronic_conditions) }}</textarea>
    </div>
</div>
