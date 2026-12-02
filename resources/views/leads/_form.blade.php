@php $lead = $lead ?? null; @endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Name <span class="text-danger">*</span></label>
        <input type="text" name="name" value="{{ old('name', $lead->name ?? '') }}" class="form-control @error('name') is-invalid @enderror">
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" name="email" value="{{ old('email', $lead->email ?? '') }}" class="form-control @error('email') is-invalid @enderror">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Phone <span class="text-danger">*</span></label>
        <input type="text" name="phone" value="{{ old('phone', $lead->phone ?? '') }}" class="form-control @error('phone') is-invalid @enderror">
        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Company</label>
        <input type="text" name="company" value="{{ old('company', $lead->company ?? '') }}" class="form-control @error('company') is-invalid @enderror">
        @error('company')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Source <span class="text-danger">*</span></label>
        <select name="source" class="form-select @error('source') is-invalid @enderror">
            @foreach (\App\Models\Lead::SOURCES as $s)
                <option value="{{ $s }}" @selected(old('source', $lead->source ?? 'website') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        @error('source')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Expected value</label>
        <input type="number" step="0.01" min="0" name="expected_value" value="{{ old('expected_value', $lead->expected_value ?? '') }}"
               class="form-control @error('expected_value') is-invalid @enderror">
        @error('expected_value')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Assign to sales user</label>
        <select name="user_id" class="form-select @error('user_id') is-invalid @enderror">
            <option value="">Unassigned</option>
            @foreach ($salesUsers as $u)
                <option value="{{ $u->id }}" @selected((string) old('user_id', $lead->user_id ?? '') === (string) $u->id)>{{ $u->name }}</option>
            @endforeach
        </select>
        @error('user_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
