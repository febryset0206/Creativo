
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Creativo') | Creativo</title>

    <style>
        :root {
            --bg-canvas: #121214;
            --bg-surface: #1a1a1e;
            --bg-raised: #232328;
            --border-subtle: #2a2a30;
            --text-primary: #f2f3f5;
            --text-secondary: #b5bac1;
            --text-muted: #949ba4;
            --primary: #5865f2;
            --primary-hover: #4752c4;
            --danger: #f23f42;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background:
                radial-gradient(
                    ellipse at top,
                    rgba(88, 101, 242, 0.10),
                    transparent 55%
                ),
                var(--bg-canvas);

            color: var(--text-primary);
            font-family: Inter, system-ui, sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .page-shell {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px 16px;
        }

        .auth-card {
            width: 100%;
            max-width: 440px;
            padding: 30px;
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 24px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 27px;
        }

        .brand-mark {
            width: 46px;
            height: 46px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 15px;
            background: var(--primary);
            color: white;
            font-size: 25px;
            font-weight: 800;
        }

        .brand h1 {
            margin: 0;
            font-size: 21px;
            letter-spacing: -0.5px;
        }

        .brand p {
            margin: 3px 0 0;
            color: var(--text-muted);
            font-size: 11px;
        }

        .auth-tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px;
            padding: 4px;
            background: var(--bg-raised);
            border-radius: 12px;
            margin-bottom: 24px;
        }

        .auth-tabs a {
            padding: 12px;
            border-radius: 9px;
            color: var(--text-muted);
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            transition: 0.2s;
        }

        .auth-tabs a.active {
            background: var(--primary);
            color: white;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            min-height: 46px;
            padding: 0 14px;
            color: var(--text-primary);
            background: var(--bg-raised);
            border: 1px solid var(--border-subtle);
            border-radius: 11px;
            outline: none;
            font-size: 13px;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(88, 101, 242, 0.15);
        }

        .form-control::placeholder {
            color: #71717b;
        }

        .submit-button {
            width: 100%;
            min-height: 48px;
            border: none;
            border-radius: 12px;
            background: var(--primary);
            color: white;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .submit-button:hover {
            background: var(--primary-hover);
        }

        .auth-note {
            margin-top: 20px;
            padding: 13px;
            background: var(--bg-raised);
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            color: var(--text-secondary);
            font-size: 11px;
            line-height: 1.7;
        }

        .alert-error {
            padding: 13px;
            margin-bottom: 18px;
            border-radius: 11px;
            border: 1px solid rgba(242, 63, 66, 0.3);
            background: rgba(242, 63, 66, 0.12);
            color: #ff8588;
            font-size: 12px;
            line-height: 1.7;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 4px 0 19px;
            color: var(--text-secondary);
            font-size: 12px;
        }

        .remember-row input {
            accent-color: var(--primary);
        }

        .dashboard-card {
            width: 100%;
            max-width: 560px;
        }

        .account-info {
            margin: 22px 0;
            padding: 18px;
            background: var(--bg-raised);
            border: 1px solid var(--border-subtle);
            border-radius: 15px;
            line-height: 1.9;
            font-size: 13px;
            color: var(--text-secondary);
        }

        .account-info strong {
            color: var(--text-primary);
        }

        .account-pill {
            display: inline-block;
            padding: 5px 10px;
            margin-top: 5px;
            border-radius: 30px;
            background: rgba(88, 101, 242, 0.16);
            color: #aab2ff;
            font-size: 11px;
            font-weight: 700;
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 22px 18px;
                border-radius: 19px;
            }
        }
    </style>
</head>

<body>

    @yield('content')

</body>
</html>
