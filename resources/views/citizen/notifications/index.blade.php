
@extends('layouts.citizen-report')

@section('title', 'Notifikasi')

@section('content')
@php
    $activeCategory = request('category', 'semua');

    $categories = [
        'semua' => [
            'label' => 'Semua',
            'count' => $counts['all'] ?? 0,
            'value' => null,
        ],
        'laporan' => [
            'label' => 'Laporan',
            'count' => $counts['laporan'] ?? 0,
            'value' => 'laporan',
        ],
        'wilayah' => [
            'label' => 'Wilayah',
            'count' => $counts['wilayah'] ?? 0,
            'value' => 'wilayah',
        ],
        'pengumuman' => [
            'label' => 'Pengumuman',
            'count' => $counts['pengumuman'] ?? 0,
            'value' => 'pengumuman',
        ],
    ];
@endphp

<style>
    .notification-page {
        background: #f5f7ff;
        min-height: calc(100vh - 80px);
        padding: 28px 0 52px;
        color: #172544;
    }

    .notification-container {
        width: min(1280px, calc(100% - 48px));
        margin: 0 auto;
    }

    .notification-heading {
        margin-bottom: 25px;
    }

    .notification-heading h1 {
        font-size: 38px;
        font-weight: 750;
        letter-spacing: -1px;
        color: #172544;
        margin: 0 0 5px;
    }

    .notification-heading p {
        color: #60708f;
        font-size: 15px;
        margin: 0;
    }

    .notification-toolbar {
        display: grid;
        grid-template-columns: minmax(0, 2fr) minmax(260px, 1fr);
        gap: 24px;
        margin-bottom: 20px;
        align-items: center;
    }

    .notification-tabs {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .notification-tab {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        min-height: 46px;
        padding: 0 15px;
        border: 1px solid #b8c4da;
        border-radius: 11px;
        background: #fff;
        color: #172544;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
        transition: .2s ease;
    }

    .notification-tab:hover {
        border-color: #06133a;
        color: #06133a;
        background: #f9faff;
    }

    .notification-tab.active {
        background: #061033;
        border-color: #061033;
        color: #fff;
        justify-content: center;
    }

    .notification-tab-count {
        margin-left: 4px;
    }

    .mark-all-form {
        width: 100%;
    }

    .mark-all-button {
        width: 100%;
        min-height: 46px;
        padding: 0 15px;
        border: 1px solid #b8c4da;
        border-radius: 11px;
        background: #fff;
        color: #172544;
        text-align: left;
        font-size: 13px;
        font-weight: 650;
        cursor: pointer;
        transition: .2s ease;
    }

    .mark-all-button:hover {
        background: #f9faff;
        border-color: #06133a;
    }

    .notification-layout {
        display: grid;
        grid-template-columns: minmax(0, 2fr) minmax(280px, 1fr);
        gap: 24px;
        align-items: start;
    }

    .notification-list,
    .notification-side-card {
        background: #fff;
        border: 1px solid #dce3f0;
        border-radius: 15px;
    }

    .notification-list {
        padding: 8px 23px;
    }

    .notification-item {
        position: relative;
        display: block;
        padding: 14px 12px 13px;
        border-bottom: 1px solid #dce3f0;
        color: inherit;
        text-decoration: none;
        transition: background .2s ease;
    }

    .notification-item:last-child {
        border-bottom: none;
    }

    .notification-item:hover {
        background: #fafbff;
    }

    .notification-item.unread::before {
        content: "";
        position: absolute;
        left: -8px;
        top: 22px;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #ffeb65;
    }

    .notification-item-title {
        font-size: 15px;
        font-weight: 700;
        color: #172544;
        margin: 0 0 8px;
    }

    .notification-item-message {
        font-size: 13.5px;
        line-height: 1.55;
        color: #263653;
        margin: 0 0 12px;
    }

    .notification-item-meta {
        font-size: 11.5px;
        color: #647493;
        margin: 0;
    }

    .notification-side {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .notification-side-card {
        padding: 19px 20px;
    }

    .notification-side-card h2 {
        font-size: 18px;
        font-weight: 700;
        color: #172544;
        margin: 0 0 20px;
    }

    .notification-side-card p {
        font-size: 14px;
        line-height: 1.55;
        color: #263653;
        margin: 0 0 17px;
    }

    .notification-side-card p:last-of-type {
        margin-bottom: 0;
    }

    .notification-side-button {
        display: flex;
        align-items: center;
        min-height: 44px;
        padding: 0 13px;
        margin-top: 24px;
        border: 1px solid #b8c4da;
        border-radius: 10px;
        color: #172544;
        background: #fff;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
        transition: .2s ease;
    }

    .notification-side-button:hover {
        background: #f8faff;
        border-color: #06133a;
        color: #06133a;
    }

    .notification-empty {
        padding: 65px 20px;
        text-align: center;
    }

    .notification-empty h3 {
        font-size: 17px;
        font-weight: 700;
        color: #172544;
        margin-bottom: 8px;
    }

    .notification-empty p {
        color: #647493;
        font-size: 13px;
        margin: 0;
    }

    .notification-pagination {
        padding: 15px 12px;
        border-top: 1px solid #dce3f0;
    }

    .notification-pagination nav {
        display: flex;
        justify-content: center;
    }

    @media (max-width: 900px) {
        .notification-toolbar,
        .notification-layout {
            grid-template-columns: 1fr;
        }

        .notification-side {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .notification-container {
            width: min(100% - 30px, 1280px);
        }

        .notification-heading h1 {
            font-size: 30px;
        }

        .notification-tabs {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .notification-side {
            grid-template-columns: 1fr;
        }

        .notification-list {
            padding: 5px 15px;
        }
    }
</style>

<div class="notification-page">
    <div class="notification-container">

        {{-- Header --}}
        <div class="notification-heading">
            <h1>Notifikasi</h1>
            <p>Pembaruan laporan dan informasi wilayah yang kamu ikuti.</p>
        </div>

        {{-- Filter dan tandai semua --}}
        <div class="notification-toolbar">
            <div class="notification-tabs">
                @foreach ($categories as $key => $category)
                    <a
                        href="{{ route('citizen.notifications', $category['value'] ? ['category' => $category['value']] : []) }}"
                        class="notification-tab {{ $activeCategory === $key ? 'active' : '' }}"
                    >
                        {{ $category['label'] }}
                        <span class="notification-tab-count">
                            {{ $category['count'] }}
                        </span>
                    </a>
                @endforeach
            </div>

            <form
                action="{{ route('citizen.notifications.read-all') }}"
                method="POST"
                class="mark-all-form"
            >
                @csrf
                @method('PATCH')

                <button type="submit" class="mark-all-button">
                    Tandai semua dibaca
                </button>
            </form>
        </div>

        {{-- Isi halaman --}}
        <div class="notification-layout">

            {{-- Daftar notifikasi --}}
            <div class="notification-list">
                @forelse ($notifications as $notification)
                    @php
                        $data = $notification->data;

                        $category = $data['category'] ?? 'laporan';
                        $categoryLabel = $categoryLabels[$category] ?? 'Laporan';

                        $createdAt = $notification->created_at
                            ->timezone('Asia/Jakarta')
                            ->format('j M, H.i') . ' WIB';

                        $destination = route('citizen.notifications.open', $notification->id);
                    @endphp

                    <a
                        href="{{ $destination }}"
                        class="notification-item {{ $notification->read_at ? '' : 'unread' }}"
                        data-notification-id="{{ $notification->id }}"
                    >
                        <h3 class="notification-item-title">
                            {{ $data['title'] ?? 'Pemberitahuan baru' }}
                        </h3>

                        <p class="notification-item-message">
                            {{ $data['message'] ?? '' }}
                        </p>

                        <p class="notification-item-meta">
                            {{ $createdAt }} · {{ $categoryLabel }}
                        </p>
                    </a>
                @empty
                    <div class="notification-empty">
                        <h3>Belum ada notifikasi</h3>
                        <p>
                            Pembaruan laporan dan informasi wilayah akan muncul di sini.
                        </p>
                    </div>
                @endforelse

                @if ($notifications->hasPages())
                    <div class="notification-pagination">
                        {{ $notifications->withQueryString()->links() }}
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="notification-side">

                <div class="notification-side-card">
                    <h2>Notifikasi yang relevan</h2>

                    <p>
                        Ikuti perkembangan laporan dan wilayahmu.
                    </p>

                    <p>
                        Pembaruan resmi diberi sumber instansi.
                        Laporan warga yang belum ditinjau tidak dianggap
                        sebagai fakta terkonfirmasi.
                    </p>

                    <a href="{{ route('citizen.profile') }}"
                       class="notification-side-button">
                        Atur preferensi →
                    </a>
                </div>

                <div class="notification-side-card">
                    <h2>Wilayah yang diikuti</h2>

                    <p>
                        {{ auth()->user()->kecamatan ?: 'Wilayah belum ditentukan' }}<br>
                        Kota Medan, Sumatra Utara
                    </p>

                    <a href="{{ route('citizen.profile') }}"
                       class="notification-side-button">
                        Ubah wilayah
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.notification-item').forEach(item => {
        item.addEventListener('click', async function (event) {
            const notificationId = this.dataset.notificationId;

            if (!notificationId) return;

            try {
                await fetch(
                    `/citizen/notifications/${notificationId}/read`,
                    {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector(
                                'meta[name="csrf-token"]'
                            )?.content ?? '',
                            'Accept': 'application/json',
                        },
                    }
                );
            } catch (error) {
                console.error('Gagal memperbarui status notifikasi:', error);
            }
        });
    });
</script>
@endsection
