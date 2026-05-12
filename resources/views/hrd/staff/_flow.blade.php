@php
$steps = [
    ['screening_passed',          'bi-funnel-fill',             '#2563EB','#DBEAFE', '1','Pre Screening',     route('hrd.staff.screening-new')],
    ['interview_user_passed',     'bi-camera-video-fill',       '#7C3AED','#F5F3FF', '2','Interview HR & User',route('hrd.staff.interview-new')],
    ['assessment_passed',         'bi-journal-check',           '#D97706','#FEF3C7', '3','Assessment',        route('hrd.staff.assessment')],
    ['staff_medical_passed',      'bi-heart-pulse-fill',        '#059669','#D1FAE5', '4','Medical Check Up',  route('hrd.staff.medical')],
    ['offering_accepted',         'bi-envelope-paper-fill',     '#9333EA','#FDF4FF', '5','Offering Letter',   route('hrd.staff.offering')],
    ['hired',                     'bi-file-earmark-check-fill', '#0F172A','#F1F5F9', '6','Pemanggilan Kontrak',route('hrd.staff.contract')],
];
$activeStep = $currentStep ?? 0;
$lastIdx = count($steps) - 1;
@endphp

<div class="d-flex align-items-center gap-0 mb-4 p-2 rounded-3 overflow-auto" style="background:#F8FAFC;border:1.5px solid #E2E8F0;white-space:nowrap;">
    @foreach($steps as $i => [$doneStatus,$icon,$color,$bg,$num,$label,$url])
    @php $isActive = ($i === $activeStep); $isDone = ($i < $activeStep); @endphp
    <div class="d-flex align-items-center">
        <a href="{{ $url }}" class="d-flex align-items-center gap-2 px-3 py-2 rounded-2 text-decoration-none"
            style="background:{{ $isActive ? $bg : ($isDone ? '#F1F5F9' : 'transparent') }};{{ $isActive ? 'border:1.5px solid '.$color.';' : '' }}">
            @if($isDone)
                <div style="width:22px;height:22px;border-radius:50%;background:#059669;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-check" style="color:#fff;font-size:12px;"></i>
                </div>
            @else
                <div style="width:22px;height:22px;border-radius:50%;background:{{ $isActive ? $color : '#CBD5E1' }};display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#fff;">{{ $num }}</div>
            @endif
            <span style="font-size:11.5px;font-weight:{{ $isActive ? '700' : '500' }};color:{{ $isActive ? $color : ($isDone ? '#64748B' : '#94A3B8') }};">{{ $label }}</span>
        </a>
        @if($i < $lastIdx)<i class="bi bi-chevron-right" style="color:#CBD5E1;font-size:11px;margin:0 1px;"></i>@endif
    </div>
    @endforeach
    <div style="margin-left:auto;padding:0 8px;">
        <span style="font-size:10.5px;font-weight:700;background:#E0E7FF;color:#3730A3;padding:3px 10px;border-radius:20px;white-space:nowrap;">💼 Staff</span>
    </div>
</div>
