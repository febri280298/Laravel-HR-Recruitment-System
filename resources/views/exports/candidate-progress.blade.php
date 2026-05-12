<table>
    {{-- ROW 1: Title --}}
    <tr>
        <td colspan="21" align="center" style="font-weight:bold;font-size:14px;">CANDIDATES LIST PROGRESS REPORT</td>
    </tr>
    {{-- ROW 2: Period --}}
    <tr>
        <td colspan="21" align="center" style="font-weight:bold;font-size:11px;">Period : {{ $period }}</td>
    </tr>
    {{-- ROW 3: spacer --}}
    <tr><td colspan="21">&nbsp;</td></tr>

    {{-- ROW 4: Position + (right side) Bekasi, date --}}
    <tr>
        <td style="font-weight:bold;">Position</td>
        <td colspan="11" style="background:#FFFFE0;border:1px solid #999;">{{ $position }}</td>
        <td colspan="9" align="right" style="font-size:9px;">{{ $city }}, {{ $report_date }}</td>
    </tr>

    {{-- ROW 5: Qualification + Approved/Checked/Prepared headers --}}
    <tr>
        <td rowspan="3" style="font-weight:bold;vertical-align:top;">Qualification</td>
        <td rowspan="3" colspan="11" style="background:#FFFFE0;border:1px solid #999;vertical-align:top;white-space:pre-line;">{!! nl2br(e($qualification)) !!}</td>
        <td colspan="3" align="center" style="background:#f0f0f0;border:1px solid #999;font-weight:bold;">Approved</td>
        <td colspan="3" align="center" style="background:#f0f0f0;border:1px solid #999;font-weight:bold;">Checked</td>
        <td colspan="3" align="center" style="background:#f0f0f0;border:1px solid #999;font-weight:bold;">Prepared</td>
    </tr>

    {{-- ROW 6: signature box (empty rows for actual signature) --}}
    <tr>
        <td colspan="3" style="border:1px solid #999;height:50px;">&nbsp;</td>
        <td colspan="3" style="border:1px solid #999;height:50px;">&nbsp;</td>
        <td colspan="3" style="border:1px solid #999;height:50px;">&nbsp;</td>
    </tr>

    {{-- ROW 7: signer names --}}
    <tr>
        <td colspan="3" align="center" style="border:1px solid #999;font-size:9px;">{{ $signers['approved'] ?? '' }}</td>
        <td colspan="3" align="center" style="border:1px solid #999;font-size:9px;">{{ $signers['checked'] ?? '' }}</td>
        <td colspan="3" align="center" style="border:1px solid #999;font-size:9px;">{{ $signers['prepared'] ?? '' }}</td>
    </tr>

    {{-- ROW 8: User --}}
    <tr>
        <td style="font-weight:bold;">User</td>
        <td colspan="11" style="background:#FFFFE0;border:1px solid #999;">: {{ $user_pic }}</td>
        <td colspan="9">&nbsp;</td>
    </tr>

    {{-- ROW 9: spacer --}}
    <tr><td colspan="21">&nbsp;</td></tr>

    {{-- ROW 10-11: Tabel header (multi-row) --}}
    <tr>
        <td rowspan="2" align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">No.</td>
        <td colspan="12" align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">Profile</td>
        <td rowspan="2" align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">Pre - Screening</td>
        <td rowspan="2" align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">Interview HRD</td>
        <td rowspan="2" align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">Interview User</td>
        <td rowspan="2" align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">Interview Management User</td>
        <td rowspan="2" align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">Psikotes</td>
        <td rowspan="2" align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">MCU</td>
        <td rowspan="2" align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">Judgement</td>
        <td rowspan="2" align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">Remarks</td>
    </tr>
    <tr>
        <td align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">Name</td>
        <td align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">Birth of Place</td>
        <td align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">Born Date</td>
        <td align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">Age</td>
        <td align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">Gender</td>
        <td align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">Address</td>
        <td align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">School/University</td>
        <td align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">Major</td>
        <td align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">Phone Number</td>
        <td align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">Last Experience</td>
        <td align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">KEAHLIAN</td>
        <td align="center" style="background:#DCE6F1;border:1px solid #555;font-weight:bold;">Reference</td>
    </tr>

    {{-- ROW 12+: Data --}}
    @forelse($rows as $r)
    <tr>
        <td align="center" style="border:1px solid #555;">{{ $r['no'] }}</td>
        <td style="border:1px solid #555;">{{ $r['name'] }}</td>
        <td align="center" style="border:1px solid #555;">{{ $r['birth_place'] }}</td>
        <td align="center" style="border:1px solid #555;">{{ $r['born_date'] }}</td>
        <td align="center" style="border:1px solid #555;">{{ $r['age'] }}</td>
        <td align="center" style="border:1px solid #555;">{{ $r['gender'] }}</td>
        <td style="border:1px solid #555;">{{ $r['address'] }}</td>
        <td style="border:1px solid #555;">{{ $r['school'] }}</td>
        <td style="border:1px solid #555;">{{ $r['major'] }}</td>
        <td align="center" style="border:1px solid #555;">{{ $r['phone'] }}</td>
        <td align="center" style="border:1px solid #555;">{{ $r['last_experience'] }}</td>
        <td align="center" style="border:1px solid #555;">{{ $r['skills'] }}</td>
        <td align="center" style="border:1px solid #555;">{{ $r['reference'] }}</td>
        <td align="center" style="border:1px solid #555;font-weight:bold;">{{ $r['pre_screening'] }}</td>
        <td align="center" style="border:1px solid #555;font-weight:bold;">{{ $r['interview_hrd'] }}</td>
        <td align="center" style="border:1px solid #555;font-weight:bold;">{{ $r['interview_user'] }}</td>
        <td align="center" style="border:1px solid #555;font-weight:bold;">{{ $r['interview_mgmt'] }}</td>
        <td align="center" style="border:1px solid #555;font-weight:bold;">{{ $r['psikotes'] }}</td>
        <td align="center" style="border:1px solid #555;font-weight:bold;">{{ $r['mcu'] }}</td>
        <td align="center" style="border:1px solid #555;font-weight:bold;color:{{ ($r['judgement']??'')==='GAGAL' ? '#C00' : '#000' }};">{{ $r['judgement'] }}</td>
        <td style="border:1px solid #555;">{{ $r['remarks'] }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="21" align="center" style="border:1px solid #555;color:#888;">Tidak ada kandidat pada periode dan posisi ini.</td>
    </tr>
    @endforelse
</table>
