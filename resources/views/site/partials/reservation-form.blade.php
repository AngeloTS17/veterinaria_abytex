@php
    $selectedServiceId = $selectedServiceId ?? null;
    $inputClass = 'w-full rounded-xl border border-aby-line bg-white px-3.5 py-2.5 text-sm text-aby-ink placeholder:text-slate-400 focus:border-aby-primary focus:outline-none focus:ring-2 focus:ring-aby-primary/15';
    $labelClass = 'mb-1.5 block text-sm font-medium text-aby-ink';
    $errorClass = 'mt-1 text-xs text-red-600';
@endphp

<form method="POST" action="{{ route('reservar.store') }}" class="space-y-5" novalidate>
    @csrf

    @if ($errors->any())
        <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
            <p class="font-semibold">Revisa los datos ingresados:</p>
            <ul class="mt-1.5 list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="owner_name" class="{{ $labelClass }}">Nombre completo <span class="text-aby-accent">*</span></label>
            <input id="owner_name" name="owner_name" type="text" value="{{ old('owner_name') }}" required maxlength="120" autocomplete="name" placeholder="Ej. Carla Mendoza" class="{{ $inputClass }}">
            @error('owner_name')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="owner_phone" class="{{ $labelClass }}">Teléfono o WhatsApp <span class="text-aby-accent">*</span></label>
            <input id="owner_phone" name="owner_phone" type="tel" value="{{ old('owner_phone') }}" required maxlength="30" autocomplete="tel" placeholder="+51 999 888 777" class="{{ $inputClass }}">
            @error('owner_phone')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="owner_email" class="{{ $labelClass }}">Correo electrónico</label>
            <input id="owner_email" name="owner_email" type="email" value="{{ old('owner_email') }}" maxlength="191" autocomplete="email" placeholder="nombre@correo.com" class="{{ $inputClass }}">
            @error('owner_email')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="pet_name" class="{{ $labelClass }}">Nombre de tu mascota <span class="text-aby-accent">*</span></label>
            <input id="pet_name" name="pet_name" type="text" value="{{ old('pet_name') }}" required maxlength="80" placeholder="Ej. Milo" class="{{ $inputClass }}">
            @error('pet_name')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="pet_species" class="{{ $labelClass }}">Especie <span class="text-aby-accent">*</span></label>
            <select id="pet_species" name="pet_species" required class="{{ $inputClass }}">
                <option value="" disabled @selected(old('pet_species') === null)>Selecciona una especie</option>
                @foreach (\App\Enums\PetSpecies::options() as $value => $label)
                    <option value="{{ $value }}" @selected(old('pet_species') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('pet_species')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="service_id" class="{{ $labelClass }}">Servicio <span class="text-aby-accent">*</span></label>
            <select id="service_id" name="service_id" required class="{{ $inputClass }}">
                <option value="" disabled @selected(old('service_id', $selectedServiceId) === null)>Selecciona un servicio</option>
                @foreach ($services as $service)
                    <option value="{{ $service->id }}" @selected((string) old('service_id', $selectedServiceId) === (string) $service->id)>
                        {{ $service->name }} — {{ \App\Support\SiteContent::price($service->price) }}
                    </option>
                @endforeach
            </select>
            @error('service_id')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="preferred_date" class="{{ $labelClass }}">Fecha preferida <span class="text-aby-accent">*</span></label>
            <input id="preferred_date" name="preferred_date" type="date" value="{{ old('preferred_date') }}" min="{{ now()->toDateString() }}" required class="{{ $inputClass }}">
            @error('preferred_date')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="preferred_time" class="{{ $labelClass }}">Hora preferida</label>
            <input id="preferred_time" name="preferred_time" type="time" value="{{ old('preferred_time') }}" class="{{ $inputClass }}">
            @error('preferred_time')
                <p class="{{ $errorClass }}">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="reason" class="{{ $labelClass }}">Motivo de la consulta</label>
        <textarea id="reason" name="reason" rows="3" maxlength="1000" placeholder="Cuéntanos brevemente cómo podemos ayudar a tu mascota." class="{{ $inputClass }}">{{ old('reason') }}</textarea>
        @error('reason')
            <p class="{{ $errorClass }}">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-aby-primary px-6 py-3 text-sm font-semibold text-white transition hover:bg-aby-primary-dark sm:w-auto">
        Enviar solicitud de cita
        <x-site.icon name="arrow-right" class="h-4 w-4" />
    </button>
</form>
