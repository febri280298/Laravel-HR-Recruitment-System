{{-- Usage: @include('hrd.nonstaff._company-badge', ['company' => $app->job->company]) --}}
@if(isset($company) && $company)
@php
    $cColors = ['BTC'=>['#1D4ED8','#DBEAFE'],'BTP'=>['#059669','#D1FAE5'],'RIM'=>['#7C3AED','#EDE9FE']];
    $cc = $cColors[$company->code] ?? ['#64748B','#F1F5F9'];
@endphp
<span style="background:{{ $cc[1] }};color:{{ $cc[0] }};font-size:10px;font-weight:800;padding:2px 8px;border-radius:20px;letter-spacing:.5px;white-space:nowrap;">
    {{ $company->code }}
</span>
@endif
