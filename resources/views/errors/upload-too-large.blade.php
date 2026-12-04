
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Upload Terlalu Besar - Creativo</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 22px;
            background: #11121a;
            color: #f4f4f8;
            font-family: Inter, system-ui, sans-serif;
        }

        .dialog {
            width: min(100%, 460px);
            padding: 28px;
            border: 1px solid #393b4d;
            border-radius: 20px;
            background: #1c1e2a;
            box-shadow: 0 24px 80px #0008;
            text-align: center;
        }

        .icon {
            width: 54px;
            height: 54px;
            display: grid;
            place-items: center;
            margin: 0 auto 16px;
            border-radius: 16px;
            background: #ffb0201a;
            color: #ffbf52;
            font-size: 27px;
        }

        h1 {
            margin: 0 0 9px;
            font-size: 21px;
        }

        p {
            margin: 0;
            color: #b6b8c8;
            font-size: 14px;
            line-height: 1.7;
        }

        .hint {
            margin-top: 14px;
            padding: 12px;
            border: 1px solid #44465a;
            border-radius: 12px;
            background: #252736;
            font-size: 12px;
        }

        a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 43px;
            margin-top: 20px;
            padding: 0 18px;
            border-radius: 11px;
            background: #6875f5;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 750;
        }
    </style>
</head>

<body>

    <main class="dialog" role="alertdialog">

        <div class="icon">!</div>

        <h1>File Terlalu Besar</h1>

        <p>
            Total data upload melewati batas yang
            diizinkan server. File belum berhasil dikirim.
        </p>

        <div class="hint">
            Batas upload mentah Creativo adalah
            <strong>150 MB</strong>.

            File di atas 50 MB akan dioptimalkan
            setelah berhasil diunggah.
        </div>

        <a href="{{ $backUrl }}"
           onclick="if (history.length > 1) {
               event.preventDefault();
               history.back();
           }">
            Kembali ke halaman sebelumnya
        </a>

    </main>

</body>
</html>
