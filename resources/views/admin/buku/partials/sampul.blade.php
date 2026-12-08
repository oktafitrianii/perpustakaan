
@php
    $bukuSampul = $bukuSampul ?? null;
    $kelasSampul = $kelasSampul ?? 'h-full w-full';
    $idSampul = $idSampul ?? null;

    $paletSampul = [
        ['#10264d', '#2864ad', '#e3bd68'],
        ['#193b50', '#32758a', '#e9c77c'],
        ['#29244f', '#554b91', '#e7c77d'],
        ['#493047', '#87516b', '#edc58b'],
        ['#183c35', '#39745e', '#e2c27a'],
        ['#493326', '#916345', '#e7c77d'],
        ['#17364e', '#347ca1', '#e5c77e'],
        ['#343b50', '#68758e', '#e9c77c'],
    ];

    $identitasSampul = $bukuSampul
        ? (string) ($bukuSampul->id ?? $bukuSampul->judul ?? 'buku')
        : 'buku';

    $nomorPalet = abs(crc32($identitasSampul)) % count($paletSampul);
    [$warnaDasar, $warnaAksen, $warnaEmas] = $paletSampul[$nomorPalet];

    $judulSampul = $bukuSampul->judul ?? 'Koleksi Buku';
    $penulisSampul = $bukuSampul->penulis ?? 'Perpustakaan Digital';

    $judulPendek = mb_strimwidth($judulSampul, 0, 35, '...');
    $penulisPendek = mb_strimwidth($penulisSampul, 0, 28, '...');

    $judulSvg = htmlspecialchars($judulPendek, ENT_QUOTES, 'UTF-8');
    $penulisSvg = htmlspecialchars($penulisPendek, ENT_QUOTES, 'UTF-8');

    $svgSampul = '
    <svg xmlns="http://www.w3.org/2000/svg" width="360" height="480" viewBox="0 0 360 480">
        <defs>
            <linearGradient id="latar" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="'.$warnaDasar.'"/>
                <stop offset="100%" stop-color="'.$warnaAksen.'"/>
            </linearGradient>
        </defs>

        <rect width="360" height="480" fill="url(#latar)"/>
        <rect x="17" y="17" width="326" height="446" rx="8"
            fill="none" stroke="'.$warnaEmas.'" stroke-width="2"/>

        <circle cx="180" cy="150" r="82"
            fill="none" stroke="'.$warnaEmas.'" stroke-opacity=".25" stroke-width="2"/>

        <path d="M105 116 Q145 95 180 119 Q215 95 255 116 L255 218 Q215 197 180 222 Q145 197 105 218 Z"
            fill="none" stroke="'.$warnaEmas.'" stroke-width="6"
            stroke-linejoin="round"/>

        <path d="M180 120 L180 220"
            stroke="'.$warnaEmas.'" stroke-width="4"/>

        <path d="M120 143 Q150 130 165 145 M120 164 Q150 151 165 166 M195 145 Q225 130 240 143 M195 166 Q225 151 240 164"
            fill="none" stroke="'.$warnaEmas.'" stroke-width="3" stroke-linecap="round"/>

        <text x="180" y="290" fill="'.$warnaEmas.'"
            font-family="Arial, sans-serif" font-size="15"
            letter-spacing="4" text-anchor="middle">KOLEKSI BUKU</text>

        <text x="180" y="335" fill="#ffffff"
            font-family="Arial, sans-serif" font-size="22"
            font-weight="bold" text-anchor="middle">'.$judulSvg.'</text>

        <text x="180" y="370" fill="#ffffff"
            font-family="Arial, sans-serif" font-size="14"
            text-anchor="middle">'.$penulisSvg.'</text>

        <line x1="115" y1="397" x2="245" y2="397"
            stroke="'.$warnaEmas.'" stroke-width="2"/>

        <text x="180" y="425" fill="#ffffff"
            font-family="Arial, sans-serif" font-size="12"
            letter-spacing="2" text-anchor="middle">UNIVERSITAS PRABUMULIH</text>
    </svg>';

    $sampulOtomatis = 'data:image/svg+xml;base64,'.base64_encode($svgSampul);

    $gambarSampul = $sampulOtomatis;

    if ($bukuSampul && !empty($bukuSampul->gambar_sampul)) {
        $pathSampul = $bukuSampul->gambar_sampul;

        if (
            !in_array($pathSampul, [
                'images/buku/default-book.jpg',
                'images/buku/default-book.svg',
            ])
            && \Illuminate\Support\Facades\Storage::disk('public')->exists($pathSampul)
        ) {
            $gambarSampul = asset('storage/'.$pathSampul);
        }
    }
@endphp

<img
    @if(!empty($idSampul))
        id="{{ $idSampul }}"
    @endif
    src="{{ $gambarSampul }}"
    onerror="this.onerror=null;this.src='{{ $sampulOtomatis }}';"
    alt="Sampul {{ $bukuSampul->judul ?? 'buku' }}"
    class="{{ $kelasSampul }} object-cover"
>
