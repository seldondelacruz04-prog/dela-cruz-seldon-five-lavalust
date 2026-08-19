<!DOCTYPE html>
<html>
<head>
    <title>Student Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #060a18;
            --bg-2: #0b1230;
            --surface: rgba(255,255,255,0.035);
            --surface-border: rgba(120,170,255,0.16);
            --cyan: #4ce3ff;
            --violet: #8b6bff;
            --magenta: #ff4fa3;
            --text: #eef1fb;
            --text-dim: #7c85ab;
            --mono: 'JetBrains Mono', monospace;
            --display: 'Space Grotesk', sans-serif;
            --body: 'Inter', sans-serif;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        html, body {
            height: 100%;
            overflow: hidden;
        }

        body {
            font-family: var(--body);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background:
                radial-gradient(circle at 15% 15%, rgba(76,227,255,0.12), transparent 42%),
                radial-gradient(circle at 85% 85%, rgba(139,107,255,0.16), transparent 45%),
                var(--bg);
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(120,170,255,0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(120,170,255,0.05) 1px, transparent 1px);
            background-size: 34px 34px;
            mask-image: radial-gradient(circle at 50% 50%, black 0%, transparent 75%);
            z-index: 0;
        }

        .container {
            position: relative;
            z-index: 1;
            text-align: center;
            background: var(--surface);
            backdrop-filter: blur(22px);
            border: 1px solid var(--surface-border);
            border-radius: 26px;
            padding: 56px 48px;
            box-shadow:
                0 0 0 1px rgba(76,227,255,0.05) inset,
                0 20px 60px rgba(0,0,0,0.55);
            max-width: 480px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: var(--mono);
            font-size: 10px;
            letter-spacing: 2px;
            color: var(--cyan);
            padding: 6px 16px;
            border: 1px solid rgba(76,227,255,0.35);
            border-radius: 20px;
            margin-bottom: 24px;
            text-transform: uppercase;
        }
        .badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--cyan);
            box-shadow: 0 0 8px var(--cyan);
            animation: pulse-dot 2s ease-in-out infinite;
        }
        @keyframes pulse-dot {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.35; }
        }

        h1 {
            font-family: var(--display);
            font-size: 32px;
            font-weight: 700;
            background: linear-gradient(120deg, #ffffff, var(--cyan) 60%, var(--violet));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 14px;
            line-height: 1.15;
        }

        .name-highlight {
            background: linear-gradient(120deg, #ff4fa3, #ff6b9d);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        p.desc {
            color: var(--text-dim);
            font-size: 15px;
            margin-bottom: 36px;
            line-height: 1.55;
        }

        .btn-group {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            text-decoration: none;
            font-family: var(--display);
            padding: 13px 30px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.25s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--cyan), var(--violet));
            color: #06101f;
            box-shadow: 0 8px 24px rgba(139,107,255,0.4);
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(139,107,255,0.55);
        }

        .btn-outline {
            background: transparent;
            color: var(--cyan);
            border: 1px solid rgba(76,227,255,0.35);
        }
        .btn-outline:hover {
            background: rgba(76,227,255,0.08);
            transform: translateY(-3px);
        }
    </style>
</head>
<body>
    <div class="container">
        <span class="badge">Student Portal</span>
        <h1>Hey, I'm <span class="name-highlight">Seldon</span>. Welcome to my Student Page</h1>
        <p class="desc">Explore my student profile, achievements, and personal information — all in one place.</p>
        <div class="btn-group">
            <a href="<?= site_url('student'); ?>" class="btn btn-outline">Home</a>
            <a href="<?= site_url('student/profile'); ?>" class="btn btn-primary">View Profile</a>
        </div>
    </div>
</body>
</html>