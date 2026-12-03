@extends('layouts.app')

@section('title', 'Face Recognition Attendance')
<style>

.robot-modal {
    width: 100%;
    max-width: 760px;
    padding: 38px 48px;
    border-radius: 32px;
    background: linear-gradient(180deg, #ffffff 0%, #eff6ff 100%);
    box-shadow: 0 25px 80px rgba(0, 0, 0, .28);
    text-align: center;
    animation: modalPop .4s cubic-bezier(.2,.8,.2,1);
}

.robot-scene {
    height: 330px;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    overflow: hidden;
    margin: 0 auto 18px;
}

.robot-image {
    width: 310px;
    height: 310px;
    object-fit: contain;
    display: block;
    position: relative;
    z-index: 2;
}

.robot-shadow {
    width: 150px;
    height: 18px;
    border-radius: 50%;
    background: rgba(50, 100, 150, .13);
    position: absolute;
    bottom: 12px;
    filter: blur(2px);
    animation: shadowFloat 2.2s ease-in-out infinite;
}

.robot-modal-title {
    font-size: 30px;
    line-height: 1.2;
    font-weight: 800;
    margin-bottom: 10px;
}

.robot-modal-message {
    color: #475569;
    font-size: 17px;
    line-height: 1.5;
    margin: 0 auto 24px;
    overflow-wrap: anywhere;
}

@keyframes modalPop {
    from { opacity: 0; transform: translateY(18px) scale(.94); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}

@keyframes shadowFloat {
    0%, 100% { transform: scaleX(1); opacity: .45; }
    50%      { transform: scaleX(.72); opacity: .2; }
}

@media(max-width: 640px) {
    .robot-modal {
        padding: 25px 18px;
        max-width: 95%;
        border-radius: 24px;
    }

    .robot-scene {
        height: 250px;
    }

    .robot-image {
        width: 240px;
        height: 240px;
    }

    .robot-modal-title {
        font-size: 25px;
    }

    .robot-modal-message {
        font-size: 15px;
    }
}


/* ===== VISUAL REFRESH: bright, clean attendance dashboard ===== */
:root {
    --att-blue: #2563eb;
    --att-cyan: #06b6d4;
    --att-green: #16a34a;
    --att-ink: #172554;
    --att-muted: #64748b;
}

body {
    background: #f3f8ff;
    color: var(--att-ink);
}

.min-h-screen.bg-\[\#ffffff\].flex {
    min-height: 100vh;
    background:
        radial-gradient(circle at 8% 8%, rgba(186, 230, 253, .22), transparent 30%),
        linear-gradient(135deg, #ffffff 0%, #fbfdff 52%, #f5faff 100%) !important;
    gap: 22px;
    padding: 22px;
}

.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:first-child {
    width: 50%;
    padding: 34px !important;
    border: 1px solid rgba(255,255,255,.9);
    border-radius: 28px;
    background: linear-gradient(155deg, #f4fcff 0%, #f5f8ff 52%, #fffaff 100%);
    box-shadow: 0 18px 50px rgba(37, 99, 235, .10);
}

.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:first-child > div {
    max-width: 680px;
    padding: 28px;
    border: 1px solid rgba(255,255,255,.8);
    border-radius: 24px;
    background: rgba(255,255,255,.94);
    box-shadow: 0 12px 35px rgba(30, 64, 175, .08);
    backdrop-filter: blur(12px);
}

.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:first-child h2 {
    color: #174ea6 !important;
    letter-spacing: -.7px;
    text-shadow: 0 2px 12px rgba(37,99,235,.10);
}

.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:first-child > div > div:nth-of-type(2) {
    padding: 8px;
    border-radius: 22px;
    background: linear-gradient(135deg, #60a5fa, #22d3ee, #a78bfa);
    box-shadow: 0 12px 28px rgba(37,99,235,.18);
}

#video {
    display: block;
    border-radius: 16px;
    background: #dbeafe;
    min-height: 260px;
    object-fit: cover;
}

#nik, #nama {
    border: 1px solid #cbdcf5 !important;
    background: #f8fcff !important;
    color: #1e3a8a !important;
    font-weight: 700;
    box-shadow: inset 0 1px 3px rgba(30,64,175,.05);
}

#nik:focus, #nama:focus {
    outline: 3px solid rgba(56,189,248,.22);
}

#submitBtn {
    border: 0;
    border-radius: 14px !important;
    background: linear-gradient(100deg, #16a34a, #22c55e 55%, #14b8a6) !important;
    box-shadow: 0 10px 22px rgba(22,163,74,.22) !important;
    letter-spacing: .8px;
}

#submitBtn:hover {
    filter: brightness(1.04);
    box-shadow: 0 14px 28px rgba(22,163,74,.28) !important;
}

.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:nth-child(2) {
    width: 50%;
    border: 1px solid #e4efff;
    border-radius: 28px;
    background: #ffffff !important;
    box-shadow: 0 18px 50px rgba(30,64,175,.09);
    padding: 34px !important;
}

.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:nth-child(2) h2 {
    color: #173b7a !important;
    letter-spacing: -.8px;
}

#clock {
    color: #2563eb !important;
    font-variant-numeric: tabular-nums;
}

.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:nth-child(2) .bg-white.rounded-xl {
    border: 1px solid #e5efff;
    border-radius: 18px;
    box-shadow: 0 10px 30px rgba(37,99,235,.08) !important;
}

.min-h-screen.bg-\[\#ffffff\].flex table {
    border-collapse: separate;
    border-spacing: 0;
    color: #334155;
    font-size: 13px;
}

.min-h-screen.bg-\[\#ffffff\].flex thead {
    background: linear-gradient(90deg, #eaf4ff, #e5fbff) !important;
    color: #1e40af;
}

.min-h-screen.bg-\[\#ffffff\].flex th {
    white-space: nowrap;
    letter-spacing: .25px;
}

.min-h-screen.bg-\[\#ffffff\].flex tbody tr:nth-child(even) {
    background: #fcfeff;
}

.min-h-screen.bg-\[\#ffffff\].flex tbody tr:hover {
    background: #f2faff;
}

.min-h-screen.bg-\[\#ffffff\].flex td {
    border-bottom: 1px solid #edf2fb;
}

#antiSpoofStatus {
    border: 1px solid rgba(255,255,255,.55);
    backdrop-filter: blur(8px);
}

#submitModal > div {
    border: 1px solid #dbeafe;
    border-radius: 24px !important;
    box-shadow: 0 25px 70px rgba(15,23,42,.25) !important;
}

#submitModal h2 {
    color: #1d4ed8;
}

#submitModal #modalQuantity {
    border: 2px solid #bfdbfe;
    background: #f0f9ff;
    color: #1e40af;
}

#submitModal .order-type-btn {
    border-radius: 12px !important;
}

#submitModal #btnKirim {
    border-radius: 12px !important;
    background: linear-gradient(100deg, #16a34a, #14b8a6) !important;
    box-shadow: 0 8px 18px rgba(22,163,74,.18);
}

#modal {
    background: rgba(15, 35, 75, .52) !important;
    backdrop-filter: blur(7px);
}

.robot-modal {
    border: 1px solid rgba(255,255,255,.9);
    background:
        radial-gradient(circle at 50% 0%, rgba(186,230,253,.65), transparent 42%),
        linear-gradient(160deg, #ffffff 0%, #eff8ff 58%, #f3f0ff 100%) !important;
}

@media (max-width: 1024px) {
    .min-h-screen.bg-\[\#ffffff\].flex {
        gap: 14px;
        padding: 14px;
    }

    .min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:first-child,
    .min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:nth-child(2) {
        padding: 22px !important;
    }

    .min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:first-child > div {
        padding: 20px;
    }
}

@media (max-width: 760px) {
    .min-h-screen.bg-\[\#ffffff\].flex {
        flex-direction: column;
        padding: 12px;
    }

    .min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:first-child,
    .min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:nth-child(2) {
        width: 100%;
        padding: 18px !important;
        border-radius: 22px;
    }

    .min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:first-child > div {
        padding: 16px;
    }

    .min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:nth-child(2) > div:first-child {
        gap: 12px;
        align-items: flex-start;
    }

    #clock {
        font-size: 28px !important;
    }

    #nik {
        font-size: 22pt !important;
    }
}


/* ===== SUMMARY ABSENSI ===== */
.attendance-summary-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin: 18px 0 22px;
}
.attendance-summary-card {
    position: relative;
    overflow: hidden;
    min-height: 125px;
    padding: 16px 18px;
    border: 1px solid rgba(255,255,255,.95);
    border-radius: 18px;
    box-shadow: 0 8px 22px rgba(30,64,175,.07);
}
.attendance-summary-card::after {
    content: "";
    position: absolute;
    width: 90px;
    height: 90px;
    right: -25px;
    bottom: -35px;
    border-radius: 50%;
    background: rgba(255,255,255,.45);
}
.summary-breakfast { background: linear-gradient(135deg, #fff7d6, #ffedaa); color: #854d0e; }
.summary-lunch { background: linear-gradient(135deg, #dff5ff, #c7edff); color: #075985; }
.summary-dinner { background: linear-gradient(135deg, #eee7ff, #ddd2ff); color: #5b21b6; }
.summary-healthy { background: linear-gradient(135deg, #e0fbe9, #c8f5d7); color: #166534; }
.summary-icon { font-size: 23px; line-height: 1; margin-bottom: 9px; }
.summary-label { font-size: 11px; font-weight: 800; letter-spacing: .8px; opacity: .85; }
.summary-value { font-size: 30px; line-height: 1.1; font-weight: 900; margin-top: 5px; font-variant-numeric: tabular-nums; }
.summary-caption { font-size: 11px; font-weight: 600; opacity: .75; margin-top: 3px; }
@media (max-width: 1100px) {
    .attendance-summary-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 480px) {
    .attendance-summary-grid { gap: 8px; }
    .attendance-summary-card { min-height: 112px; padding: 13px; }
    .summary-value { font-size: 25px; }
}


/* ===== FULLSCREEN: hanya tabel absensi yang scroll ===== */
html, body {
    width: 100%;
    height: 100%;
    min-height: 0;
    margin: 0;
    overflow: hidden !important;
    overscroll-behavior: none;
}
.min-h-screen.bg-\[\#ffffff\].flex {
    width: 100%;
    height: 100vh;
    min-height: 0 !important;
    max-height: 100vh;
    box-sizing: border-box;
    overflow: hidden;
    align-items: stretch;
    gap: 16px;
    padding: 14px;
}
.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:first-child,
.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:nth-child(2) {
    height: 100%;
    min-height: 0;
    max-height: 100%;
    box-sizing: border-box;
    overflow: hidden;
}
.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:first-child {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: clamp(10px, 1.8vw, 24px) !important;
}
.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:first-child > div {
    width: 100%;
    max-width: 680px;
    max-height: 100%;
    box-sizing: border-box;
    padding: clamp(12px, 1.8vw, 22px);
    overflow: hidden;
}
.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:first-child h2 {
    margin-bottom: 8px;
    font-size: clamp(20px, 2vw, 28px);
}
.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:first-child > div > div:first-child {
    margin-bottom: 5px;
}
.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:first-child > div > div:first-child img {
    max-height: 54px;
    width: auto;
    max-width: 90%;
}
.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:first-child > div > div:nth-of-type(2) {
    margin-bottom: 10px;
    padding: 6px;
}
#video {
    display: block;
    width: 100%;
    height: clamp(300px, 42vh, 440px);
    max-height: 440px;
    aspect-ratio: auto;
    object-fit: cover;
}
.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:first-child .space-y-4 {
    margin-bottom: 10px;
}
.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:first-child .space-y-4 > div {
    margin-bottom: 6px;
}
#nik {
    height: 54px;
    font-size: 25pt !important;
    padding: 8px 14px !important;
}
#nama {
    height: 52px;
    min-height: 52px;
    padding: 10px 14px !important;
    font-size: 17px !important;
}
.min-h-screen.bg-\\[\\#ffffff\\].flex > .w-1\\/2:first-child label {
    display: block;
    margin-bottom: 6px;
    font-size: 14px;
    font-weight: 700;
}
#submitBtn {
    padding-top: 11px;
    padding-bottom: 11px;
}
.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:nth-child(2) {
    display: flex;
    flex-direction: column;
    padding: clamp(12px, 1.8vw, 24px) !important;
}
.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:nth-child(2) > .flex:first-child {
    flex: 0 0 auto;
    margin-bottom: 10px;
}
.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:nth-child(2) h2 {
    font-size: clamp(20px, 2vw, 28px);
}
.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:nth-child(2) #clock {
    font-size: clamp(24px, 2.5vw, 34px);
    line-height: 1.1;
}
.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:nth-child(2) > .mb-4 {
    flex: 0 0 auto;
    margin-bottom: 8px;
}
.attendance-summary-grid {
    flex: 0 0 auto;
    gap: 9px;
    margin: 3px 0 10px;
}
.attendance-summary-card {
    min-height: 90px;
    padding: 10px 12px;
}
.summary-icon {
    font-size: 19px;
    margin-bottom: 5px;
}
.summary-value {
    font-size: clamp(22px, 2vw, 27px);
}
.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:nth-child(2) > .bg-white.rounded-xl {
    display: flex;
    flex: 1 1 auto;
    flex-direction: column;
    min-height: 0;
    overflow: hidden;
}
.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:nth-child(2) > .bg-white.rounded-xl > .overflow-x-auto {
    flex: 1 1 auto;
    min-height: 0;
    max-height: none !important;
    height: 100%;
    overflow: auto;
    overscroll-behavior: contain;
    scrollbar-gutter: stable;
}
.min-h-screen.bg-\[\#ffffff\].flex thead {
    position: sticky;
    top: 0;
    z-index: 5;
}
.min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:nth-child(2) > .mt-6 {
    flex: 0 0 auto;
    margin-top: 6px;
}
@media (max-height: 800px) and (min-width: 761px) {
    .min-h-screen.bg-\[\#ffffff\].flex { gap: 10px; padding: 9px; }
    .min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:first-child,
    .min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:nth-child(2) { padding: 10px !important; }
    .min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:first-child > div { padding: 10px; }
    #video {
        height: clamp(260px, 34vh, 360px);
        max-height: 360px;
    }
    #nik {
        height: 48px;
        font-size: 22pt !important;
    }
    #nama {
        height: 48px;
        min-height: 48px;
    }
    .attendance-summary-card { min-height: 74px; padding: 7px 9px; }
    .summary-icon { font-size: 16px; margin-bottom: 3px; }
    .summary-value { font-size: 21px; }
}
@media (max-width: 760px) {
    html, body { height: auto; min-height: 100%; overflow: auto !important; }
    .min-h-screen.bg-\[\#ffffff\].flex {
        height: auto; min-height: 100vh; max-height: none;
        overflow: visible; flex-direction: column;
    }
    .min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:first-child,
    .min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:nth-child(2) {
        height: auto; max-height: none; overflow: visible;
    }
    .min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:nth-child(2) { min-height: 650px; }
    .min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:nth-child(2) > .bg-white.rounded-xl { min-height: 360px; }
    .min-h-screen.bg-\[\#ffffff\].flex > .w-1\/2:nth-child(2) > .bg-white.rounded-xl > .overflow-x-auto { min-height: 360px; }
}

</style>
@section('content')
<div class="min-h-screen bg-[#ffffff] flex">
    <!-- Left Side -->
    <div class="w-1/2 flex items-center justify-center p-8">
        <div class="w-full max-w-2xl text-center">

            <!-- Logo -->
            <div class="mb-2 flex justify-center">
                <img src="{{ asset('logo-dark.png') }}" class="w-100 h-auto object-contain" alt="Logo">
            </div>

            <h2 class="text-3xl font-bold text-white mb-4">Absen Face Recognition</h2>

            <!-- Camera -->
            <div class="bg-zinc-200 rounded-2xl overflow-hidden shadow-2xl mb-6 relative">
                <video id="video" autoplay playsinline class="w-full h-auto" style="transform: scaleX(-1);"></video>
                <canvas id="canvas" class="hidden"></canvas>

                <!-- Anti-Spoofing Status Overlay -->
                <div id="antiSpoofStatus" class="absolute top-4 left-4 px-4 py-2 rounded-lg font-bold text-sm shadow-lg hidden">
                    <span id="spoofLabel"></span>
                    <span id="spoofScore" class="text-xs ml-2"></span>
                </div>
            </div>

            <!-- Auto-fill NIK / Name -->
            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-black text-sm mb-2">NIK</label>
                    <input id="nik" disabled class="w-full px-2 bg-zinc-200 rounded-lg" style="font-size: 30pt" />
                </div>

                <div>
                    <label class="block text-black text-sm mb-2">Nama</label>
                    <input id="nama" disabled class="w-full px-4 py-3 bg-zinc-200 rounded-lg" />
                </div>
            </div>

            <!-- Submit -->
            <button id="submitBtn" type="button" onclick="openSubmitModal()"
                class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-lg shadow-lg transition hover:scale-105">
                SUBMIT
            </button>

            {{-- <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-blue-200 hover:text-white text-sm" target="_blank">Admin Login →</a>
            </div> --}}
        </div>
    </div>

    <!-- RIGHT SIDE LIST -->
    <div class="w-1/2 bg-white p-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-bold text-gray-900">DAFTAR ABSENSI</h2>
            <div class="text-right">
                <div class="text-sm text-gray-500">{{ now()->format('d F Y') }}</div>
                <div id="clock" class="text-4xl font-bold text-gray-900"></div>
            </div>
        </div>

        <!-- Meal Type -->
        <div class="mb-4">
            @if($currentMealType)
                <span class="px-4 py-2 rounded-full text-sm font-bold
                    @if($currentMealType === 'breakfast') bg-yellow-100 text-yellow-800
                    @elseif($currentMealType === 'lunch') bg-blue-100 text-blue-800
                    @else bg-purple-100 text-purple-800
                    @endif">
                    Current: {{ ucfirst($currentMealType) }}
                </span>
            @else
                <span class="px-4 py-2 rounded-full text-sm font-bold bg-red-100 text-red-800">
                    Jam makan sudah tutup
                </span>
            @endif
        </div>


        <!-- SUMMARY ABSENSI HARI INI -->
        <div class="attendance-summary-grid">
            <div class="attendance-summary-card summary-breakfast">
                <div class="summary-icon">🌅</div>
                <div class="summary-label">BREAKFAST</div>
                <div class="summary-value">{{ number_format($summary->breakfast ?? 0) }}</div>
                <div class="summary-caption">Porsi</div>
            </div>
            <div class="attendance-summary-card summary-lunch">
                <div class="summary-icon">☀️</div>
                <div class="summary-label">LUNCH</div>
                <div class="summary-value">{{ number_format($summary->lunch ?? 0) }}</div>
                <div class="summary-caption">Porsi</div>
            </div>
            <div class="attendance-summary-card summary-dinner">
                <div class="summary-icon">🌙</div>
                <div class="summary-label">DINNER</div>
                <div class="summary-value">{{ number_format($summary->dinner ?? 0) }}</div>
                <div class="summary-caption">Porsi</div>
            </div>
            <div class="attendance-summary-card summary-healthy">
                <div class="summary-icon">🥗</div>
                <div class="summary-label">MENU SEHAT</div>
                <div class="summary-value">{{ number_format($summary->menu_sehat ?? 0) }}</div>
                <div class="summary-caption">Porsi</div>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto" style="max-height: calc(100vh - 250px);">
                <table class="min-w-full">
                    <thead class="bg-blue-100 sticky top-0">
                        <tr class="text-left">
                            <th class="px-4 py-3 text-xs font-bold">No.</th>
                            <th class="px-4 py-3 text-xs font-bold">NIK</th>
                            <th class="px-4 py-3 text-xs font-bold">Nama</th>
                            <th class="px-4 py-3 text-xs font-bold">Tanggal & Waktu</th>
                            <th class="px-4 py-3 text-xs font-bold">Jumlah</th>
                            <th class="px-4 py-3 text-xs font-bold">Order Type</th>
                            {{-- <th class="px-4 py-3 text-xs font-bold">Kategori</th> --}}
                            <th class="px-4 py-3 text-xs font-bold">Wajah</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        @foreach($attendances as $i => $a)
                        <tr>
                            <td class="px-4 py-3">{{ $i+1 }}</td>
                            <td class="px-4 py-3">{{ $a->nik }}</td>
                            <td class="px-4 py-3">{{ $a->employee->name ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $a->attendance_time->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 font-semibold">{{ $a->quantity }}</td>
                            {{-- <td class="px-4 py-">{{ $a->order_type }}</td> --}}
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded text-xs font-semibold
                                    @if($a->order_type==='Take Away') bg-yellow-100 text-yellow-800
                                    @elseif($a->order_type==='Dine In') bg-blue-100 text-blue-800
                                    @else bg-purple-100 text-purple-800 @endif">
                                    {{ ucfirst($a->order_type) }}
                                </span>
                            </td>
                            {{-- <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded text-xs font-semibold
                                    @if($a->meal_type==='breakfast') bg-yellow-100 text-yellow-800
                                    @elseif($a->meal_type==='lunch') bg-blue-100 text-blue-800
                                    @else bg-purple-100 text-purple-800 @endif">
                                    {{ ucfirst($a->meal_type) }}
                                </span>
                            </td> --}}
                            {{-- <td class="px-4 py-3">
                                @if($a->is_real_face === null)
                                    <span class="px-2 py-1 rounded text-xs font-semibold bg-gray-100 text-gray-600">N/A</span>
                                @elseif($a->is_real_face)
                                    <span class="px-2 py-1 rounded text-xs font-semibold bg-green-100 text-green-800">✓ REAL</span>
                                @else
                                    <span class="px-2 py-1 rounded text-xs font-semibold bg-red-100 text-red-800">⚠ FAKE</span>
                                @endif
                            </td> --}}
                            <td class="px-4 py-3">
                                @if($a->is_real_face === null)
                                    <span class="px-2 py-1 rounded text-xs font-semibold bg-gray-100 text-gray-600">N/A</span>
                                @elseif($a->is_real_face)
                                    <span class="px-2 py-1 rounded text-xs font-semibold bg-green-100 text-green-800">✓</span>
                                @else
                                    <span class="px-2 py-1 rounded text-xs font-semibold bg-red-100 text-red-800">⚠</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>

        <div class="mt-6 text-center text-sm text-gray-500">
            © 2025 IT-SIMS. All rights reserved
        </div>
    </div>
</div>

<!-- SUBMIT MODAL -->
<div id="submitModal" class="hidden fixed inset-0 bg-black/60 flex items-center justify-center z-50">
    <div class="bg-white w-full max-w-2xl rounded-2xl p-8 shadow-xl relative">

        <!-- Tombol Exit -->
        <button type="button" onclick="closeSubmitModal()"
            class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 text-xl font-bold">
            ✕
        </button>

        <h2 class="text-2xl font-bold text-center mb-6">SUBMIT ABSENSI</h2>

        <!-- ================= JUMLAH MAKANAN ================= -->
        <label class="block mb-2 font-semibold text-gray-700">
            Jumlah Makanan
        </label>

        <div class="flex items-center justify-between mb-6">

            <button type="button"
                onclick="changeQty(-1)"
                class="w-20 h-20 rounded-xl bg-gray-200 hover:bg-gray-300 text-5xl font-bold transition active:scale-95 flex items-center justify-center">
                −
            </button>

            <input id="modalQuantity"
                type="number"
                value="1"
                min="1"
                max="10"
                disabled
                class="w-32 h-20 text-center border rounded-xl font-bold text-4xl">

            <button type="button"
                onclick="changeQty(1)"
                class="w-20 h-20 rounded-xl bg-gray-200 hover:bg-gray-300 text-5xl font-bold transition active:scale-95 flex items-center justify-center">
                +
            </button>

        </div>

        <!-- ================= TIPE AMBIL MAKANAN ================= -->
        <label class="block mb-2 font-semibold text-gray-700">
            Tipe Ambil Makanan
        </label>

        <div class="grid grid-cols-3 gap-3 mb-6">
            <button type="button"
                id="btnDineIn"
                onclick="setOrderType('Dine In')"
                class="order-type-btn bg-green-600 text-white border border-green-600 py-3 rounded-lg font-bold transition">
                Makan Di Kantin
            </button>

            <button type="button"
                id="btnTakeAway"
                onclick="setOrderType('Take Away')"
                class="order-type-btn bg-white text-gray-700 border border-gray-300 hover:bg-gray-100 py-3 rounded-lg font-bold transition">
                Bungkus
            </button>

            <button type="button"
                id="btnMenuSehat"
                onclick="setOrderType('Menu Sehat')"
                class="order-type-btn bg-white text-gray-700 border border-gray-300 hover:bg-gray-100 py-3 rounded-lg font-bold transition">
                Menu Sehat
            </button>
        </div>

        <input type="hidden" id="orderType" value="Dine In">

        <!-- ================= RATING MAKANAN ================= -->
        <label class="block mb-2 font-semibold text-gray-700">
            Rating Makanan
        </label>

        <div id="ratingStars"
            class="flex justify-between mb-3 text-4xl cursor-pointer select-none">

            <span data-value="1" class="star text-gray-300 transition duration-200">★</span>
            <span data-value="2" class="star text-gray-300 transition duration-200">★</span>
            <span data-value="3" class="star text-gray-300 transition duration-200">★</span>
            <span data-value="4" class="star text-gray-300 transition duration-200">★</span>
            <span data-value="5" class="star text-gray-300 transition duration-200">★</span>

        </div>

        <p id="ratingText" class="text-center text-sm text-gray-600 mb-6 italic">
            Belum ada rating
        </p>

        <input type="hidden" id="ratingValue" value="">

        <!-- ================= BUTTON ================= -->
        <button type="button" id="btnKirim" onclick="submitAttendance()"
            class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg font-bold">
            KIRIM
        </button>

    </div>
</div>
<!-- Preload animasi robot agar gambar sudah siap sebelum modal dibuka -->
<link rel="preload" as="image" href="{{ asset('images/robot-absensi-berhasil-animasi.svg') }}" fetchpriority="high">
<link rel="preload" as="image" href="{{ asset('images/robot-absensi-gagal-animasi.svg') }}" fetchpriority="high">

<!-- GENERIC MODAL -->
<div id="modal"
     class="hidden fixed inset-0 items-center justify-center z-[9999] p-4">

    <div id="modalContent" class="w-full flex justify-center"></div>

</div>

<!-- CSRF meta jika layout belum menyertakan -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
    document.addEventListener('focusin', function (e) {
    if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') {
        try {
            window.location.href = "ms-inputapp:";
        } catch (err) {}
    }
});
// ================= QUANTITY =================
function changeQty(amount) {
    const input = document.getElementById("modalQuantity");
    let current = parseInt(input.value);

    current += amount;

    if (current < 1) current = 1;
    if (current > 10) current = 10;

    input.value = current;
}
document.addEventListener("DOMContentLoaded", function () {

    const stars = document.querySelectorAll("#ratingStars .star");
    const ratingText = document.getElementById("ratingText");
    const ratingInput = document.getElementById("ratingValue");

    const ratingDescriptions = {
        1: "Sangat Tidak Enak",
        2: "Kurang Enak",
        3: "Cukup",
        4: "Enak",
        5: "Sangat Enak"
    };

    let currentRating = 0;

    stars.forEach(star => {

        star.addEventListener("mouseover", function () {
            highlightStars(this.dataset.value);
        });

        star.addEventListener("mouseout", function () {
            highlightStars(currentRating);
        });

        star.addEventListener("click", function () {

            currentRating = parseInt(this.dataset.value);

            // ✅ Simpan ke hidden input
            ratingInput.value = currentRating;

            highlightStars(currentRating);

            ratingText.textContent = ratingDescriptions[currentRating];

        });

    });

    function highlightStars(rating) {
        stars.forEach(star => {
            if (parseInt(star.dataset.value) <= rating) {
                star.classList.remove("text-gray-300");
                star.classList.add("text-yellow-400");
            } else {
                star.classList.remove("text-yellow-400");
                star.classList.add("text-gray-300");
            }
        });
    }

});

function setOrderType(type) {
    const orderTypeInput = document.getElementById("orderType");
    const btnDineIn = document.getElementById("btnDineIn");
    const btnTakeAway = document.getElementById("btnTakeAway");
    const btnMenuSehat = document.getElementById("btnMenuSehat");

    orderTypeInput.value = type;

    // Reset semua tombol ke default
    const defaultClass =
        "order-type-btn bg-white text-gray-700 border border-gray-300 hover:bg-gray-100 py-3 rounded-lg font-bold transition";

    btnDineIn.className = defaultClass;
    btnTakeAway.className = defaultClass;
    btnMenuSehat.className = defaultClass;

    // Class tombol aktif
    const activeClass =
        "order-type-btn bg-green-600 text-white border border-green-600 py-3 rounded-lg font-bold transition";

    if (type === "Dine In") {
        btnDineIn.className = activeClass;
    } else if (type === "Take Away") {
        btnTakeAway.className = activeClass;
    } else if (type === "Menu Sehat") {
        btnMenuSehat.className = activeClass;
    }
}

/* =============================
      CLOCK
============================= */
function updateClock() {
    const now = new Date();
    document.getElementById('clock').textContent =
        now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
}
setInterval(updateClock, 1000);
updateClock();


/* =============================
      CAMERA
============================= */
const video = document.getElementById("video");
const canvas = document.getElementById("canvas");
const nikInput = document.getElementById("nik");
const namaInput = document.getElementById("nama");

let isRecognizing = false;
let lastRecognized = null;

// Start camera safely
if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
    navigator.mediaDevices.getUserMedia({ video: true })
        .then(stream => {
            video.srcObject = stream;
        })
        .catch(err => {
            console.error("Camera error:", err);
        });
} else {
    console.warn("getUserMedia not supported");
}

/* =============================
      AUTO RECOGNITION
============================= */
setInterval(async () => {
    if (isRecognizing) return;
    isRecognizing = true;

    try {
        if (!video.videoWidth || !video.videoHeight) return;
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;

        const ctx = canvas.getContext("2d");
        ctx.save();
        ctx.scale(-1, 1);
        ctx.drawImage(video, -canvas.width, 0);
        ctx.restore();

        const base64 = canvas.toDataURL("image/jpeg");

        const res = await fetch("{{ route('checkin') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                image: base64,
                recognize_only: true
            })
        });

        const data = await res.json();

        // Debug: log response data
        console.log("Recognition response:", data);

        // Update Anti-Spoofing Status Display
        const statusDiv = document.getElementById("antiSpoofStatus");
        const labelSpan = document.getElementById("spoofLabel");
        const scoreSpan = document.getElementById("spoofScore");

        if (data.is_real_face !== null && data.is_real_face !== undefined) {
            statusDiv.classList.remove("hidden");

            if (data.is_real_face) {
                // Real Face
                statusDiv.classList.remove("bg-red-500");
                statusDiv.classList.add("bg-green-500", "text-white");
                labelSpan.textContent = "🔒 REAL";
                scoreSpan.textContent = `(${data.anti_spoofing_score?.toFixed(3) || ''})`;
            } else {
                // Fake Face
                statusDiv.classList.remove("bg-green-500");
                statusDiv.classList.add("bg-red-500", "text-white");
                labelSpan.textContent = "⚠️ FAKE";
                scoreSpan.textContent = `(${data.anti_spoofing_score?.toFixed(3) || ''})`;
            }
        } else {
            // No anti-spoofing data
            statusDiv.classList.add("hidden");
        }

        if (data.success && data.nik && data.nik !== lastRecognized) {
            nikInput.value = data.nik;
            namaInput.value = data.employee_name || '';
            lastRecognized = data.nik;
        }

    } catch (e) {
        console.log("Recognition error:", e);
    } finally {
        isRecognizing = false;
    }

}, 2000);

/* =============================
      OPEN / CLOSE SUBMIT MODAL
============================= */
function openSubmitModal() {
    if (!nikInput.value) {
        return showModal("error", "Error", "Wajah belum terdeteksi!");
        // setTimeout(() => {
        //     modal.classList.add("hidden");
        //     location.reload();
        // }, 3000);
    }
    document.getElementById("submitModal").classList.remove("hidden");
}

function closeSubmitModal() {
    const modal = document.getElementById("submitModal");
    if (modal) modal.classList.add("hidden");
}

// Tutup modal submit saat klik di luar konten modal (overlay)
const submitModalEl = document.getElementById('submitModal');
if (submitModalEl) {
    submitModalEl.addEventListener('click', function(e) {
        if (e.target === this) closeSubmitModal();
    });
}

// Tutup modal dengan tombol Esc
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeSubmitModal();
        closeModal(false);
    }
});

/* =============================
      SUBMIT ATTENDANCE
============================= */
async function submitAttendance() {
    const btn = document.getElementById("btnKirim");
    btn.disabled = true;
    btn.innerText = "PROSES...";
    btn.classList.add("opacity-50", "cursor-not-allowed");

    const quantity = document.getElementById("modalQuantity").value;
    const rating = document.getElementById("ratingValue").value;
    const orderType = document.getElementById("orderType").value;
    // const remarks  = document.getElementById("modalRemarks").value;

    if (!nikInput.value) {
        btn.disabled = false;
        btn.innerText = "KIRIM";
        btn.classList.remove("opacity-50", "cursor-not-allowed");

        closeSubmitModal();
        return showModal("error", "Error", "NIK kosong. Coba ulang deteksi wajah.");
    }

    // ambil gambar current
    if (!video.videoWidth || !video.videoHeight) {
        btn.disabled = false;
        btn.innerText = "KIRIM";
        btn.classList.remove("opacity-50", "cursor-not-allowed");

        return showModal("error", "Error", "Kamera belum siap.");
    }

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    const ctx = canvas.getContext("2d");
    ctx.save();
    ctx.scale(-1, 1);
    ctx.drawImage(video, -canvas.width, 0);
    ctx.restore();

    const imageData = canvas.toDataURL("image/jpeg");

    try {
        const res = await fetch("{{ route('checkin') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                image: imageData,
                quantity: quantity,
                rating: rating,
                order_type: orderType,
                // remarks: remarks,
                recognize_only: false
            })
        });

        const data = await res.json();

        // aktifkan tombol kembali
        btn.disabled = false;
        btn.innerText = "KIRIM";
        btn.classList.remove("opacity-50", "cursor-not-allowed");

        if (data.success) {
            closeSubmitModal();

            showModal("success", "Berhasil", data.message);

            setTimeout(() => {
                document.getElementById("modal").classList.add("hidden");
                location.reload();
            }, 2000);

        } else {
            closeSubmitModal();

            showModal("error", "Gagal", data.message);

            setTimeout(() => {
                document.getElementById("modal").classList.add("hidden");
                location.reload();
            }, 2000);

        }

    } catch (e) {
        console.error("Submit error:", e);

        // aktifkan tombol kembali walau error
        btn.disabled = false;
        btn.innerText = "KIRIM";
        btn.classList.remove("opacity-50", "cursor-not-allowed");

        showModal("error", "Gagal", "Terjadi kesalahan. Coba lagi.");
        setTimeout(() => {
            document.getElementById("modal").classList.add("hidden");
            location.reload();
        }, 3000);
    }
}

function showModal(type, title, message, reload = false) {
    const modal = document.getElementById("modal");
    const modalContent = document.getElementById("modalContent");

    const isSuccess = type === "success";

    const config = {
        success: {
            color: "#16a34a",
            robot: "{{ asset('images/robot-absensi-berhasil-animasi.svg') }}",
            button: "#16a34a",
            buttonText: "#ffffff"
        },
        error: {
            color: "#dc2626",
            robot: "{{ asset('images/robot-absensi-gagal-animasi.svg') }}",
            button: "#dc2626",
            buttonText: "#ffffff"
        },
        warning: {
            color: "#d97706",
            robot: "{{ asset('images/robot-absensi-gagal-animasi.svg') }}",
            button: "#d97706",
            buttonText: "#ffffff"
        },
        info: {
            color: "#2563eb",
            robot: "{{ asset('images/robot-absensi-berhasil-animasi.svg') }}",
            button: "#2563eb",
            buttonText: "#ffffff"
        }
    };

    const selected = config[type] || config.info;

    modalContent.innerHTML = `
        <div class="robot-modal">
            <div class="robot-scene">
                <div class="robot-shadow"></div>
                <img
                    class="robot-image"
                    src="${selected.robot}"
                    alt="${isSuccess ? 'Robot berhasil' : 'Robot gagal'}"
                >
            </div>

            <h3 id="robotModalTitle" class="robot-modal-title"></h3>
            <p id="robotModalMessage" class="robot-modal-message"></p>

            <button
                type="button"
                id="robotModalButton"
                class="px-10 py-3 rounded-xl font-bold shadow-md transition hover:scale-105 active:scale-95"
            >
                OK
            </button>
        </div>
    `;

    // Gunakan textContent agar pesan dari server tidak diperlakukan sebagai HTML.
    document.getElementById("robotModalTitle").textContent = title;
    document.getElementById("robotModalMessage").textContent = message;

    const button = document.getElementById("robotModalButton");
    button.style.backgroundColor = selected.button;
    button.style.color = selected.buttonText;
    button.addEventListener("click", function () {
        closeModal(reload);
    });

    if (modal) {
        modal.classList.remove("hidden");
        modal.classList.add("flex");
    }
}

function closeModal(reload=false) {
    const modal = document.getElementById("modal");
    if (modal) {
        modal.classList.add("hidden");
        modal.classList.remove("flex");
    }
    if (reload) location.reload();
}
</script>

@endsection
