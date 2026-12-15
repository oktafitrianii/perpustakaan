
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Laporan Tidak Valid</title>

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

        .card {
            max-width: 600px;
            margin: 50px auto;
            background: white;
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
        }

        .header p {
            color: #e3bd68;
            font-size: 13px;
            margin: 8px 0 0;
        }

        .content {
            padding: 35px 25px;
            text-align: center;
        }

        .icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #fdecec;
            color: #c62828;
            font-size: 35px;
            font-weight: bold;
        }

        h2 {
            color: #b42318;
            font-size: 21px;
        }

        .message {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
        }
    </style>
</head>

<body>
    <main class="card">
        <header class="header">
            <h1>UNIVERSITAS PRABUMULIH</h1>
            <p>PERPUSTAKAAN DIGITAL</p>
        </header>

        <section class="content">
            <div class="icon">!</div>

            <h2>DOKUMEN TIDAK VALID</h2>

            <p class="message">
                Kode verifikasi yang dipindai tidak ditemukan
                dalam sistem Perpustakaan Digital Universitas
                Prabumulih.
            </p>

            <p class="message">
                Mohon pastikan QR Code berasal dari laporan
                resmi yang diterbitkan oleh sistem.
            </p>
        </section>
    </main>
</body>
</html>
