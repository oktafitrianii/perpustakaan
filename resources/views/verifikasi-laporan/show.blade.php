
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Laporan - Perpustakaan Digital Universitas Prabumulih</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 16px;
            font-family: Arial, sans-serif;
            background: #edf2f8;
            color: #172b4d;
        }

        .verification-card {
            width: 100%;
            max-width: 650px;
            margin: 30px auto;
            background: #fff;
            border: 1px solid #d9e1ed;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(9, 26, 54, .08);
        }

        .header {
            background: #091a36;
            color: white;
            text-align: center;
            padding: 28px 20px;
            border-bottom: 5px solid #e3bd68;
        }

        .header h1 {
            margin: 0;
            font-size: 21px;
            letter-spacing: 1px;
        }

        .header p {
            margin: 8px 0 0;
            font-size: 13px;
            color: #e3bd68;
        }

        .content {
            padding: 30px;
        }

        .status {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 13px;
            margin-bottom: 25px;
            border-radius: 8px;
            background: #e8f7ee;
            color: #176b39;
            font-weight: bold;
        }

        .status-icon {
            font-size: 20px;
        }

        .content h2 {
            text-align: center;
            font-size: 19px;
            margin: 0 0 25px;
        }

        .info {
            border: 1px solid #e1e7f0;
            border-radius: 9px;
            overflow: hidden;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding: 14px 16px;
            border-bottom: 1px solid #e1e7f0;
            font-size: 14px;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #64748b;
        }

        .info-value {
            text-align: right;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            color: #64748b;
            font-size: 12px;
            line-height: 1.7;
        }

        @media (max-width: 480px) {
            .content {
                padding: 20px 16px;
            }

            .info-row {
                flex-direction: column;
                gap: 6px;
            }

            .info-value {
                text-align: left;
            }
        }
    </style>
</head>

<body>
    <main class="verification-card">
        <header class="header">
            <h1>UNIVERSITAS PRABUMULIH</h1>
            <p>PERPUSTAKAAN DIGITAL</p>
        </header>

        <section class="content">
            <div class="status">
                <span class="status-icon">✓</span>
                DOKUMEN TERVERIFIKASI
            </div>

            <h2>Informasi Keaslian Laporan</h2>

            <div class="info">
                <div class="info-row">
                    <span class="info-label">Jenis Laporan</span>
                    <span class="info-value">
                        {{ $laporan->jenis_laporan }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Diterbitkan oleh</span>
                    <span class="info-value">
                        {{ $laporan->nama_penerbit }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Jabatan</span>
                    <span class="info-value">
                        {{ ucfirst($laporan->role_penerbit) }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Tanggal Penerbitan</span>
                    <span class="info-value">
                        {{ $laporan->diterbitkan_pada->translatedFormat('d F Y, H:i') }} WIB
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Kode Verifikasi</span>
                    <span class="info-value">
                        {{ $laporan->token }}
                    </span>
                </div>
            </div>

            <div class="footer">
                Dokumen ini terdaftar dalam sistem verifikasi
                Perpustakaan Digital Universitas Prabumulih.
                <br>
                Informasi ini menunjukkan bahwa kode verifikasi
                cocok dengan data penerbitan yang tersimpan di sistem.
            </div>
        </section>
    </main>
</body>
</html>