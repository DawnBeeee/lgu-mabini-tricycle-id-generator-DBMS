<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Driver ID Cards</title>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap');

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: 'Figtree', sans-serif;
        background: #d1d5db;
        padding: 30px 20px;
    }

    .print-btn {
        background: #1a4a2e;
        color: white;
        border: none;
        padding: 11px 28px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        font-family: 'Figtree', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 2px 8px rgba(26,74,46,0.3);
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .print-btn:hover { background: #2d6a4f; transform: translateY(-1px); }

    /* ── A4 PAGE — 2×2 grid ── */
    .page {
        width: 210mm;
        min-height: 297mm;
        background: #fff;
        margin: 0 auto 24px;
        padding: 6mm;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        display: grid;
        grid-template-columns: 1fr 1fr;
        grid-template-rows: 1fr 1fr;
        gap: 4mm;
        position: relative;
    }

    .page::after {
    content: '';
    position: absolute;
    top: calc(6mm + (297mm - 12mm - 4mm) / 2 + 2mm);
    left: 0;
    right: 0;
    height: 0;
    border-top: 0.8px dashed #999;
    pointer-events: none;
    z-index: 10;
}
.page::before {
    content: '';
    position: absolute;
    left: calc(6mm + (210mm - 12mm - 4mm) / 2 + 2mm);
    top: 0;
    bottom: 0;
    width: 0;
    border-left: 0.8px dashed #999;
    pointer-events: none;
    z-index: 10;
}

    /* ── CARD ── */
    .card {
        width: 100%;
        height: 100%;
        background: #fff;
        border: 0.5px solid #ddd;
        border-radius: 4px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        position: relative;
    }

    /* ── HEADER ── */
    .card-header {
        background: linear-gradient(135deg, #1a4a2e 0%, #2d6a4f 60%, #40916c 100%);
        height: 54px;
        min-height: 54px;
        display: flex;
        align-items: center;
        padding: 5px 10px;
        flex-shrink: 0;
        position: relative;
        overflow: hidden;
    }
    .card-header::after {
        content: '';
        position: absolute;
        inset: 0;
        background-image: radial-gradient(circle, rgba(255,255,255,0.05) 1px, transparent 1px);
        background-size: 10px 10px;
        pointer-events: none;
    }
    .header-seal-left  { width: 40px; height: 40px; object-fit: contain; flex-shrink: 0; position: relative; z-index: 2; }
    .header-seal-right { width: 32px; height: 32px; object-fit: contain; flex-shrink: 0; position: relative; z-index: 2; }
    .header-text-block { flex: 1; text-align: center; position: relative; z-index: 2; padding: 0 6px; }
    .header-republic { color: rgba(255,255,255,0.82); font-size: 7px; line-height: 1.4; letter-spacing: 0.3px; margin-bottom: 1px; }
    .header-lgu      { color: #fff; font-size: 12.5px; font-weight: 800; letter-spacing: 0.4px; line-height: 1.3; text-shadow: 0 1px 2px rgba(0,0,0,0.2); }
    .header-province { color: rgba(255,255,255,0.72); font-size: 7px; line-height: 1.4; }

    /* ── CARD INNER ── */
    .card-inner {
        position: relative;
        flex: 1;
        overflow: hidden;
        background: #fff;
        display: flex;
        flex-direction: column;
    }

    .watermark {
        position: absolute;
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        width: 150px; height: 150px;
        opacity: 0.04;
        pointer-events: none;
        z-index: 0;
        object-fit: contain;
    }

    /* ── FRONT TITLE ── */
    .front-title {
        text-align: center;
        font-size: 13.5px;
        font-weight: 700;
        color: #1a4a2e;
        padding: 8px 0 2px;
        position: relative;
        z-index: 2;
        letter-spacing: 0.3px;
    }
    .front-subtitle {
        text-align: center;
        font-size: 8.5px;
        color: #888;
        font-weight: 500;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        padding-bottom: 7px;
        position: relative;
        z-index: 2;
    }

    /* ── PHOTO + QR ROW ── */
    .front-top {
        display: flex;
        padding: 0 10px;
        gap: 10px;
        align-items: flex-start;
        position: relative;
        z-index: 2;
    }

    /* Square photo */
    .photo-box {
        width: 100px;
        height: 100px;
        border: 2px solid #2d6a4f;
        border-radius: 5px;
        overflow: hidden;
        background: #d0d8e0;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(45,106,79,0.2);
    }
    .photo-box img { width: 100%; height: 100%; object-fit: cover; object-position: center top; }
    .photo-initials { font-size: 32px; font-weight: 700; color: #6b8fa3; }

    .front-right {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
        padding-top: 2px;
    }
    .qr-wrap {
        background: #fff;
        border: 1.5px solid #2d6a4f;
        border-radius: 5px;
        padding: 3px;
        box-shadow: 0 1px 6px rgba(45,106,79,0.15);
    }
    /* Square QR matching photo width */
    .qr-box { width: 100px; height: 100px; }
    .qr-box img { width: 100%; height: 100%; display: block; }

    .id-pill {
        background: #1a4a2e;
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.8px;
        padding: 3px 10px;
        border-radius: 20px;
        text-align: center;
        width: 100%;
    }
    .scan-hint { font-size: 8.5px; color: #aaa; text-align: center; }

    /* ── DIVIDER ── */
    .section-divider {
        margin: 7px 10px 6px;
        border: none;
        border-top: 1px solid #e8f5e9;
        position: relative;
        z-index: 2;
    }

    /* ── FIELDS ── */
    .front-fields {
        padding: 0 10px;
        position: relative;
        z-index: 2;
        flex: 1;
    }
    .field-row { display: flex; align-items: flex-end; gap: 8px; margin-bottom: 6px; }
    .field-block { flex: 1; }
    .field-block.narrow { flex: 0 0 auto; min-width: 75px; }
    .fl { font-size: 10.5px; font-weight: 700; color: #2d6a4f; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px; }
    .fv { font-size: 12.5px; font-weight: 600; color: #111; padding-bottom: 2px; border-bottom: 1px solid #ddd; min-height: 15px; line-height: 1.3; }
    .fv.mono { font-family: 'Courier New', monospace; font-size: 10.5px; font-weight: 700; letter-spacing: 0.8px; }

    .status-badge { display: inline-block; font-size: 9.5px; font-weight: 700; padding: 1px 6px; border-radius: 6px; }
    .status-active    { background: #dcfce7; color: #166534; }
    .status-expired   { background: #fee2e2; color: #991b1b; }
    .status-suspended { background: #fef9c3; color: #854d0e; }

    /* ── WAVES ── */
    .waves {
        position: absolute;
        bottom: 0; left: 0;
        width: 100%; height: 60px;
        z-index: 1; pointer-events: none; overflow: hidden;
    }
    .wave { position: absolute; left: -8%; width: 116%; border-radius: 50%; }
    .wave-1 { bottom: -170px; height: 210px; background: #52b788; }
    .wave-2 { bottom: -180px; height: 210px; background: #469e77; }
    .wave-3 { bottom: -189px; height: 210px; background: #338153; }

    /* ── BACK ── */
    .back-content {
        padding: 10px 10px 0;
        position: relative;
        z-index: 2;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .emergency-box {
        border: 1.5px solid #2d6a4f;
        border-radius: 5px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 1px 3px rgba(45,106,79,0.1);
    }
    .emergency-header {
        background: linear-gradient(135deg, #1a4a2e, #2d6a4f);
        color: #fff; font-size: 9.5px; font-weight: 700;
        padding: 5px 10px; display: flex; align-items: center; gap: 4px;
    }
    .emergency-fields { padding: 7px 10px 8px; }
    .emerg-row { display: flex; gap: 6px; align-items: baseline; margin-bottom: 5px; }
    .emerg-row:last-child { margin-bottom: 0; }
    .emerg-label { font-size: 9px; font-weight: 700; color: #2d6a4f; text-transform: uppercase; letter-spacing: 0.4px; white-space: nowrap; flex-shrink: 0; width: 46px; }
    .emerg-value { font-size: 11px; color: #222; border-bottom: 0.8px solid #ddd; padding-bottom: 2px; flex: 1; font-weight: 500; }

    .tos-wrap {
        background: #fff; border: 1px solid #e2e8f0;
        border-radius: 5px; padding: 8px 10px; flex: 1;
    }
    .tos-title { font-size: 9px; font-weight: 700; color: #2d6a4f; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 5px; }
    .tos { font-size: 10px; font-weight: 500; color: #333; line-height: 1.8; text-align: justify; }

    .sig-section { display: flex; flex-direction: column; gap: 8px; padding-bottom: 4px; }
    .sig-row { display: flex; justify-content: center; }
    .sig-row.spread { justify-content: space-between; padding: 0 4px; }
    .sig-block { text-align: center; }
    .sig-block .line { border-top: 1px solid #444; margin-bottom: 3px; }
    .sig-block.mayor .line { width: 140px; margin: 0 auto 3px; }
    .sig-block.small .line { width: 100px; margin: 0 auto 2px; }
    .sig-name  { font-size: 10.5px; font-weight: 700; color: #111; line-height: 1.3; }
    .sig-title { font-size: 10px; font-style: italic; color: #2d6a4f; }
    .sig-label { font-size: 9.5px; font-weight: 700; color: #333; }
    .sig-value { font-size: 10.5px; font-weight: 600; color: #111; }
    .sig-img-wrap { height: 26px; display: flex; align-items: flex-end; justify-content: center; margin-bottom: 2px; }
    .sig-img-wrap img { max-height: 92px; max-width: 520px; object-fit: contain; }
    .sig-val-wrap { height: 26px; display: flex; align-items: flex-end; justify-content: center; padding-bottom: 2px; }

    /* ── PRINT ── */
    @media print {
        @page { size: A4 portrait; margin: 0; }
        html, body { margin: 0; padding: 0; background: #fff; }
        body { display: block; padding: 0; }
        .print-btn { display: none !important; }
        .page {
            width: 210mm;
            height: 297mm;
            margin: 0;
            padding: 6mm;
            box-shadow: none;
            page-break-after: always;
            break-after: page;
            page-break-inside: avoid;
        }
        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    }
</style>
</head>
<body>

<button class="print-btn" onclick="window.print()">
    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
    </svg>
    Print ID Cards
</button>

{{-- ═══════════════════════════════════ --}}
{{-- PAGE 1 — FRONTS                     --}}
{{-- ═══════════════════════════════════ --}}
@foreach($drivers->chunk(4) as $chunk)
<div class="page">
    @foreach($chunk as $driver)
    <div class="card">
        <div class="card-header">
            <img src="{{ asset('images/mabini-seal.png') }}" class="header-seal-left" onerror="this.style.display='none'">
            <div class="header-text-block">
                <div class="header-republic">Republic of the Philippines</div>
                <div class="header-lgu">MUNICIPALITY OF MABINI</div>
                <div class="header-province">Province of Pangasinan</div>
            </div>
            <img src="{{ asset('images/bagong-pilipinas.png') }}" class="header-seal-right" onerror="this.style.display='none'">
        </div>

        <div class="card-inner">
            <img src="{{ asset('images/mabini-seal.png') }}" class="watermark" onerror="this.style.display='none'">

            <div class="front-title">Tricycle Identification Card</div>
            <div class="front-subtitle">Official Driver ID &nbsp;·&nbsp; LGU Mabini</div>

            <div class="front-top">
                {{-- Square photo --}}
                <div class="photo-box">
                    @if($driver->photo)
                        <img src="{{ asset('storage/' . $driver->photo) }}">
                    @else
                        <div class="photo-initials">
                            {{ strtoupper(substr($driver->first_name,0,1)) }}{{ strtoupper(substr($driver->last_name,0,1)) }}
                        </div>
                    @endif
                </div>

                <div class="front-right">
                    @if($driver->qr_code)
                    <div class="qr-wrap">
                        {{-- Square QR same size as photo --}}
                        <div class="qr-box">
                            <img src="{{ asset('storage/' . $driver->qr_code) }}">
                        </div>
                    </div>
                    @endif
                    <div class="id-pill">{{ $driver->id_number }}</div>
                    <div class="scan-hint">Scan QR to verify</div>
                </div>
            </div>

            <hr class="section-divider">

            <div class="front-fields">
                <div class="field-row">
                    <div class="field-block">
                        <div class="fl">Full Name</div>
                        <div class="fv">{{ strtoupper($driver->last_name) }}, {{ $driver->first_name }}@if($driver->middle_name) {{ strtoupper(substr($driver->middle_name,0,1)) }}.@endif</div>
                    </div>
                </div>
                <div class="field-row">
                    <div class="field-block">
                        <div class="fl">TODA / Association</div>
                        <div class="fv">{{ $driver->toda }}</div>
                    </div>
                    <div class="field-block narrow">
                        <div class="fl">Status</div>
                        <div class="fv"><span class="status-badge status-{{ $driver->status }}">{{ ucfirst($driver->status) }}</span></div>
                    </div>
                </div>
                <div class="field-row">
                    <div class="field-block">
                        <div class="fl">Plate Number</div>
                        <div class="fv mono">{{ $driver->plate_number }}</div>
                    </div>
                    <div class="field-block">
                        <div class="fl">Body Number</div>
                        <div class="fv mono">{{ $driver->body_number }}</div>
                    </div>
                </div>
                <div class="field-row">
                    <div class="field-block">
                        <div class="fl">Valid Until</div>
                        <div class="fv">{{ $driver->id_expiration_date ? \Carbon\Carbon::parse($driver->id_expiration_date)->format('M d, Y') : '—' }}</div>
                    </div>
                    <div class="field-block">
                        <div class="fl">Barangay</div>
                        <div class="fv">{{ $driver->barangay }}</div>
                    </div>
                </div>
            </div>

            <div class="waves">
                <div class="wave wave-1"></div>
                <div class="wave wave-2"></div>
                <div class="wave wave-3"></div>
            </div>
        </div>
    </div>
    @endforeach

    @for($i = $chunk->count(); $i < 4; $i++)
        <div class="card" style="border:0.5px dashed #ddd; background:#fafafa;"></div>
    @endfor
</div>
@endforeach

{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- PAGE 2 — BACKS                                              --}}
{{-- Swap pairs per row for short-edge duplex alignment:         --}}
{{-- Front [A][B] → Back [B][A]                                 --}}
{{-- Front [C][D] → Back [D][C]                                 --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
@foreach($drivers->chunk(4) as $chunk)
<div class="page">
    @php
        $items = $chunk->values();
        $backOrder = [];
        $backOrder[] = isset($items[1]) ? $items[1] : null;
        $backOrder[] = isset($items[0]) ? $items[0] : null;
        $backOrder[] = isset($items[3]) ? $items[3] : null;
        $backOrder[] = isset($items[2]) ? $items[2] : null;
    @endphp

    @foreach($backOrder as $driver)
        @if($driver)
        <div class="card">
            <div class="card-header">
                <img src="{{ asset('images/mabini-seal.png') }}" class="header-seal-left" onerror="this.style.display='none'">
                <div class="header-text-block">
                    <div class="header-republic">Republic of the Philippines</div>
                    <div class="header-lgu">MUNICIPALITY OF MABINI</div>
                    <div class="header-province">Province of Pangasinan</div>
                </div>
                <img src="{{ asset('images/bagong-pilipinas.png') }}" class="header-seal-right" onerror="this.style.display='none'">
            </div>

            <div class="card-inner">
                <img src="{{ asset('images/mabini-seal.png') }}" class="watermark" onerror="this.style.display='none'">

                <div class="back-content">
                    <div class="emergency-box">
                        <div class="emergency-header">
                            <span>&#9888;</span> In Case of Emergency, Please Notify
                        </div>
                        <div class="emergency-fields">
                            <div class="emerg-row">
                                <div class="emerg-label">Name</div>
                                <div class="emerg-value">{{ $driver->emergency_contact_name ?? '' }}@if($driver->emergency_contact_relation) ({{ $driver->emergency_contact_relation }})@endif</div>
                            </div>
                            <div class="emerg-row">
                                <div class="emerg-label">Address</div>
                                <div class="emerg-value">{{ $driver->address ?? '' }}</div>
                            </div>
                            <div class="emerg-row">
                                <div class="emerg-label">Contact</div>
                                <div class="emerg-value">{{ $driver->emergency_contact_number ?? '' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="tos-wrap">
                        <div class="tos-title">Terms &amp; Conditions of Use</div>
                        <div class="tos">
                            The driver must have their identification card at their person/vehicle at all times
                            during operating hours. The improper use of this identification card like tampering,
                            lending, or borrowing are strictly prohibited and violation will mean disciplinary
                            action meted to the erring driver. This card is the property of the Municipality of
                            Mabini and must be surrendered upon demand by authorized LGU personnel.
                        </div>
                    </div>

                    <div class="sig-section">
                        <div class="sig-row">
                            <div class="sig-block mayor">
                                <div class="sig-img-wrap">
                                    <img src="{{ asset('images/mayor-signature.png') }}" onerror="this.style.display='none'">
                                </div>
                                <div class="line"></div>
                                <div class="sig-name">Hon. Colin A. Reyes</div>
                                <div class="sig-title">Municipal Mayor</div>
                            </div>
                        </div>

                        <div class="sig-row spread">
                            <div class="sig-block small">
                                <div class="sig-img-wrap"></div>
                                <div class="line"></div>
                                <div class="sig-label">Signature of Driver</div>
                            </div>
                            <div style="display:flex; flex-direction:column; gap:8px;">
                                <div class="sig-block small">
                                    <div class="sig-val-wrap">
                                        <span class="sig-value">{{ $driver->id_issue_date ? \Carbon\Carbon::parse($driver->id_issue_date)->format('M d, Y') : \Carbon\Carbon::now()->format('M d, Y') }}</span>
                                    </div>
                                    <div class="line"></div>
                                    <div class="sig-label">Date Assigned</div>
                                </div>
                                <div class="sig-block small">
                                    <div class="sig-val-wrap">
                                        <span class="sig-value">{{ $driver->id_expiration_date ? \Carbon\Carbon::parse($driver->id_expiration_date)->format('M d, Y') : '—' }}</span>
                                    </div>
                                    <div class="line"></div>
                                    <div class="sig-label">Valid Until</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="waves">
                    <div class="wave wave-1"></div>
                    <div class="wave wave-2"></div>
                    <div class="wave wave-3"></div>
                </div>
            </div>
        </div>
        @else
        <div class="card" style="border:0.5px dashed #ddd; background:#fafafa;"></div>
        @endif
    @endforeach
</div>
@endforeach

</body>
</html>

{{--
PRINTING INSTRUCTIONS:
  1. Paper size: A4 portrait
  2. Enable duplex / two-sided — Flip on SHORT EDGE
  3. Uncheck "Headers and footers"
  4. Cut along dashed lines — each piece = complete double-sided ID card

CARD POSITIONS (front page):     BACK PAGE (after short-edge flip):
  [A] [B]                          [B] [A]
  [C] [D]                          [D] [C]
--}}