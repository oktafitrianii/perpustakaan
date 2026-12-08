@extends('layouts.app')

@section('content')
<div class="page-container notification-page">

    <style>
        .notification-page { color: #10264d; }

        .notification-hero {
            padding: 30px;
            border-radius: 20px;
            color: white;
            background:
                linear-gradient(115deg, rgba(7,26,58,.97), rgba(24,61,115,.91)),
                url('https://s3.ap-southeast-1.amazonaws.com/maukuliah/gallery/021041/Gedung%202%20UNPRA-thumbnail.jpg') center/cover;
            box-shadow: 0 12px 28px rgba(9,26,54,.16);
            margin-bottom: 24px;
        }

        .notification-icon {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            border-radius: 16px;
            background: rgba(227,189,104,.16);
            border: 1px solid rgba(227,189,104,.5);
            color: #f5dfa1;
            font-size: 27px;
            margin-bottom: 15px;
        }

        .notification-hero h1 {
            font-size: 27px;
            font-weight: 800;
            margin: 0 0 8px;
        }

        .notification-hero p {
            color: #dbe7fa;
            margin: 0;
        }

        .notification-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .notification-stat {
            padding: 21px;
            border-radius: 17px;
            color: white;
            background: linear-gradient(135deg, #10264d, #1c477f);
            box-shadow: 0 8px 20px rgba(16,38,77,.12);
        }

        .notification-stat small {
            display: block;
            color: #d4e1f4;
            margin-bottom: 9px;
        }

        .notification-stat strong {
            font-size: 29px;
            font-weight: 800;
        }

        .notification-panel {
            background: white;
            border: 1px solid #e0e9f6;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 8px 24px rgba(16,38,77,.06);
        }

        .notification-panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .notification-panel-heading h2 {
            font-size: 18px;
            font-weight: 800;
            color: #10264d;
            margin: 0;
        }

        .notification-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 15px;
            border: none;
            border-radius: 10px;
            color: white;
            background: linear-gradient(135deg, #10264d, #2864ad);
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .notification-button:hover {
            color: white;
            opacity: .9;
        }

        .notification-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 17px;
            border: 1px solid #e5edf7;
            border-radius: 14px;
            margin-bottom: 12px;
            background: #fff;
            transition: .2s;
        }

        .notification-item:hover {
            background: #f7faff;
            border-color: #cbdcf2;
        }

        .notification-item.unread {
            background: #eef5ff;
            border-color: #c5d9f5;
        }

        .notification-item-icon {
            flex-shrink: 0;
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            color: #f5dfa1;
            background: #10264d;
            font-size: 19px;
        }

        .notification-item-content {
            flex: 1;
            min-width: 0;
        }

        .notification-item-content h3 {
            color: #10264d;
            font-size: 14px;
            font-weight: 800;
            margin: 0 0 5px;
        }

        .notification-item-content p {
            color: #526783;
            font-size: 13px;
            line-height: 1.6;
            margin: 0 0 8px;
            overflow-wrap: anywhere;
        }

        .notification-time {
            color: #8796aa;
            font-size: 11px;
        }

        .notification-status {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .notification-status.unread {
            background: #dceaff;
            color: #174b91;
        }

        .notification-status.read {
            background: #e9edf3;
            color: #66758a;
        }

        .notification-read-button {
            border: none;
            background: transparent;
            color: #2864ad;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            padding: 0;
            margin-top: 8px;
        }

        .notification-read-button:hover {
            text-decoration: underline;
        }

        .notification-empty {
            padding: 45px 15px;
            text-align: center;
            color: #71829b;
        }

        .notification-empty-icon {
            font-size: 42px;
            margin-bottom: 12px;
            color: #b4c4d9;
        }

        .notification-pagination {
            margin-top: 20px;
        }

        @media(max-width: 700px) {
            .notification-stats {
                grid-template-columns: 1fr;
            }

            .notification-hero {
                padding: 23px;
            }

            .notification-hero h1 {
                font-size: 22px;
            }

            .notification-panel {
                padding: 15px;
            }

            .notification-item {
                padding: 13px;
            }
        }
    </style>

    {{-- HEADER --}}
    <section class="notification-hero">
        <div class="notification-icon">♢</div>

        <h1>Notifikasi</h1>

        <p>
            Pusat pemberitahuan informasi dan perkembangan aktivitas
            perpustakaan untuk akun Anda.
        </p>
    </section>

    {{-- STATISTIK --}}
    <section class="notification-stats">

        <div class="notification-stat">
            <small>Total Notifikasi</small>
            <strong>{{ number_format($totalNotifikasi) }}</strong>
        </div>

        <div class="notification-stat">
            <small>Belum Dibaca</small>
            <strong>{{ number_format($belumDibaca) }}</strong>
        </div>

        <div class="notification-stat">
            <small>Sudah Dibaca</small>
            <strong>{{ number_format($sudahDibaca) }}</strong>
        </div>

    </section>

    {{-- DAFTAR NOTIFIKASI --}}
    <section class="notification-panel">

        <div class="notification-panel-heading">
            <h2>Daftar Pemberitahuan</h2>

            @if($belumDibaca > 0)
                <form
                    method="POST"
                    action="{{ route(auth()->user()->role . '.notifikasi.baca-semua') }}"
                >
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="notification-button">
                        ✓ Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </div>

        @forelse($daftarNotifikasi as $item)

            @php
                $data = $item->data ?? [];
                $sudahDibacaItem = $item->read_at !== null;
            @endphp

            <div class="notification-item {{ $sudahDibacaItem ? '' : 'unread' }}">

                <div class="notification-item-icon">
                    @switch($data['jenis'] ?? 'informasi')
                        @case('peminjaman')
                            ⇄
                            @break
                        @case('pengembalian')
                            ↩
                            @break
                        @case('pembayaran')
                            ◎
                            @break
                        @case('penggantian')
                            ▣
                            @break
                        @default
                            ♢
                    @endswitch
                </div>

                <div class="notification-item-content">

                    <span class="notification-status {{ $sudahDibacaItem ? 'read' : 'unread' }}">
                        {{ $sudahDibacaItem ? 'Sudah Dibaca' : 'Belum Dibaca' }}
                    </span>

                    <h3>
                        {{ $data['judul'] ?? 'Notifikasi Sistem' }}
                    </h3>

                    <p>
                        {{ $data['pesan'] ?? 'Tidak ada informasi tambahan.' }}
                    </p>

                    <div class="notification-time">
                        {{ $item->created_at->translatedFormat('d F Y, H:i') }} WIB
                    </div>

                    @unless($sudahDibacaItem)
                        <form
                            method="POST"
                            action="{{ route(auth()->user()->role . '.notifikasi.baca', $item->id) }}"
                        >
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="notification-read-button">
                                Tandai sudah dibaca / Buka
                            </button>
                        </form>
                    @else
                        @php
                            $url = $data['url'] ?? null;
                        @endphp

                        @if(is_string($url) && str_starts_with($url, '/'))
                            <a
                                href="{{ $url }}"
                                class="notification-read-button"
                                style="display:inline-block;text-decoration:none;"
                            >
                                Buka halaman
                            </a>
                        @endif
                    @endunless

                </div>
            </div>

        @empty

            <div class="notification-empty">
                <div class="notification-empty-icon">♢</div>

                <h3 style="font-weight:800;color:#10264d;margin-bottom:7px;">
                    Belum Ada Notifikasi
                </h3>

                <p style="font-size:13px;">
                    Pemberitahuan dari sistem akan muncul di halaman ini.
                </p>
            </div>

        @endforelse

        @if($daftarNotifikasi->hasPages())
            <div class="notification-pagination">
                {{ $daftarNotifikasi->links() }}
            </div>
        @endif

    </section>

</div>
@endsection