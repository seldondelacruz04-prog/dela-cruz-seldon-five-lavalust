<!DOCTYPE html>
<html>
<head>
    <title>Student Profile</title>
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
            width: 100%;
            overflow: hidden;
            overscroll-behavior: none;
            touch-action: none;
        }

        body {
            font-family: var(--body);
            display: flex;
            justify-content: center;
            align-items: center;
            position: fixed;
            inset: 0;
            background:
                radial-gradient(circle at 15% 10%, rgba(76,227,255,0.10), transparent 40%),
                radial-gradient(circle at 85% 90%, rgba(139,107,255,0.14), transparent 45%),
                var(--bg);
        }

        /* faint circuit grid */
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

        .card {
            position: relative;
            z-index: 1;
            background: var(--surface);
            backdrop-filter: blur(22px);
            border: 1px solid var(--surface-border);
            border-radius: 20px;
            padding: 18px 26px 16px;
            width: 100%;
            max-width: 420px;
            max-height: 92vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow:
                0 0 0 1px rgba(76,227,255,0.05) inset,
                0 20px 60px rgba(0,0,0,0.55);
        }

        /* badge / lanyard notch */
        .badge-notch {
            width: 40px;
            height: 5px;
            border-radius: 4px;
            background: rgba(76,227,255,0.35);
            margin: 0 auto 8px;
            box-shadow: 0 0 10px rgba(76,227,255,0.6);
            flex-shrink: 0;
        }

        .status-tag {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-family: var(--mono);
            font-size: 8.5px;
            letter-spacing: 1.5px;
            color: var(--cyan);
            text-transform: uppercase;
            margin-bottom: 8px;
            flex-shrink: 0;
        }
        .status-tag::before {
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

        .avatar-frame {
            position: relative;
            width: 84px;
            height: 84px;
            margin: 0 auto 8px;
            flex-shrink: 0;
        }

        .avatar-ring {
            position: absolute;
            inset: -6px;
            border-radius: 50%;
            background: conic-gradient(from 0deg, var(--cyan), var(--violet), var(--magenta), var(--cyan));
            padding: 2px;
            -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            animation: spin 6s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .avatar {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            display: block;
            object-fit: cover;
            border: 2px solid var(--bg-2);
            position: relative;
            z-index: 1;
        }

        h1 {
            text-align: center;
            font-family: var(--display);
            font-size: 17px;
            font-weight: 700;
            letter-spacing: 0.2px;
            background: linear-gradient(120deg, #ffffff, var(--cyan) 65%, var(--violet));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 3px;
            flex-shrink: 0;
        }

        .subtitle {
            text-align: center;
            color: var(--text-dim);
            font-size: 10px;
            font-style: italic;
            margin-bottom: 8px;
            padding: 0 8px;
            line-height: 1.3;
            flex-shrink: 0;
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(76,227,255,0.35), rgba(139,107,255,0.35), transparent);
            margin: 8px 0 8px;
            flex-shrink: 0;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5px;
            flex-shrink: 1;
            overflow: hidden;
        }

        .info-item {
            background: rgba(255,255,255,0.025);
            border: 1px solid rgba(120,170,255,0.10);
            border-left: 2px solid var(--cyan);
            border-radius: 7px;
            padding: 5px 8px;
            transition: border-color 0.25s ease, background 0.25s ease;
        }
        .info-item:hover {
            background: rgba(76,227,255,0.05);
            border-left-color: var(--violet);
        }

        .info-item.full {
            grid-column: 1 / -1;
        }

        .info-label {
            font-family: var(--mono);
            font-size: 7px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--cyan);
            opacity: 0.85;
            margin-bottom: 1px;
        }

        .info-value {
            font-size: 10.5px;
            color: var(--text);
            font-weight: 500;
            word-break: break-word;
            line-height: 1.25;
        }

        .socials {
            margin-top: 10px;
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .socials a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 1px solid rgba(120,170,255,0.2);
            background: rgba(255,255,255,0.03);
            color: var(--cyan);
            transition: all 0.25s ease;
        }
        .socials a:hover {
            transform: translateY(-3px);
            border-color: var(--cyan);
            box-shadow: 0 6px 18px rgba(76,227,255,0.35);
            color: #fff;
            background: linear-gradient(135deg, rgba(76,227,255,0.25), rgba(139,107,255,0.25));
        }
        .socials svg { width: 13px; height: 13px; }

        .nav {
            margin-top: 10px;
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .nav a {
            text-decoration: none;
            font-family: var(--display);
            font-weight: 600;
            font-size: 11px;
            padding: 7px 18px;
            border-radius: 9px;
            transition: all 0.25s ease;
        }

        .nav a:first-child {
            background: transparent;
            color: var(--cyan);
            border: 1px solid rgba(76,227,255,0.35);
        }
        .nav a:first-child:hover {
            background: rgba(76,227,255,0.08);
            transform: translateY(-2px);
        }

        .nav a:last-child {
            background: linear-gradient(135deg, var(--cyan), var(--violet));
            color: #06101f;
            box-shadow: 0 6px 20px rgba(139,107,255,0.4);
        }
        .nav a:last-child:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 26px rgba(139,107,255,0.55);
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="badge-notch"></div>
        <div class="status-tag">Student Access</div>

        <div class="avatar-frame">
            <div class="avatar-ring"></div>
            <img src="<?php echo base_url('assets/image/d3f2d3a8-5898-4b38-9100-1ff28c505169.jpg'); ?>" alt="<?= $name; ?>" class="avatar">
        </div>

        <h1><?= $name; ?></h1>
        <p class="subtitle">"<?= $description; ?>"</p>

        <div class="divider"></div>

        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Student ID</div>
                <div class="info-value"><?= $student_id; ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Course</div>
                <div class="info-value"><?= $course; ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Year Level</div>
                <div class="info-value"><?= $year; ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Section</div>
                <div class="info-value"><?= $section; ?></div>
            </div>
            <div class="info-item full">
                <div class="info-label">Email</div>
                <div class="info-value"><?= $email; ?></div>
            </div>
            <div class="info-item full">
                <div class="info-label">Address</div>
                <div class="info-value"><?= $address; ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Contact</div>
                <div class="info-value"><?= $contact; ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Hobbies</div>
                <div class="info-value"><?= $hobbies; ?></div>
            </div>
            <div class="info-item full">
                <div class="info-label">Skills</div>
                <div class="info-value"><?= $skills; ?></div>
            </div>
        </div>

        <div class="socials">
            <a href="<?= $facebook; ?>" target="_blank" aria-label="Facebook">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5.02 3.66 9.18 8.44 9.94v-7.03H7.9v-2.91h2.54V9.85c0-2.51 1.49-3.9 3.77-3.9 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56v1.87h2.78l-.44 2.91h-2.34V22c4.78-.76 8.44-4.92 8.44-9.94z"/></svg>
            </a>
            <a href="<?= $instagram; ?>" target="_blank" aria-label="Instagram">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c2.72 0 3.06.01 4.12.06 1.06.05 1.79.22 2.43.47.66.26 1.21.6 1.76 1.15.5.5.9 1.1 1.15 1.76.25.64.42 1.37.47 2.43.05 1.06.06 1.4.06 4.12s-.01 3.06-.06 4.12c-.05 1.06-.22 1.79-.47 2.43a4.9 4.9 0 0 1-1.15 1.76 4.9 4.9 0 0 1-1.76 1.15c-.64.25-1.37.42-2.43.47-1.06.05-1.4.06-4.12.06s-3.06-.01-4.12-.06c-1.06-.05-1.79-.22-2.43-.47a4.9 4.9 0 0 1-1.76-1.15 4.9 4.9 0 0 1-1.15-1.76c-.25-.64-.42-1.37-.47-2.43C2.01 15.06 2 14.72 2 12s.01-3.06.06-4.12c.05-1.06.22-1.79.47-2.43.26-.66.6-1.21 1.15-1.76A4.9 4.9 0 0 1 5.44 2.53c.64-.25 1.37-.42 2.43-.47C8.94 2.01 9.28 2 12 2zm0 5a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 8.2a3.2 3.2 0 1 1 0-6.4 3.2 3.2 0 0 1 0 6.4zm5.2-8.4a1.17 1.17 0 1 1 0-2.34 1.17 1.17 0 0 1 0 2.34z"/></svg>
            </a>
            <a href="<?= $github; ?>" target="_blank" aria-label="GitHub">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.58 2 12.19c0 4.49 2.87 8.3 6.84 9.65.5.1.68-.22.68-.49v-1.9c-2.78.62-3.37-1.19-3.37-1.19-.46-1.2-1.11-1.52-1.11-1.52-.91-.63.07-.62.07-.62 1 .07 1.53 1.05 1.53 1.05.89 1.56 2.34 1.11 2.91.85.09-.66.35-1.11.63-1.37-2.22-.26-4.56-1.14-4.56-5.05 0-1.11.39-2.02 1.03-2.73-.1-.26-.45-1.31.1-2.73 0 0 .84-.28 2.75 1.04a9.3 9.3 0 0 1 5 0c1.9-1.32 2.75-1.04 2.75-1.04.55 1.42.2 2.47.1 2.73.64.71 1.03 1.62 1.03 2.73 0 3.92-2.34 4.78-4.57 5.04.36.32.68.94.68 1.9v2.82c0 .27.18.6.69.49A10.02 10.02 0 0 0 22 12.19C22 6.58 17.52 2 12 2z"/></svg>
            </a>
        </div>

        <div class="nav">
            <a href="<?= site_url('student'); ?>">Home</a>
            <a href="<?= site_url('student/profile'); ?>">Profile</a>
        </div>
    </div>
</body>
</html>