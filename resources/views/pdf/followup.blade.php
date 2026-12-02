<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Lembar Tindak Lanjut - {{ $complaint->complaint_number }}</title>
    <style>
        @page {
            margin-top: 16mm;
            margin-bottom: 14mm;
            margin-left: 30mm;   /* 3 cm kiri */
            margin-right: 40mm;  /* 4 cm kanan */
            size: A4 portrait;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; font-size: 8.5px; line-height: 1.35; color: #000; }

        .page-break { page-break-after: always; }

        .kop { border: 1px solid #888; margin-bottom: 5px; }

        .judul {
            text-align: center; font-weight: bold; font-size: 10px;
            text-transform: uppercase; letter-spacing: 0.8px;
            margin: 5px 0 4px;
        }

        /* KATEGORI */
        .kat-outer { border: 1px solid #000; display: table; width: 100%; margin-bottom: 4px; }
        .kat-lbl   { display: table-cell; width: 70px; font-weight: bold; font-size: 8.5px;
                     vertical-align: middle; padding: 3px 6px; border-right: 1px solid #000; }
        .kat-boxes { display: table-cell; vertical-align: middle; padding: 3px 6px; }
        .kat-box   { display: inline-block; border: 1px solid #000; padding: 2px 12px;
                     margin-right: 5px; font-size: 8.5px; min-width: 55px; text-align: center; }
        .kat-merah.kat-on  { background: #ffcccc; font-weight: bold; }
        .kat-kuning.kat-on { background: #fff0a0; font-weight: bold; }
        .kat-hijau.kat-on  { background: #ccffcc; font-weight: bold; }

        /* LAPORAN/DISPOSISI */
        .lap-outer { border: 1px solid #000; margin-bottom: 5px; }
        .lap-head  { display: table; width: 100%; border-bottom: 1px solid #000; background: #f0f0f0; }
        .lap-hcell { display: table-cell; width: 50%; font-weight: bold; font-size: 8.5px;
                     padding: 3px 6px; border-right: 1px solid #000; }
        .lap-hcell:last-child { border-right: none; }
        .lap-body  { display: table; width: 100%; }
        .lap-bcell { display: table-cell; width: 50%; padding: 4px 6px;
                     border-right: 1px solid #000; vertical-align: top; font-size: 8.5px; }
        .lap-bcell:last-child { border-right: none; }
        .frow { display: table; width: 100%; margin-bottom: 3px; }
        .flbl { display: table-cell; width: 72px; }
        .fsep { display: table-cell; width: 8px; }
        .fval { display: table-cell; border-bottom: 0.5px solid #aaa; padding-bottom: 1px; }

        /* TINDAK LANJUT */
        .tl-title { font-weight: bold; font-size: 8.5px; text-transform: uppercase;
                    margin: 7px 0 2px; }
        .tl-dept  { font-size: 8px; color: #444; margin-bottom: 2px; font-style: italic; }
        .tl-box   { border: 1px solid #000; min-height: 95px; padding: 5px 7px;
                    font-size: 8.5px; }

        /* FOTO */
        .foto-wrap  { border: 1px solid #ccc; border-top: none; background: #fafafa;
                      padding: 4px 6px; }
        .foto-lbl   { font-size: 7.5px; font-weight: bold; color: #555; margin-bottom: 3px; }
        .foto-table { width: 100%; border-collapse: collapse; }
        .foto-table td { width: 20%; padding: 2px; text-align: center; vertical-align: top; }
        .foto-table td img {
            width: 80px; height: 65px; object-fit: cover;
            border: 1px solid #bbb; display: block; margin: 0 auto;
        }
        .foto-name { font-size: 6px; color: #666; margin-top: 2px; line-height: 1.2;
                     word-break: break-all; max-width: 80px; margin: 2px auto 0; }

        /* TTD */
        .ttd-outer { border: 1px solid #000; display: table; width: 100%; margin-bottom: 8px; }
        .ttd-lft   { display: table-cell; width: 40%; padding: 3px 7px; font-size: 8.5px;
                     border-right: 1px dashed #000; vertical-align: middle; }
        .ttd-rgt   { display: table-cell; text-align: center; padding: 4px 7px; font-size: 8.5px; }
        .ttd-val   { display: inline-block; min-width: 80px; border-bottom: 0.7px solid #000; }
        .sign-gap  { height: 24px; }
        .sign-name { display: inline-block; min-width: 115px; border-top: 0.7px solid #000;
                     text-align: center; padding-top: 2px; font-size: 8.5px; }

        .no-lap    { text-align: right; margin-top: 5px; }
        .no-lap span { border: 1px solid #000; padding: 2px 10px; font-size: 8.5px; display: inline-block; }

        .empty-label {
            text-align: center; font-weight: bold; font-size: 9.5px;
            text-transform: uppercase; border: 1px solid #000;
            padding: 4px; margin: 10px 0 5px;
        }
    </style>
</head>
<body>

@php
    $responses = $complaint->responses ?? collect();
    $priority  = $complaint->priority ?? 'medium';
    $isUrgent  = in_array($priority, ['urgent', 'high']);
    $isMedium  = $priority == 'medium';
    $isLow     = $priority == 'low';

    // Macro untuk render satu blok TL + foto + ttd
    function renderTl($resp, $includeInclude = false) {
        // dipakai via @php block di bawah
    }
@endphp

{{-- ══ MACRO: render satu respon TL ══ --}}
@php
function tl_box($resp, $tl_title_extra = '') {
    // return view partial inline
}
@endphp

{{-- ════════════════════════════════════════
     HALAMAN 1 : KATEGORI + DISPOSISI + TL #1
════════════════════════════════════════ --}}

<div class="kop">@include('pdf.partials.kop')</div>

<div class="judul">Lembar Tindak Lanjut</div>

{{-- KATEGORI --}}
<div class="kat-outer">
    <div class="kat-lbl">KATEGORI :</div>
    <div class="kat-boxes">
        <div class="kat-box kat-merah {{ $isUrgent ? 'kat-on' : '' }}">Merah{{ $isUrgent ? ' ✓' : '' }}</div>
        <div class="kat-box kat-kuning {{ $isMedium ? 'kat-on' : '' }}">Kuning{{ $isMedium ? ' ✓' : '' }}</div>
        <div class="kat-box kat-hijau  {{ $isLow    ? 'kat-on' : '' }}">Hijau{{ $isLow ? ' ✓' : '' }}</div>
    </div>
</div>

{{-- LAPORAN DITERIMA + DISPOSISI --}}
<div class="lap-outer">
    <div class="lap-head">
        <div class="lap-hcell">LAPORAN DITERIMA TIM PENANGANAN ADUAN</div>
        <div class="lap-hcell">DITERUSKAN KE BAGIAN :</div>
    </div>
    <div class="lap-body">
        <div class="lap-bcell">
            <div class="frow"><div class="flbl">Nama</div><div class="fsep">:</div>
                <div class="fval">{{ $complaint->creator->name ?? 'Humas' }}</div></div>
            <div class="frow"><div class="flbl">Tanggal</div><div class="fsep">:</div>
                <div class="fval">{{ $complaint->created_at->format('d / m / Y') }}</div></div>
            <div class="frow" style="margin-top:3px;"><div class="flbl">Tanda Tangan</div><div class="fsep">:</div>
                <div class="fval" style="height:22px;"></div></div>
        </div>
        <div class="lap-bcell">
            @if($complaint->assignedToDepartment)
            1. {{ $complaint->assignedToDepartment->name }}<br>
            @else
            1.&nbsp;<br>@endif
            2.&nbsp;<br>3.&nbsp;<br>4.&nbsp;<br>5.&nbsp;
        </div>
    </div>
</div>

{{-- TL #1 --}}
@php $r0 = $responses->get(0); @endphp
<div class="tl-title">HASIL TINDAK-LANJUT DAN PERBAIKAN YANG DILAKUKAN OLEH BIDANG:</div>
@if($r0)<div class="tl-dept">{{ $r0->user->department->name ?? $r0->user->name ?? '' }}</div>@endif
<div class="tl-box">
    @if($r0)
        @if($r0->followup_action){{ $r0->followup_action }}@endif
        @if($r0->followup_result)<br><br>{{ $r0->followup_result }}@endif
    @endif
</div>
@if($r0 && $r0->documentation_files && count($r0->documentation_files) > 0)
@php $fotos0 = collect($r0->documentation_files)->filter(fn($d)=>in_array(strtolower(pathinfo($d['path']??$d,PATHINFO_EXTENSION)),['jpg','jpeg','png','gif','webp']))->values(); @endphp
@if($fotos0->count()>0)
<div class="foto-wrap">
    <div class="foto-lbl">📷 Dokumentasi Foto:</div>
    <table class="foto-table"><tr>
        @foreach($fotos0->take(5) as $doc)
        @php $p=$doc['path']??$doc;$n=$doc['original_name']??basename($p); @endphp
        <td><img src="{{ storage_path('app/public/'.$p) }}" alt="Foto">
            <div class="foto-name">{{ Str::limit($n,16) }}</div></td>
        @endforeach
    </tr></table>
</div>
@endif
@endif
<div class="ttd-outer">
    <div class="ttd-lft">Tanggal : <span class="ttd-val">{{ $r0 ? ($r0->followup_date?->format('d/m/Y') ?? $r0->created_at->format('d/m/Y')) : '' }}</span></div>
    <div class="ttd-rgt">YANG MENINDAK LANJUTI :
        <div class="sign-gap"></div>
        <div><span class="sign-name">{{ $r0 ? ($r0->followup_by ?? $r0->user->name) : '' }}</span></div>
    </div>
</div>

<div class="no-lap"><span>No. Laporan : {{ $complaint->complaint_number }}</span></div>


{{-- ════════════════════════════════════════
     HALAMAN 2 : TL #2 dan TL #3
════════════════════════════════════════ --}}
<div class="page-break"></div>

<div class="kop">@include('pdf.partials.kop')</div>

{{-- TL #2 --}}
@php $r1 = $responses->get(1); @endphp
<div class="tl-title">HASIL TINDAK-LANJUT DAN PERBAIKAN YANG DILAKUKAN OLEH BIDANG:</div>
@if($r1)<div class="tl-dept">{{ $r1->user->department->name ?? $r1->user->name ?? '' }}</div>@endif
<div class="tl-box" style="min-height:100px;">
    @if($r1)
        @if($r1->followup_action){{ $r1->followup_action }}@endif
        @if($r1->followup_result)<br><br>{{ $r1->followup_result }}@endif
    @endif
</div>
@if($r1 && $r1->documentation_files && count($r1->documentation_files) > 0)
@php $fotos1 = collect($r1->documentation_files)->filter(fn($d)=>in_array(strtolower(pathinfo($d['path']??$d,PATHINFO_EXTENSION)),['jpg','jpeg','png','gif','webp']))->values(); @endphp
@if($fotos1->count()>0)
<div class="foto-wrap">
    <div class="foto-lbl">📷 Dokumentasi Foto:</div>
    <table class="foto-table"><tr>
        @foreach($fotos1->take(5) as $doc)
        @php $p=$doc['path']??$doc;$n=$doc['original_name']??basename($p); @endphp
        <td><img src="{{ storage_path('app/public/'.$p) }}" alt=""><div class="foto-name">{{ Str::limit($n,16) }}</div></td>
        @endforeach
    </tr></table>
</div>
@endif
@endif
<div class="ttd-outer">
    <div class="ttd-lft">Tanggal : <span class="ttd-val">{{ $r1 ? ($r1->followup_date?->format('d/m/Y') ?? $r1->created_at->format('d/m/Y')) : '' }}</span></div>
    <div class="ttd-rgt">YANG MENINDAK LANJUTI :
        <div class="sign-gap"></div>
        <div><span class="sign-name">{{ $r1 ? ($r1->followup_by ?? $r1->user->name) : '' }}</span></div>
    </div>
</div>

{{-- TL #3 --}}
@php $r2 = $responses->get(2); @endphp
<div class="tl-title" style="margin-top:10px;">HASIL TINDAK-LANJUT DAN PERBAIKAN YANG DILAKUKAN OLEH BIDANG:</div>
@if($r2)<div class="tl-dept">{{ $r2->user->department->name ?? $r2->user->name ?? '' }}</div>@endif
<div class="tl-box" style="min-height:100px;">
    @if($r2)
        @if($r2->followup_action){{ $r2->followup_action }}@endif
        @if($r2->followup_result)<br><br>{{ $r2->followup_result }}@endif
    @endif
</div>
@if($r2 && $r2->documentation_files && count($r2->documentation_files) > 0)
@php $fotos2 = collect($r2->documentation_files)->filter(fn($d)=>in_array(strtolower(pathinfo($d['path']??$d,PATHINFO_EXTENSION)),['jpg','jpeg','png','gif','webp']))->values(); @endphp
@if($fotos2->count()>0)
<div class="foto-wrap">
    <div class="foto-lbl">📷 Dokumentasi Foto:</div>
    <table class="foto-table"><tr>
        @foreach($fotos2->take(5) as $doc)
        @php $p=$doc['path']??$doc;$n=$doc['original_name']??basename($p); @endphp
        <td><img src="{{ storage_path('app/public/'.$p) }}" alt=""><div class="foto-name">{{ Str::limit($n,16) }}</div></td>
        @endforeach
    </tr></table>
</div>
@endif
@endif
<div class="ttd-outer">
    <div class="ttd-lft">Tanggal : <span class="ttd-val">{{ $r2 ? ($r2->followup_date?->format('d/m/Y') ?? $r2->created_at->format('d/m/Y')) : '' }}</span></div>
    <div class="ttd-rgt">YANG MENINDAK LANJUTI :
        <div class="sign-gap"></div>
        <div><span class="sign-name">{{ $r2 ? ($r2->followup_by ?? $r2->user->name) : '' }}</span></div>
    </div>
</div>

<div class="empty-label">LEMBAR TINDAK LANJUT</div>
<div class="no-lap"><span>No. Laporan : {{ $complaint->complaint_number }}</span></div>


{{-- ════════════════════════════════════════
     HALAMAN 3 : TL #4 dan TL #5
════════════════════════════════════════ --}}
<div class="page-break"></div>

<div class="kop">@include('pdf.partials.kop')</div>

{{-- TL #4 --}}
@php $r3 = $responses->get(3); @endphp
<div class="tl-title">HASIL TINDAK-LANJUT DAN PERBAIKAN YANG DILAKUKAN OLEH BIDANG:</div>
@if($r3)<div class="tl-dept">{{ $r3->user->department->name ?? $r3->user->name ?? '' }}</div>@endif
<div class="tl-box" style="min-height:110px;">
    @if($r3)
        @if($r3->followup_action){{ $r3->followup_action }}@endif
        @if($r3->followup_result)<br><br>{{ $r3->followup_result }}@endif
    @endif
</div>
@if($r3 && $r3->documentation_files && count($r3->documentation_files) > 0)
@php $fotos3 = collect($r3->documentation_files)->filter(fn($d)=>in_array(strtolower(pathinfo($d['path']??$d,PATHINFO_EXTENSION)),['jpg','jpeg','png','gif','webp']))->values(); @endphp
@if($fotos3->count()>0)
<div class="foto-wrap"><div class="foto-lbl">📷 Dokumentasi Foto:</div>
<table class="foto-table"><tr>
    @foreach($fotos3->take(5) as $doc)@php $p=$doc['path']??$doc;$n=$doc['original_name']??basename($p);@endphp
    <td><img src="{{ storage_path('app/public/'.$p) }}" alt=""><div class="foto-name">{{ Str::limit($n,16) }}</div></td>
    @endforeach
</tr></table></div>@endif@endif
<div class="ttd-outer">
    <div class="ttd-lft">Tanggal : <span class="ttd-val">{{ $r3 ? ($r3->followup_date?->format('d/m/Y') ?? $r3->created_at->format('d/m/Y')) : '' }}</span></div>
    <div class="ttd-rgt">YANG MENINDAK LANJUTI :
        <div class="sign-gap"></div>
        <div><span class="sign-name">{{ $r3 ? ($r3->followup_by ?? $r3->user->name) : '' }}</span></div>
    </div>
</div>

{{-- TL #5 --}}
@php $r4 = $responses->get(4); @endphp
<div class="tl-title" style="margin-top:10px;">HASIL TINDAK-LANJUT DAN PERBAIKAN YANG DILAKUKAN OLEH BIDANG:</div>
@if($r4)<div class="tl-dept">{{ $r4->user->department->name ?? $r4->user->name ?? '' }}</div>@endif
<div class="tl-box" style="min-height:110px;">
    @if($r4)
        @if($r4->followup_action){{ $r4->followup_action }}@endif
        @if($r4->followup_result)<br><br>{{ $r4->followup_result }}@endif
    @endif
</div>
@if($r4 && $r4->documentation_files && count($r4->documentation_files) > 0)
@php $fotos4 = collect($r4->documentation_files)->filter(fn($d)=>in_array(strtolower(pathinfo($d['path']??$d,PATHINFO_EXTENSION)),['jpg','jpeg','png','gif','webp']))->values(); @endphp
@if($fotos4->count()>0)
<div class="foto-wrap"><div class="foto-lbl">📷 Dokumentasi Foto:</div>
<table class="foto-table"><tr>
    @foreach($fotos4->take(5) as $doc)@php $p=$doc['path']??$doc;$n=$doc['original_name']??basename($p);@endphp
    <td><img src="{{ storage_path('app/public/'.$p) }}" alt=""><div class="foto-name">{{ Str::limit($n,16) }}</div></td>
    @endforeach
</tr></table></div>@endif@endif
<div class="ttd-outer">
    <div class="ttd-lft">Tanggal : <span class="ttd-val">{{ $r4 ? ($r4->followup_date?->format('d/m/Y') ?? $r4->created_at->format('d/m/Y')) : '' }}</span></div>
    <div class="ttd-rgt">YANG MENINDAK LANJUTI :
        <div class="sign-gap"></div>
        <div><span class="sign-name">{{ $r4 ? ($r4->followup_by ?? $r4->user->name) : '' }}</span></div>
    </div>
</div>

<div class="empty-label">LEMBAR TINDAK LANJUT</div>
<div class="no-lap"><span>No. Laporan : {{ $complaint->complaint_number }}</span></div>

</body>
</html>
