@extends('layouts.app')
@section('title','CMS Website')
@section('page-title','Konten Website (CMS)')

@section('content')
@if(session('success'))
<div class="alert border-0 rounded-3 mb-4 d-flex align-items-center gap-2" style="background:#D1FAE5;color:#065F46;">
    <i class="bi bi-check-circle-fill" style="font-size:18px;"></i> {{ session('success') }}
</div>
@endif

{{-- Preview link --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div style="font-size:14px;color:#64748B;">Edit konten yang ditampilkan di halaman publik website. Perubahan langsung terlihat di frontend.</div>
    <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-primary" style="border-radius:8px;font-size:13px;">
        <i class="bi bi-box-arrow-up-right me-1"></i>Preview Website
    </a>
</div>

<form method="POST" action="{{ route('admin.cms.update') }}">@csrf

{{-- Tab navigasi section --}}
<div class="d-flex gap-2 mb-4 flex-wrap">
    @foreach($sectionLabels as $sec => [$label, $desc])
    <a href="#sec_{{ $sec }}"
       style="background:#F1F5F9;color:#475569;font-size:12.5px;font-weight:600;padding:7px 16px;border-radius:20px;text-decoration:none;transition:.15s;"
       onmouseover="this.style.background='#2563EB';this.style.color='#fff'"
       onmouseout="this.style.background='#F1F5F9';this.style.color='#475569'">
        {{ $label }}
    </a>
    @endforeach
</div>

@foreach($sections as $sec => $fields)
@php [$secLabel, $secDesc] = $sectionLabels[$sec] ?? ["$sec", ''];  @endphp
<div class="card mb-4" id="sec_{{ $sec }}" style="border-radius:14px;border:1.5px solid #E2E8F0;">
    <div class="card-header" style="background:#F8FAFC;border-color:#E2E8F0;border-radius:14px 14px 0 0;padding:16px 20px;">
        <div style="font-size:15px;font-weight:700;">{{ $secLabel }}</div>
        <div style="font-size:12px;color:#64748B;margin-top:2px;">{{ $secDesc }}</div>
    </div>
    <div class="card-body p-4">
        <div class="row g-3">
            @foreach($fields as $field)
            <div class="{{ $field->type === 'textarea' ? 'col-12' : 'col-md-6' }}">
                <label class="form-label fw-semibold" style="font-size:13px;color:#374151;">
                    {{ $field->label }}
                    @if($field->type === 'url')<span style="font-size:11px;color:#94A3B8;font-weight:400;"> (URL)</span>@endif
                    @if($field->type === 'color')<span style="font-size:11px;color:#94A3B8;font-weight:400;"> (Warna)</span>@endif
                </label>

                @if($field->type === 'textarea')
                    <textarea name="{{ $field->key }}" class="form-control" rows="3"
                        style="font-size:13.5px;border-radius:8px;resize:vertical;">{{ $field->value }}</textarea>

                @elseif($field->type === 'color')
                    <div class="d-flex gap-2 align-items-center">
                        <input type="color" name="{{ $field->key }}" value="{{ $field->value ?? '#2563EB' }}"
                            class="form-control form-control-color" style="width:52px;height:40px;border-radius:8px;padding:3px;">
                        <input type="text" value="{{ $field->value ?? '#2563EB' }}"
                            class="form-control" style="font-size:13px;border-radius:8px;"
                            onchange="document.querySelector('[name=\'{{ $field->key }}\']').value=this.value">
                    </div>

                @elseif($field->type === 'url')
                    <div class="input-group">
                        <span class="input-group-text" style="background:#F1F5F9;border-color:#E2E8F0;font-size:13px;"><i class="bi bi-link-45deg"></i></span>
                        <input type="url" name="{{ $field->key }}" value="{{ $field->value }}"
                            class="form-control" placeholder="https://" style="font-size:13px;border-radius:0 8px 8px 0;">
                    </div>

                @else
                    <input type="text" name="{{ $field->key }}" value="{{ $field->value }}"
                        class="form-control" style="font-size:13.5px;border-radius:8px;">
                @endif
            </div>
            @endforeach
        </div>
    </div>
</div>
@endforeach

{{-- Sticky save button --}}
<div class="d-flex justify-content-end" style="position:sticky;bottom:20px;z-index:10;">
    <button type="submit" class="btn fw-bold px-5 py-3 shadow-lg"
        style="background:linear-gradient(135deg,#2563EB,#7C3AED);color:#fff;border-radius:12px;font-size:14px;">
        <i class="bi bi-check2-circle me-2"></i>Simpan Semua Perubahan
    </button>
</div>

</form>
@endsection
