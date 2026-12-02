@extends('layout')

@section('title', 'Denah lantai')
@section('content')
@php
    $days = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];
    $activeFloor = $tourFloors[$initialFloor];
@endphp

<style>
    #main-content {
        padding-top: 16px;
    }

    .vt360-page :is(h1, h2) {
        font: 500 clamp(24px, 3vw, 30px)/1.2 Georgia, "Times New Roman", serif;
    }

    .vt360-page {
        --map-free-background: #e2f2e4;
        --map-free-text: #245338;
        --map-busy-background: #f8e1e1;
        --map-busy-text: #842f31;
        display: grid;
        gap: 16px;
    }

    .vt360-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 20px;
    }

    .vt360-map-filters > summary {
        display: none;
    }

    .vt360-filter-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        align-items: end;
    }

    .vt360-field {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }

    .vt360-field label {
        margin: 0;
        font-size: 13px;
        color: var(--muted);
    }

    .vt360-field select,
    .vt360-field input[type="time"] {
        width: 100%;
        min-height: 44px;
        padding: 8px 12px;
        border-radius: 8px;
        background: var(--surface);
        font-size: 14px;
    }

    .vt360-time-row {
        display: flex;
        flex-wrap: wrap;
        align-items: end;
        justify-content: space-between;
        gap: 12px;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid var(--border);
    }

    .vt360-time-form {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) auto;
        align-items: end;
        gap: 8px;
    }

    .vt360-summary-badges {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        color: var(--muted);
        font-size: 13px;
        font-variant-numeric: tabular-nums;
    }

    .vt360-summary-badges > span {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .vt360-summary-badges > span::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }

    .vt360-badge-free::before {
        background: var(--map-free-text);
    }

    .vt360-badge-busy::before {
        background: var(--map-busy-text);
    }

    .vt360-room-tile.is-free,
    .vt360-status-banner.is-free {
        background: var(--map-free-background);
        color: var(--map-free-text);
    }

    .vt360-room-tile.is-busy,
    .vt360-status-banner.is-busy,
    .vt360-schedule-item.is-current {
        background: var(--map-busy-background);
        color: var(--map-busy-text);
    }

    .vt360-main-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 16px;
        align-items: start;
    }

    @media (max-width: 960px) {
        .vt360-main-layout {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 680px) {
        .vt360-card {
            padding: 12px;
        }

        .vt360-map-filters:not([open]) {
            padding-block: 0;
        }

        .vt360-map-filters > summary {
            display: list-item;
            align-content: center;
            min-height: 44px;
            color: var(--primary);
            cursor: pointer;
            font-weight: 600;
        }

        .vt360-map-filters[open] > summary {
            margin-bottom: 8px;
        }

        .vt360-filter-grid,
        .vt360-time-form {
            width: 100%;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .vt360-time-form .button {
            grid-column: 1 / -1;
            justify-self: start;
        }
    }

    .vt360-viewer-box {
        position: relative;
        width: 100%;
        padding: 20px;
        border-radius: var(--radius);
        overflow: hidden;
        border: 1px solid var(--border);
        background: var(--surface);
    }

    .vt360-viewer-box.is-playing {
        height: clamp(320px, 65vw, 580px);
        background: #0d1d18;
    }

    .vt360-viewer-box:not(.is-playing) :is(.vt360-viewer-topbar, .vt360-bottom-left-watermark) {
        display: none;
    }

    .vt360-tour-placeholder {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px 20px;
    }

    .vt360-tour-placeholder h2 {
        margin: 0 0 4px;
        font-size: 24px;
    }

    .vt360-tour-placeholder p {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
    }

    .vt360-tour-placeholder .button {
        border-color: var(--border);
        background: var(--surface);
        color: var(--primary);
    }

    .vt360-tour-placeholder .button:hover {
        background: var(--success-background);
    }

    .vt360-tour-placeholder[hidden],
    .vt360-tour-placeholder .button[hidden] {
        display: none;
    }

    @media (max-width: 680px) {
        .vt360-viewer-box {
            padding: 12px;
        }
    }

    .vt360-viewer-box:fullscreen {
        height: 100vh;
        border-radius: 0;
    }

    .vt360-iframe {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        border: 0;
        visibility: hidden;
    }

    .vt360-viewer-box.is-playing .vt360-iframe {
        visibility: visible;
    }

    .vt360-viewer-topbar {
        position: absolute;
        top: 14px;
        right: 14px;
        z-index: 5;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        pointer-events: none;
    }

    .vt360-bottom-left-watermark {
        position: absolute;
        bottom: 22px;
        left: 22px;
        z-index: 5;
        padding: 10px 16px;
        border-radius: 12px;
        background: rgba(14, 31, 26, 0.78);
        backdrop-filter: blur(6px);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.18);
        pointer-events: none;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.35);
    }

    .vt360-bottom-left-watermark strong {
        display: block;
        font-size: 22px;
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: 0.01em;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.6);
    }

    .vt360-bottom-left-watermark span {
        display: block;
        margin-top: 3px;
        font-size: 14px;
        font-weight: 600;
        color: #b7eed0;
        text-shadow: 0 2px 6px rgba(0, 0, 0, 0.6);
    }

    .vt360-viewer-actions {
        display: flex;
        gap: 8px;
        pointer-events: auto;
    }

    .vt360-action-btn {
        display: inline-flex;
        align-items: center;
        min-height: 44px;
        padding: 8px 12px;
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        background: rgba(14, 31, 26, 0.85);
        color: #ffffff;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .vt360-action-btn:hover {
        background: var(--primary);
    }

    .vt360-schematic {
        min-width: 0;
    }

    .vt360-schematic h1 {
        margin: 0;
    }

    .vt360-schematic-note {
        margin: 4px 0 8px;
        color: var(--muted);
        font-size: 14px;
    }

    .vt360-schematic-floor {
        --plan-gap: 4px;
        --plan-border: #a49a85;
        --plan-corridor: #e8dfca;
        container-type: inline-size;
    }

    .vt360-atrium-plan {
        display: grid;
        grid-template-columns: minmax(44px, 1.2fr) repeat(6, minmax(0, 1fr)) minmax(48px, 1.4fr);
        grid-template-rows: minmax(56px, auto) repeat(6, minmax(24px, auto)) minmax(56px, auto);
        grid-template-areas:
            "toilet f29 f29 f28 f28 f26 f26 ."
            "lift-a walkway walkway walkway walkway walkway walkway f25"
            "lift-a walkway walkway walkway walkway walkway walkway f25"
            "passage walkway walkway walkway walkway walkway walkway f24"
            "lift-b walkway walkway walkway walkway walkway walkway f24"
            "lift-b walkway walkway walkway walkway walkway walkway f23"
            "stairs walkway walkway walkway walkway walkway walkway f23"
            ". f21 f21 f21 f22 f22 f22 .";
        gap: var(--plan-gap);
    }

    .vt360-atrium-edge,
    .vt360-atrium-walkway {
        border: 1px solid var(--plan-border);
        color: #514b3e;
        text-align: center;
        font-size: clamp(11px, 2.2vw, 13px);
    }

    .vt360-atrium-edge {
        display: grid;
        place-items: center;
        padding: 4px 2px;
        background: #fffdf7;
    }

    .vt360-atrium-toilet {
        grid-area: toilet;
        background: #cceeea;
    }

    .vt360-atrium-lift {
        background: #d3e3fa;
    }

    .vt360-atrium-lift-a {
        grid-area: lift-a;
    }

    .vt360-atrium-lift-b {
        grid-area: lift-b;
    }

    .vt360-atrium-stairs {
        grid-area: stairs;
        background: #cbe4ce;
    }

    .vt360-atrium-passage {
        grid-area: passage;
        z-index: 1;
        margin-inline-end: calc(-1px - var(--plan-gap));
        border-inline-end: 0;
        background: var(--plan-corridor);
    }

    .vt360-atrium-room-f23 {
        grid-area: f23;
    }

    .vt360-room-no-data {
        align-content: center;
        gap: 2px;
        background: #eee3dc;
    }

    .vt360-room-no-data span {
        font-size: 11px;
        line-height: 1.2;
    }

    .vt360-atrium-walkway {
        grid-area: walkway;
        display: grid;
        grid-template-rows: 1fr auto 1fr;
        justify-items: center;
        align-items: center;
        min-height: clamp(168px, 25vw, 228px);
        padding: 4px;
        background: var(--plan-corridor);
    }

    .vt360-atrium-void {
        display: grid;
        place-content: center;
        width: min(64%, 232px);
        min-height: clamp(60px, 12vw, 92px);
        padding: 4px;
        border: 2px solid #6c8c83;
        background: #e4eeeb;
        color: #294b43;
    }

    .vt360-atrium-void strong {
        font-size: 16px;
    }

    .vt360-room-bank h3 {
        margin: 0 0 8px;
        color: #514b3e;
        font-size: 13px;
        font-weight: 600;
    }

    .vt360-classroom-scroll {
        overflow-x: auto;
    }

    .vt360-room-bank + .vt360-room-bank {
        margin-top: 16px;
    }

    .vt360-scroll-hint {
        display: none;
        margin: 0 0 8px;
        color: var(--muted);
        font-size: 12px;
    }

    @container (width < 588px) {
        [data-floor-plan="F3"] .vt360-scroll-hint {
            display: block;
        }
    }

    @container (width < 442px) {
        [data-floor-plan="F4"] .vt360-scroll-hint {
            display: block;
        }
    }

    .vt360-classroom-note {
        margin: 0 0 8px;
        color: var(--muted);
        font-size: 13px;
    }

    .vt360-classroom-plan {
        display: grid;
        width: 100%;
        min-width: 588px;
        aspect-ratio: 21 / 16;
        grid-template: repeat(32, minmax(0, 1fr)) / repeat(42, minmax(0, 1fr));
    }

    .vt360-classroom-plan > :is(.vt360-room-tile, .vt360-atrium-edge) {
        margin: calc(var(--plan-gap) / 2);
    }

    .vt360-classroom-plan .vt360-room-tile {
        min-height: 0;
        padding-block: 0;
        line-height: 1.15;
    }

    .vt360-classroom-plan .vt360-room-tile:focus-visible {
        z-index: 1;
    }

    [data-floor-plan="F4"] .vt360-classroom-plan {
        min-width: 442px;
        aspect-ratio: 34 / 25;
        grid-template: repeat(25, minmax(0, 1fr)) / repeat(34, minmax(0, 1fr));
    }

    .vt360-classroom-plan > .vt360-classroom-aisle {
        margin: 0;
        padding-block: 0;
        background: var(--plan-corridor);
    }

    .vt360-classroom-aisle[data-aisle="left"] {
        z-index: 1;
        margin-inline: calc(var(--plan-gap) / 2) -1px;
        border-inline-end: 0;
    }

    .vt360-classroom-aisle:is([data-aisle="upper"], [data-aisle="lower"]) {
        z-index: 1;
        margin-inline: -1px calc(var(--plan-gap) / 2);
        border-inline-start: 0;
    }

    .vt360-room-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 100px), 1fr));
        gap: 8px;
        padding: 8px;
        border: 1px solid var(--plan-border);
        background: var(--plan-corridor);
    }

    .vt360-room-tile {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-width: 0;
        min-height: 60px;
        padding: 4px 2px;
        border: 1px solid #958873;
        border-radius: 3px;
        font: inherit;
        line-height: 1.35;
        text-align: center;
        cursor: pointer;
    }

    .vt360-room-tile strong {
        font-size: 16px;
        font-variant-numeric: tabular-nums;
    }

    .vt360-room-tile span {
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .vt360-atrium-plan [data-room-code="F2.9"] {
        grid-area: f29;
    }

    .vt360-atrium-plan [data-room-code="F2.8"] {
        grid-area: f28;
    }

    .vt360-atrium-plan [data-room-code="F2.6"] {
        grid-area: f26;
    }

    .vt360-atrium-plan [data-room-code="F2.5"] {
        grid-area: f25;
    }

    .vt360-atrium-plan [data-room-code="F2.4"] {
        grid-area: f24;
    }

    .vt360-atrium-plan [data-room-code="F2.2"] {
        grid-area: f22;
    }

    .vt360-atrium-plan [data-room-code="F2.1"] {
        grid-area: f21;
    }

    .vt360-schematic[data-highlight="busy"] .vt360-room-tile.is-busy:not([aria-pressed="true"]),
    .vt360-schematic[data-highlight="free"] .vt360-room-tile.is-free:not([aria-pressed="true"]) {
        border-color: currentColor;
        box-shadow: inset 0 0 0 1px currentColor;
    }

    .vt360-room-tile[aria-pressed="true"] {
        border-color: var(--text);
        box-shadow: inset 0 0 0 1px var(--text);
    }

    .vt360-room-tile:hover {
        border-color: var(--text);
    }

    .vt360-corridor {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 0;
        color: #514b3e;
        font-size: 12px;
    }

    .vt360-corridor::before,
    .vt360-corridor::after {
        flex: 1;
        border-top: 1px dashed #9c907b;
        content: "";
    }

    .vt360-tour-link {
        display: inline-flex;
        align-items: center;
        min-height: 44px;
        margin-top: 8px;
        color: var(--primary);
    }

    @media (max-width: 600px) {
        .vt360-schematic-floor {
            --plan-gap: 3px;
        }

        .vt360-atrium-plan {
            grid-template-columns: minmax(44px, 1.2fr) repeat(6, minmax(0, 1fr)) minmax(54px, 1.4fr);
        }

        .vt360-room-grid {
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 72px), 1fr));
            gap: 4px;
            padding: 4px;
        }

        .vt360-room-tile {
            min-height: 52px;
        }

        .vt360-room-tile strong {
            font-size: 14px;
        }

        .vt360-room-tile span {
            font-size: 11px;
        }
    }

    .vt360-detail-head {
        margin-bottom: 12px;
    }

    .vt360-detail-head small {
        display: block;
        margin-bottom: 4px;
        color: var(--muted);
        font-size: 13px;
    }

    .vt360-detail-head h3 {
        margin: 0;
        font-size: 24px;
        font-weight: 600;
        line-height: 1.2;
        font-variant-numeric: tabular-nums;
    }

    .vt360-status-banner {
        padding: 8px 12px;
        border-radius: 8px;
        margin-bottom: 16px;
        font-size: 13px;
    }

    .vt360-status-banner p {
        margin: 4px 0 0;
    }

    .vt360-schedule-date {
        margin: 0 0 4px;
        color: var(--muted);
        font-size: 13px;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .vt360-schedule-list {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .vt360-schedule-item {
        padding: 8px 12px;
        border-top: 1px solid var(--border);
        font-size: 13px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .vt360-schedule-item strong {
        font-weight: 600;
    }

    .vt360-schedule-time {
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    @media (min-width: 1040px) {
        .vt360-map-filters {
            padding: 12px 16px;
        }

        .vt360-filter-controls {
            display: grid;
            grid-template-columns: minmax(0, 3fr) minmax(0, 2fr);
            align-items: start;
            gap: 12px;
        }

        .vt360-time-row {
            display: grid;
            gap: 8px;
            margin: 0;
            padding: 0;
            border: 0;
        }

        .vt360-classroom-plan {
            max-height: clamp(384px, calc(100dvh - 404px), 544px);
        }

        .vt360-classroom-plan .vt360-room-tile strong {
            font-size: 14px;
        }

        .vt360-classroom-plan .vt360-room-tile span {
            font-size: 11px;
        }

        .vt360-classroom-plan .vt360-room-no-data {
            padding-block: 0;
            gap: 0;
            line-height: 1.15;
        }

        .vt360-schedule-list {
            max-height: clamp(128px, calc(100dvh - 480px), 448px);
            overflow-y: auto;
        }
    }
</style>

<div class="vt360-page" id="vt360-app" data-initial-floor="{{ $initialFloor }}">

    <details class="vt360-card vt360-map-filters" id="vt360-map-filters" open>
        <summary>Pilihan gedung, lantai, dan waktu</summary>
        <div class="vt360-filter-controls">
            <div class="vt360-filter-grid">
                <div class="vt360-field">
                    <label for="vt360-filter-building">Gedung</label>
                    <select id="vt360-filter-building">
                        <option value="F" @selected($activeFloor['building'] === 'F')>Gedung F</option>
                        <option value="G" @selected($activeFloor['building'] === 'G')>Gedung G</option>
                    </select>
                </div>

                <div class="vt360-field">
                    <label for="vt360-filter-floor">Lantai</label>
                    <select id="vt360-filter-floor">
                        @foreach(collect($tourFloors)->where('building', $activeFloor['building']) as $fKey => $fData)
                            <option value="{{ $fKey }}" @selected($fKey === $initialFloor)>
                                Lantai {{ $fData['floor'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="vt360-field">
                    <label for="vt360-filter-room">Ruang atau titik tur</label>
                    <select id="vt360-filter-room">
                        <option value="">Koridor lantai {{ $activeFloor['floor'] }}</option>
                        <optgroup label="Ruang kuliah">
                            @foreach($activeFloor['rooms'] as $r)
                                <option value="room:{{ $r['code'] }}" @selected($r['code'] === $initialRoom)>
                                    {{ $r['code'] }} · {{ $r['status_label'] }}
                                </option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Titik tur lainnya">
                            @foreach($activeFloor['tour_scenes'] as $sc)
                                <option value="media:{{ $sc['media'] }}:{{ $sc['label'] }}">
                                    {{ $sc['label'] }}
                                </option>
                            @endforeach
                        </optgroup>
                    </select>
                </div>

                <div class="vt360-field">
                    <label for="vt360-filter-status">Sorot status</label>
                    <select id="vt360-filter-status">
                        <option value="all">Semua ruang</option>
                        <option value="free">Tanpa jadwal</option>
                        <option value="busy">Terjadwal</option>
                    </select>
                </div>
            </div>

            <div class="vt360-time-row">
                <form method="GET" action="{{ route('floor-map.index') }}" class="vt360-time-form">
                    <input type="hidden" name="floor" id="vt360-floor-input" value="{{ $initialFloor }}">
                    <input type="hidden" name="room" id="vt360-room-input" value="{{ $initialRoom }}">

                    <div class="vt360-field">
                        <label for="vt-day">Hari</label>
                        <select id="vt-day" name="day">
                            @foreach($days as $num => $label)
                                <option value="{{ $num }}" @selected($day === $num)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="vt360-field">
                        <label for="vt-time">Waktu (WIB)</label>
                        <input id="vt-time" type="time" name="time" value="{{ $time }}" required>
                    </div>

                    <button type="submit" class="button">Cek jadwal</button>
                </form>

                <div class="vt360-summary-badges">
                    <span class="vt360-badge-free"><b id="vt360-free-count">{{ $activeFloor['free_count'] }}</b> tanpa jadwal</span>
                    <span class="vt360-badge-busy"><b id="vt360-busy-count">{{ $activeFloor['busy_count'] }}</b> terjadwal</span>
                </div>
            </div>
        </div>
    </details>

    <div class="vt360-main-layout">

        <section class="vt360-card vt360-schematic" id="vt360-schematic" aria-labelledby="vt360-map-floor-label">
            <h1 id="vt360-map-floor-label">{{ $activeFloor['label'] }}</h1>
            <p class="vt360-schematic-note">Denah skematis · Posisi ruang perkiraan, tidak berskala</p>
            @foreach($tourFloors as $floorKey => $floor)
                <div class="vt360-schematic-floor" data-floor-plan="{{ $floorKey }}" @if($floorKey !== $initialFloor) hidden @endif>
                    @php
                        $roomGroups = $floorKey === 'F2'
                            ? ['Ruang lantai 2' => array_reverse($floor['rooms'])]
                            : ['Deret A' => $floor['wing_north'], 'Deret B' => $floor['wing_south']];
                        $hasClassroomPlan = in_array($floorKey, ['F3', 'F4'], true);
                        if ($hasClassroomPlan) {
                            // shortcut: inferred room numbers are provisional until checked on site
                            $roomPositions = $floorKey === 'F3' ? [
                                'F3.18' => '12 / 3 / 16 / 7',
                                'F3.16' => '12 / 7 / 16 / 11',
                                'F3.14' => '12 / 11 / 16 / 15',
                                'F3.17' => '18 / 3 / 22 / 7',
                                'F3.15' => '18 / 7 / 22 / 11',
                                'F3.13' => '18 / 11 / 22 / 15',
                                'F3.11' => '5 / 21 / 10 / 25',
                                'F3.12' => '5 / 25 / 10 / 29',
                                'F3.10a' => '5 / 31 / 10 / 35',
                                'F3.10b' => '5 / 37 / 10 / 41',
                                'F3.1' => '12 / 21 / 17 / 25',
                                'F3.3' => '12 / 25 / 17 / 29',
                                'F3.8' => '12 / 29 / 17 / 33',
                                'F3.2' => '17 / 21 / 22 / 25',
                                'F3.4' => '17 / 25 / 22 / 29',
                                'F3.6' => '17 / 29 / 22 / 33',
                                'F3.7' => '24 / 21 / 29 / 25',
                                'F3.5' => '24 / 25 / 29 / 29',
                                'F3.9a' => '24 / 31 / 29 / 35',
                                'F3.9b' => '24 / 37 / 29 / 41',
                            ] : [
                                'F4.9' => '7 / 2 / 11 / 6',
                                'F4.10' => '7 / 6 / 11 / 10',
                                'F4.11' => '7 / 10 / 11 / 14',
                                'F4.12' => '13 / 2 / 17 / 6',
                                'F4.13' => '13 / 6 / 17 / 10',
                                'F4.14' => '13 / 10 / 17 / 14',
                                'F4.1' => '7 / 20 / 12 / 24',
                                'F4.2' => '7 / 24 / 12 / 28',
                                'F4.3' => '7 / 28 / 12 / 32',
                                'F4.4' => '12 / 20 / 17 / 24',
                                'F4.5' => '12 / 24 / 17 / 28',
                                'F4.6' => '12 / 28 / 17 / 32',
                            ];
                            $landmarkPositions = $floorKey === 'F3' ? [
                                'toilet' => '8 / 15 / 12 / 19',
                                'lift_a' => '12 / 15 / 16 / 19',
                                'lift_b' => '18 / 15 / 22 / 19',
                                'stairs' => '22 / 15 / 26 / 19',
                            ] : [
                                'toilet' => '3 / 14 / 7 / 18',
                                'lift_a' => '7 / 14 / 11 / 18',
                                'lift_b' => '13 / 14 / 17 / 18',
                                'stairs' => '17 / 14 / 21 / 18',
                            ];
                            $corridorPositions = $floorKey === 'F3' ? [
                                'left' => '16 / 3 / 18 / 19',
                                'spine' => '10 / 19 / 24 / 21',
                                'upper' => '10 / 21 / 12 / 41',
                                'lower' => '22 / 21 / 24 / 41',
                            ] : [
                                'left' => '11 / 2 / 13 / 18',
                                'spine' => '5 / 18 / 19 / 20',
                            ];

                            $roomsByCode = collect($floor['rooms'])->keyBy('code');
                            $roomGroups = [
                                'Denah lantai '.$floor['floor'] => collect(array_keys($roomPositions))
                                    ->map(fn ($code) => $roomsByCode->get($code))->filter(),
                            ];
                            $unplacedRooms = $roomsByCode->except(array_keys($roomPositions));
                            if ($unplacedRooms->isNotEmpty()) {
                                $roomGroups['Ruang dengan posisi belum diketahui'] = $unplacedRooms;
                            }
                        }
                    @endphp
                    @foreach($roomGroups as $label => $rooms)
                        @php($isClassroomPlan = $hasClassroomPlan && $loop->first)
                        @if($isClassroomPlan)
                            <p class="vt360-classroom-note">Nomor ruang masih sementara.</p>
                            <p class="vt360-scroll-hint">Geser denah ke samping untuk melihat seluruh lantai</p>
                        @endif
                        <section @class(['vt360-room-bank', 'vt360-classroom-scroll' => $isClassroomPlan])
                            aria-label="{{ $label }}" @if($isClassroomPlan) tabindex="0" @endif>
                            @unless($floorKey === 'F2' || $isClassroomPlan)
                                <h3>{{ $label }}</h3>
                            @endunless
                            <div @class([
                                'vt360-atrium-plan' => $floorKey === 'F2',
                                'vt360-classroom-plan' => $isClassroomPlan,
                                'vt360-room-grid' => $floorKey !== 'F2' && ! $isClassroomPlan,
                            ])>
                                @if($floorKey === 'F2')
                                    <div class="vt360-atrium-edge vt360-atrium-toilet">Toilet</div>
                                    <div class="vt360-atrium-edge vt360-atrium-lift vt360-atrium-lift-a">Lift</div>
                                    <div class="vt360-atrium-edge vt360-atrium-passage">Koridor</div>
                                    <div class="vt360-atrium-edge vt360-atrium-lift vt360-atrium-lift-b">Lift</div>
                                    <div class="vt360-atrium-edge vt360-atrium-stairs">Tangga</div>
                                    <div class="vt360-atrium-walkway">
                                        <span>Koridor keliling</span>
                                        <div class="vt360-atrium-void">
                                            <strong>Atrium</strong>
                                            <span>Bukaan</span>
                                        </div>
                                    </div>
                                @elseif($isClassroomPlan)
                                    <div class="vt360-atrium-edge vt360-atrium-toilet" style="grid-area: {{ $landmarkPositions['toilet'] }}">Toilet</div>
                                    <div class="vt360-atrium-edge vt360-atrium-lift" style="grid-area: {{ $landmarkPositions['lift_a'] }}">Lift</div>
                                    @foreach($corridorPositions as $segment => $position)
                                        <div class="vt360-atrium-edge vt360-classroom-aisle" data-aisle="{{ $segment }}" style="grid-area: {{ $position }}">{{ $segment === 'left' ? 'Koridor' : '' }}</div>
                                    @endforeach
                                    <div class="vt360-atrium-edge vt360-atrium-lift" style="grid-area: {{ $landmarkPositions['lift_b'] }}">Lift</div>
                                    <div class="vt360-atrium-edge vt360-atrium-stairs" style="grid-area: {{ $landmarkPositions['stairs'] }}">Tangga</div>
                                    @foreach(array_diff_key($roomPositions, $roomsByCode->all()) as $code => $position)
                                        <div class="vt360-atrium-edge vt360-room-no-data" style="grid-area: {{ $position }}">
                                            <strong>{{ $code }}</strong>
                                            <span>Jadwal belum tersedia</span>
                                        </div>
                                    @endforeach
                                @endif
                                @foreach($rooms as $room)
                                    <button
                                        type="button"
                                        class="vt360-room-tile {{ $room['is_busy'] ? 'is-busy' : 'is-free' }}"
                                        @if($isClassroomPlan) style="grid-area: {{ $roomPositions[$room['code']] }}" @endif
                                        data-room-code="{{ $room['code'] }}" aria-pressed="{{ $floorKey === $initialFloor && $room['code'] === $initialRoom ? 'true' : 'false' }}">
                                        <strong>{{ $room['code'] }}</strong>
                                        <span>{{ $room['status_label'] }}</span>
                                    </button>
                                    @if($room['code'] === 'F2.4')
                                        <div class="vt360-atrium-edge vt360-atrium-room-f23 vt360-room-no-data">
                                            <strong>F2.3</strong>
                                            <span>Jadwal belum tersedia</span>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </section>
                        @if(!$loop->last && ! $isClassroomPlan)
                            <div class="vt360-corridor">Koridor ilustratif</div>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </section>

        <aside class="vt360-card" id="vt360-info-drawer" aria-labelledby="vt360-info-code">
            <div class="vt360-detail-head">
                <small id="vt360-info-wing">{{ $activeFloor['label'] }}</small>
                <h3 id="vt360-info-code" aria-live="polite">Ruang {{ $initialRoom }}</h3>
            </div>

            <div class="vt360-status-banner is-free" id="vt360-info-status-box">
                <strong id="vt360-info-status-label">Jadwal ruang</strong>
                <p id="vt360-info-status-note">Pilih ruang untuk melihat jadwal hari {{ $days[$day] }}.</p>
            </div>

            @auth
                <form method="POST" action="{{ route('timetable.store') }}" id="vt360-save-form" hidden style="margin-bottom: 12px;">
                    @csrf
                    <input type="hidden" name="course_session_id" id="vt360-save-session-id" value="">
                    <button type="submit" class="button" style="width: 100%;">
                        Simpan ke jadwal pribadi
                    </button>
                </form>
            @endauth

            <div>
                <h4 class="vt360-schedule-date">{{ $days[$day] }}, {{ $time }} WIB</h4>
                <ul class="vt360-schedule-list" id="vt360-session-list" tabindex="0" aria-label="Jadwal ruang">
                    <li class="vt360-schedule-item">Silakan pilih kode ruang untuk menampilkan jadwal kuliah.</li>
                </ul>
            </div>
            <a class="vt360-tour-link" href="#vt360-stage">Ke tur 360°</a>
        </aside>
    </div>

    <section class="vt360-viewer-box" id="vt360-stage" aria-label="Tur 360°">
        <div class="vt360-tour-placeholder" id="vt360-tour-placeholder">
            <div>
                <h2>Tur 360°</h2>
                <p id="vt360-tour-status" role="status">Pilih ruang untuk melihat pilihan tur.</p>
            </div>
            <button type="button" class="button" id="vt360-open-tour" hidden>Buka tur 360°</button>
        </div>

        <div class="vt360-viewer-topbar">
            <div class="vt360-viewer-actions">
                <button type="button" class="vt360-action-btn" id="vt360-btn-fullscreen">
                    Layar penuh
                </button>
            </div>
        </div>

        <div class="vt360-bottom-left-watermark">
            <span>Titik awal tur</span>
            <strong id="vt360-scene-title">{{ $activeFloor['corridor_title'] }}</strong>
            <span id="vt360-scene-subtitle">{{ $activeFloor['label'] }}</span>
        </div>

        <iframe
            id="vt360-live-iframe"
            class="vt360-iframe"
            title="Tur 360°"
            allow="fullscreen; accelerometer; gyroscope; autoplay"
            allowfullscreen>
        </iframe>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const TOUR_DATA = @json($tourFloors);
    const filters = document.getElementById('vt360-map-filters');
    const compactFilters = window.matchMedia('(max-width: 680px)');
    filters.open = !compactFilters.matches;
    compactFilters.addEventListener('change', (event) => { filters.open = !event.matches; });

    let currentFloorKey = document.getElementById('vt360-app').dataset.initialFloor || 'F2';
    let tourLoadTimer;

    const stage = document.getElementById('vt360-stage');
    const liveIframe = document.getElementById('vt360-live-iframe');
    const tourPlaceholder = document.getElementById('vt360-tour-placeholder');
    const tourStatus = document.getElementById('vt360-tour-status');
    const openTour = document.getElementById('vt360-open-tour');
    const fullscreenButton = document.getElementById('vt360-btn-fullscreen');
    const floorInput = document.getElementById('vt360-floor-input');
    const roomInput = document.getElementById('vt360-room-input');

    const filterBuildingEl = document.getElementById('vt360-filter-building');
    const filterFloorEl = document.getElementById('vt360-filter-floor');
    const filterRoomEl = document.getElementById('vt360-filter-room');
    const filterStatusEl = document.getElementById('vt360-filter-status');

    const sceneTitleEl = document.getElementById('vt360-scene-title');
    const sceneSubEl = document.getElementById('vt360-scene-subtitle');
    const freeCountEl = document.getElementById('vt360-free-count');
    const busyCountEl = document.getElementById('vt360-busy-count');
    const schematic = document.getElementById('vt360-schematic');
    const floorLabel = document.getElementById('vt360-map-floor-label');

    const infoWing = document.getElementById('vt360-info-wing');
    const infoCode = document.getElementById('vt360-info-code');
    const infoStatusBox = document.getElementById('vt360-info-status-box');
    const infoStatusLabel = document.getElementById('vt360-info-status-label');
    const infoStatusNote = document.getElementById('vt360-info-status-note');
    const sessionListEl = document.getElementById('vt360-session-list');
    const saveForm = document.getElementById('vt360-save-form');
    const saveSessionInput = document.getElementById('vt360-save-session-id');

    const embedBaseUrl = @json(route('floor-map.index', ['embed' => 1]));

    function closeTour() {
        clearInterval(tourLoadTimer);
        stage.classList.remove('is-playing');
        liveIframe.removeAttribute('src');
        tourPlaceholder.hidden = false;
    }

    function setTourMediaScene(mediaIndex, title, roomWithoutTour = false) {
        const fData = TOUR_DATA[currentFloorKey];
        closeTour();
        openTour.dataset.media = mediaIndex;
        openTour.hidden = false;
        openTour.textContent = roomWithoutTour ? 'Lihat koridor lantai ' + fData.floor : 'Buka tur 360°';
        tourStatus.textContent = roomWithoutTour
            ? 'Tur 360° ruangan belum tersedia. Jadwal ruang tetap dapat dilihat.'
            : title;
        sceneTitleEl.textContent = title;
        sceneSubEl.textContent = fData.label;
        liveIframe.title = 'Tur 360° · ' + title;
    }

    openTour.addEventListener('click', function () {
        closeTour();
        const targetUrl = `${embedBaseUrl}#media=${openTour.dataset.media}`;
        const deadline = Date.now() + 8000;
        tourStatus.textContent = 'Memuat tur 360°…';
        liveIframe.src = targetUrl;
        tourLoadTimer = setInterval(function () {
            const frame = liveIframe.contentDocument;
            const matchesScene = frame?.URL === targetUrl || frame?.URL.startsWith(targetUrl + '&');
            if (matchesScene && frame.querySelector('#viewer canvas')) {
                clearInterval(tourLoadTimer);
                stage.classList.add('is-playing');
                if (document.activeElement === openTour) fullscreenButton.focus();
                tourPlaceholder.hidden = true;
            } else if (Date.now() >= deadline) {
                closeTour();
                tourStatus.textContent = 'Tur 360° tidak dapat dimuat. Jadwal ruang tetap dapat dilihat.';
            }
        }, 200);
    });

    function syncFiltersAndRooms() {
        const fData = TOUR_DATA[currentFloorKey];
        if (!fData) return;

        floorInput.value = currentFloorKey;
        freeCountEl.textContent = fData.free_count;
        busyCountEl.textContent = fData.busy_count;
        floorLabel.textContent = fData.label;
        schematic.querySelectorAll('[data-floor-plan]').forEach(function (plan) {
            plan.hidden = plan.dataset.floorPlan !== currentFloorKey;
        });

        if (filterBuildingEl) {
            filterBuildingEl.value = fData.building;
        }

        if (filterFloorEl) {
            filterFloorEl.innerHTML = '';
            Object.values(TOUR_DATA).forEach(function (fl) {
                if (fl.building === fData.building) {
                    const opt = document.createElement('option');
                    opt.value = fl.key;
                    opt.selected = (fl.key === currentFloorKey);
                    opt.textContent = 'Lantai ' + fl.floor;
                    filterFloorEl.appendChild(opt);
                }
            });
        }

        if (filterRoomEl) {
            filterRoomEl.innerHTML = '';
            const defaultOpt = document.createElement('option');
            defaultOpt.value = '';
            defaultOpt.textContent = 'Koridor lantai ' + fData.floor;
            filterRoomEl.appendChild(defaultOpt);

            const roomGroup = document.createElement('optgroup');
            roomGroup.label = 'Ruang kuliah';
            fData.rooms.forEach(function (r) {
                const opt = document.createElement('option');
                opt.value = 'room:' + r.code;
                opt.textContent = r.code + ' · ' + r.status_label;
                roomGroup.appendChild(opt);
            });
            filterRoomEl.appendChild(roomGroup);

            const sceneGroup = document.createElement('optgroup');
            sceneGroup.label = 'Titik tur lainnya';
            (fData.tour_scenes || []).forEach(function (sc) {
                const opt = document.createElement('option');
                opt.value = `media:${sc.media}:${sc.label}`;
                opt.textContent = sc.label;
                sceneGroup.appendChild(opt);
            });
            filterRoomEl.appendChild(sceneGroup);

            if (roomInput.value) {
                filterRoomEl.value = 'room:' + roomInput.value;
            }
        }
    }

    schematic.addEventListener('click', function (event) {
        const tile = event.target.closest('[data-room-code]');
        if (tile) selectRoom(tile.dataset.roomCode);
    });

    function selectRoom(roomCode) {
        const fData = TOUR_DATA[currentFloorKey];
        const room = fData.rooms.find(r => r.code === roomCode);
        if (!room) return;

        roomInput.value = room.code;
        filterRoomEl.value = 'room:' + room.code;
        schematic.querySelector('[aria-pressed="true"]')?.setAttribute('aria-pressed', 'false');
        const selected = schematic.querySelector(`[data-room-code="${room.code}"]`);
        selected?.setAttribute('aria-pressed', 'true');

        const scroller = selected?.closest('.vt360-classroom-scroll');
        if (scroller && scroller.scrollWidth > scroller.clientWidth) {
            const viewport = scroller.getBoundingClientRect();
            const tile = selected.getBoundingClientRect();
            if (tile.left < viewport.left || tile.right > viewport.right) {
                scroller.scrollLeft += tile.left - viewport.left - (viewport.width - tile.width) / 2;
            }
        }

        if (room.tour_media === null) {
            setTourMediaScene(fData.tour_default_media, 'Koridor lantai ' + fData.floor, true);
        } else {
            setTourMediaScene(room.tour_media, 'Pratinjau tur · ' + room.code);
        }

        infoWing.textContent = fData.label;
        infoCode.textContent = 'Ruang ' + room.code;
        infoStatusBox.className = 'vt360-status-banner ' + (room.is_busy ? 'is-busy' : 'is-free');
        infoStatusLabel.textContent = room.status_label;
        infoStatusNote.textContent = room.status_note;

        if (saveForm && saveSessionInput) {
            if (room.active_session_id) {
                saveForm.hidden = false;
                saveSessionInput.value = room.active_session_id;
            } else {
                saveForm.hidden = true;
            }
        }

        sessionListEl.innerHTML = '';
        if (room.sessions.length === 0) {
            sessionListEl.innerHTML = '<li class="vt360-schedule-item">Tidak ada jadwal kuliah yang tercatat untuk hari ini.</li>';
        } else {
            room.sessions.forEach(function (s) {
                const li = document.createElement('li');
                li.className = 'vt360-schedule-item ' + (s.is_current ? 'is-current' : '');
                li.innerHTML = `
                    <div class="vt360-schedule-time">${s.start} – ${s.end} WIB</div>
                    <div><strong>${s.title}</strong></div>
                    <div>${s.program} · Kelas ${s.group}</div>
                    <small>${s.lecturer}</small>
                `;
                sessionListEl.appendChild(li);
            });
        }
    }

    filterBuildingEl.addEventListener('change', function () {
        const targetBuilding = this.value;
        const firstFloor = Object.values(TOUR_DATA).find(fl => fl.building === targetBuilding);
        if (firstFloor) {
            currentFloorKey = firstFloor.key;
            roomInput.value = '';
            syncFiltersAndRooms();
            setTourMediaScene(firstFloor.tour_default_media, firstFloor.corridor_title);
            if (firstFloor.rooms.length > 0) {
                selectRoom(firstFloor.rooms[0].code);
            }
        }
    });

    filterFloorEl.addEventListener('change', function () {
        if (!TOUR_DATA[this.value]) return;
        currentFloorKey = this.value;
        roomInput.value = '';
        const fData = TOUR_DATA[currentFloorKey];
        syncFiltersAndRooms();
        setTourMediaScene(fData.tour_default_media, fData.corridor_title);
        if (fData.rooms.length > 0) {
            selectRoom(fData.rooms[0].code);
        }
    });

    filterRoomEl.addEventListener('change', function () {
        const val = this.value;
        const fData = TOUR_DATA[currentFloorKey];
        if (!fData) return;

        if (!val) {
            setTourMediaScene(fData.tour_default_media, fData.corridor_title);
            return;
        }

        if (val.startsWith('room:')) {
            selectRoom(val.replace('room:', ''));
        } else if (val.startsWith('media:')) {
            const parts = val.split(':');
            const mediaId = Number(parts[1]);
            const label = parts.slice(2).join(':');
            setTourMediaScene(mediaId, label);
        }
    });

    filterStatusEl.addEventListener('change', function () {
        schematic.dataset.highlight = this.value;
    });

    fullscreenButton.addEventListener('click', function () {
        if (!document.fullscreenElement) {
            stage.requestFullscreen().catch(function () {});
        } else {
            document.exitFullscreen().catch(function () {});
        }
    });

    syncFiltersAndRooms();
    selectRoom(roomInput.value);
});
</script>
@endsection
