@extends('layouts.app')

@section('content')
<div class="page-container activity-page">

    <style>
        .activity-page { color: #10264d; }

        .activity-hero {
            padding: 30px;
            border-radius: 20px;
            color: #fff;
            background:
                linear-gradient(115deg, rgba(7,26,58,.97), rgba(24,61,115,.91)),
                url('https://s3.ap-southeast-1.amazonaws.com/maukuliah/gallery/021041/Gedung%202%20UNPRA-thumbnail.jpg') center/cover;
            box-shadow: 0 12px 28px rgba(9,26,54,.16);
            margin-bottom: 24px;
        }

        .activity-hero h1 {
            font-size: 27px;
            font-weight: 800;
            margin: 0 0 8px;
        }

        .activity-hero p {
            color: #dbe7fa;
            margin: 0;
        }

        .hero-icon {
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

        .activity-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .activity-stat {
            padding: 21px;
            border-radius: 17px;
            color: white;
            background: linear-gradient(135deg, #10264d, #1c477f);
            box-shadow: 0 8px 20px rgba(16,38,77,.12);
        }

        .activity-stat small {
            color: #d4e1f4;
            display: block;
            margin-bottom: 9px;
        }

        .activity-stat strong {
            font-size: 29px;
            font-weight: 800;
        }

        .activity-panel {
            background: #fff;
            border: 1px solid #e0e9f6;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 8px 24px rgba(16,38,77,.06);
            margin-bottom: 22px;
        }

        .activity-panel-title {
            font-size: 18px;
            font-weight: 800;
            color: #10264d;
            margin: 0 0 18px;
        }

        .activity-filters {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            gap: 12px;
            align-items: end;
        }

        .activity-field label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #536783;
            margin-bottom: 7px;
        }

        .activity-field input,
        .activity-field select {
            width: 100%;
            min-height: 43px;
            border: 1px solid #d5e0ef;
            border-radius: 10px;
            padding: 9px 12px;
            color: #18365f;
            background: #f8faff;
            outline: none;
        }

        .activity-field input:focus,
        .activity-field select:focus {
            border-color: #2864ad;
            box-shadow: 0 0 0 3px rgba(40,100,173,.1);
        }

        .activity-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 43px;
            padding: 9px 17px;
            border: 0;
            border-radius: 10px;
            color: #fff;
            font-weight: 700;
            background: linear-gradient(135deg, #10264d, #2864ad);
            text-decoration: none;
            cursor: pointer;
        }

        .activity-btn:hover {
            color: white;
            opacity: .92;
        }

        .activity-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 43px;
            padding: 9px 14px;
            border-radius: 10px;
            border: 1px solid #d5e0ef;
            color: #526783;
            text-decoration: none;
            font-weight: 700;
        }

        .activity-table-wrap {
            overflow-x: auto;
        }

        .activity-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        .activity-table thead th {
            background: #10264d;
            color: #f5dfa1;
            padding: 14px 13px;
            font-size: 12px;
            text-align: left;
            white-space: nowrap;
        }

        .activity-table tbody td {
            padding: 15px 13px;
            border-bottom: 1px solid #e8eef7;
            color: #344b6b;
            font-size: 13px;
            vertical-align: middle;
        }

        .activity-table tbody tr:hover {
            background: #f6f9ff;
        }

        .activity-type {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            color: #173d70;
            background: #e8f1ff;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .activity-user {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-weight: 700;
            color: #18365f;
        }

        .activity-avatar {
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #e7effc;
            color: #173d70;
            font-weight: 800;
        }

        .activity-empty {
            padding: 38px 15px !important;
            text-align: center;
            color: #71829b !important;
        }

        .activity-pagination {
            margin-top: 18px;
        }

        @media(max-width: 850px) {
            .activity-filters {
                grid-template-columns: 1fr 1fr;
            }

            .activity-stats {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media(max-width: 560px) {
            .activity-hero {
                padding: 23px;
            }

            .activity-hero h1 {
                font-size: 22px;
            }

            .activity-stats,
            .activity-filters {
                grid-template-columns: 1fr;
            }

            .activity-panel {
                padding: 16px;
            }
        }
    </style>

    {{-- HEADER --}}
    <section class="activity-hero">
        <div class="hero-icon">◷</div>
        <h1>Log Aktivitas Sistem</h1>
        <p>
            Pantau dan telusuri riwayat tindakan yang dilakukan oleh pengguna
            dalam sistem perpustakaan.
        </p>
    </section>

    {{-- STATISTIK --}}
    <section class="activity-stats">
        <div class="activity-stat">
            <small>Total Seluruh Aktivitas</small>
            <strong>{{ number_format($totalAktivitas) }}</strong>
        </div>

        <div class="activity-stat">
            <small>Aktivitas Hari Ini</small>
            <strong>{{ number_format($aktivitasHariIni) }}</strong>
        </div>

        <div class="activity-stat">
            <small>Aktivitas Bulan Ini</small>
            <strong>{{ number_format($aktivitasBulanIni) }}</strong>
        </div>
    </section>

    {{-- FILTER --}}
    <section class="activity-panel">
        <h2 class="activity-panel-title">
            Pencarian dan Filter Aktivitas
        </h2>

        <form method="GET" action="{{ route('admin.aktivitas.index') }}">
            <div class="activity-filters">

                <div class="activity-field">
                    <label for="cari">Cari Aktivitas atau Pengguna</label>
                    <input
                        id="cari"
                        type="text"
                        name="cari"
                        value="{{ request('cari') }}"
                        placeholder="Masukkan kata kunci..."
                    >
                </div>

                <div class="activity-field">
                    <label for="jenis_aktivitas">Jenis Aktivitas</label>
                    <select id="jenis_aktivitas" name="jenis_aktivitas">
                        <option value="">Semua Jenis</option>

                        @foreach($jenisAktivitas as $jenis)
                            <option
                                value="{{ $jenis }}"
                                @selected(request('jenis_aktivitas') == $jenis)
                            >
                                {{ $jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="activity-field">
                    <label for="tanggal">Tanggal</label>
                    <input
                        id="tanggal"
                        type="date"
                        name="tanggal"
                        value="{{ request('tanggal') }}"
                    >
                </div>

                <div style="display:flex; gap:8px;">
                    <button type="submit" class="activity-btn">
                        Terapkan
                    </button>

                    <a
                        href="{{ route('admin.aktivitas.index') }}"
                        class="activity-reset"
                    >
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </section>

    {{-- TABEL AKTIVITAS --}}
    <section class="activity-panel">
        <h2 class="activity-panel-title">Riwayat Aktivitas</h2>

        <div class="activity-table-wrap">
            <table class="activity-table">
                <thead>
                    <tr>
                        <th style="width:55px;">No.</th>
                        <th>Pengguna</th>
                        <th>Aktivitas</th>
                        <th>Jenis</th>
                        <th>Waktu</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($daftarAktivitas as $index => $item)
                        <tr>
                            <td>
                                {{ $daftarAktivitas->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="activity-user">
                                    <span class="activity-avatar">
                                        {{ strtoupper(substr($item->user->name ?? 'S', 0, 1)) }}
                                    </span>

                                    {{ $item->user->name ?? 'Pengguna tidak tersedia' }}
                                </div>
                            </td>

                            <td>{{ $item->aktivitas }}</td>

                            <td>
                                <span class="activity-type">
                                    {{ $item->jenis_aktivitas }}
                                </span>
                            </td>

                            <td>
                                @if($item->waktu)
                                    {{ $item->waktu->translatedFormat('d M Y') }}
                                    <br>
                                    <small style="color:#71829b;">
                                        {{ $item->waktu->format('H:i') }} WIB
                                    </small>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="activity-empty">
                                Belum ada aktivitas yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($daftarAktivitas->hasPages())
            <div class="activity-pagination">
                {{ $daftarAktivitas->links() }}
            </div>
        @endif
    </section>

</div>
@endsection