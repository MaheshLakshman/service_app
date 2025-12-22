@props(['name', 'label', 'type' => 'text', 'required' => false, 'value' => []])

@php
    $languages = \App\Models\Language::where('is_active', true)->get();
@endphp

<div class="mb-3">
    <label class="form-label">{{ $label }} @if($required)<span class="text-danger">*</span>@endif</label>
    <div class="row g-2">
        @foreach($languages as $lang)
            <div class="col-md-{{ 12 / count($languages) > 4 ? 6 : 12 }}">
                <div class="input-group input-group-sm mb-1">
                    <span class="input-group-text bg-light" style="min-width: 45px;">{{ strtoupper($lang->code) }}</span>
                    @if($type === 'textarea')
                        <textarea 
                            name="{{ $name }}[{{ $lang->code }}]" 
                            id="{{ $name }}_{{ $lang->code }}"
                            class="form-control" 
                            rows="2"
                            {{ $required && $lang->is_default ? 'required' : '' }}>{{ $value[$lang->code] ?? '' }}</textarea>
                    @else
                        <input 
                            type="{{ $type }}" 
                            name="{{ $name }}[{{ $lang->code }}]" 
                            id="{{ $name }}_{{ $lang->code }}"
                            class="form-control" 
                            value="{{ $value[$lang->code] ?? '' }}"
                            {{ $required && $lang->is_default ? 'required' : '' }}>
                    @endif
                </div>
                <div class="invalid-feedback d-block" id="{{ $name }}.{{ $lang->code }}_error"></div>
            </div>
        @endforeach
    </div>
</div>
