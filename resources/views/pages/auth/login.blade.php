<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In{{ !empty($companySetting->company_name) ? ' | ' . $companySetting->company_name : '' }}</title>

    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['Manrope', 'ui-sans-serif', 'system-ui', 'sans-serif'] } } }
        }
    </script>

    <style>
        :root {
            --navy: #0b2a4a;
            --navy-2: #123a63;
            --page: #eef3f6;
            --amber: #f5a524;
            --line: #cfd9e2;
            --ink: #14263a;
            --muted: #5d7186;
        }
        body { background: var(--page); color: var(--ink); }

        /* ---------- Navy header with moving waves ---------- */
        .hero {
            position: absolute; top: 0; left: 0; right: 0; height: 52vh; min-height: 340px;
            background: linear-gradient(180deg, var(--navy) 0%, var(--navy-2) 100%);
            overflow: hidden;
        }
        .waves { position: absolute; left: 0; bottom: -1px; width: 100%; height: 130px; }
        .wave {
            position: absolute; left: 0; bottom: 0; width: 200%; height: 100%;
            animation: waveMove linear infinite;
        }
        .wave path { fill: var(--page); }
        .wave.w1 { opacity: .35; animation-duration: 22s; height: 100%; }
        .wave.w2 { opacity: .6;  animation-duration: 15s; height: 80%; animation-direction: reverse; }
        .wave.w3 { opacity: 1;   animation-duration: 10s; height: 55%; }
        @keyframes waveMove { to { transform: translateX(-50%); } }

        /* ---------- Card: single slide-in ---------- */
        .card { animation: cardIn .8s cubic-bezier(.2,.8,.2,1) both; }
        @keyframes cardIn { from { opacity: 0; transform: translateY(32px); } to { opacity: 1; transform: none; } }

        /* ---------- Fields ---------- */
        .field-label { display: block; font-size: .85rem; font-weight: 600; color: var(--ink); margin-bottom: .45rem; }

        .field { position: relative; }
        .field input[type="email"],
        .field input[type="text"],
        .field input[type="password"] {
            width: 100%; height: 3rem; padding: 0 2.9rem; border-radius: .65rem;
            font: inherit; font-size: .95rem; color: var(--ink);
            background: #fff; border: 1.5px solid var(--line);
            outline: none; transition: border-color .2s, background .2s;
        }
        .field input::placeholder { color: #8a9bad; }
        .field input:hover { border-color: #a9b9c8; }
        .field input:focus { border-color: var(--navy); }

        /* amber line that grows from the centre on focus */
        .field::after {
            content: ""; position: absolute; left: .65rem; right: .65rem; bottom: 0; height: 3px;
            background: var(--amber); border-radius: 3px;
            transform: scaleX(0); transition: transform .35s cubic-bezier(.2,.8,.2,1);
            pointer-events: none;
        }
        .field:focus-within::after { transform: scaleX(1); }

        .field .icon {
            position: absolute; left: 1rem; top: 50%; transform: translateY(-50%);
            width: 1.2rem; height: 1.2rem; color: #8a9bad; pointer-events: none; transition: color .2s;
        }
        .field:focus-within .icon { color: var(--navy); }

        .field.err input { border-color: #dc2626; }
        .field.err::after { background: #dc2626; transform: scaleX(1); }
        .field.err .icon { color: #dc2626; }

        .field input:-webkit-autofill {
            -webkit-text-fill-color: var(--ink);
            -webkit-box-shadow: 0 0 0 1000px #fff inset;
        }

        /* ---------- Button: amber fill slides in from the left ---------- */
        .btn-main {
            position: relative; overflow: hidden; width: 100%; height: 3rem; border-radius: .65rem;
            background: var(--navy); color: #fff; font-weight: 700; font-size: .95rem;
            transition: color .35s, box-shadow .35s;
            box-shadow: 0 8px 20px -10px rgba(11,42,74,.8);
        }
        .btn-main::before {
            content: ""; position: absolute; inset: 0; background: var(--amber);
            transform: translateX(-101%); transition: transform .45s cubic-bezier(.2,.8,.2,1);
        }
        .btn-main:hover::before, .btn-main:focus-visible::before { transform: translateX(0); }
        .btn-main:hover, .btn-main:focus-visible { color: var(--navy); }
        .btn-main:focus-visible { outline: 2px solid var(--navy); outline-offset: 3px; }
        .btn-main > span { position: relative; z-index: 1; }
        .btn-main .arrow { transition: transform .35s; }
        .btn-main:hover .arrow { transform: translateX(5px); }
        .btn-main:disabled { opacity: .8; cursor: not-allowed; }

        /* checkbox */
        .check { accent-color: var(--navy); width: 1rem; height: 1rem; }

        /* link underline slide */
        .link-anim { position: relative; }
        .link-anim::after { content: ""; position: absolute; left: 0; bottom: -2px; height: 2px; width: 0; background: var(--amber); transition: width .3s; }
        .link-anim:hover::after { width: 100%; }

        @media (prefers-reduced-motion: reduce) { * { animation: none !important; transition-duration: .01ms !important; } }
    </style>
</head>

<body class="min-h-screen font-sans antialiased relative">

    {{-- Header with waves --}}
    <div class="hero" aria-hidden="true">
        <div class="waves">
            <svg class="wave w1" viewBox="0 0 2880 120" preserveAspectRatio="none"><path d="M0,60 C240,0 480,120 720,60 C960,0 1200,120 1440,60 C1680,0 1920,120 2160,60 C2400,0 2640,120 2880,60 L2880,120 L0,120 Z"/></svg>
            <svg class="wave w2" viewBox="0 0 2880 120" preserveAspectRatio="none"><path d="M0,70 C180,20 540,110 720,70 C900,30 1260,110 1440,70 C1620,20 1980,110 2160,70 C2340,30 2700,110 2880,70 L2880,120 L0,120 Z"/></svg>
            <svg class="wave w3" viewBox="0 0 2880 120" preserveAspectRatio="none"><path d="M0,80 C300,30 420,110 720,80 C1020,50 1140,110 1440,80 C1740,30 1860,110 2160,80 C2460,50 2580,110 2880,80 L2880,120 L0,120 Z"/></svg>
        </div>
    </div>

    <main class="relative z-10 min-h-screen flex flex-col items-center justify-center px-4 py-10">

        {{-- Logo + company --}}
        <div class="text-center mb-8">
            @if (!empty($companySetting->company_logo_two))
                <a href="/" class="inline-block mb-3">
                    <img alt="Logo" src="{{ url(Storage::url($companySetting->company_logo_two)) }}" class="h-16 w-auto mx-auto">
                </a>
            @else
                <div class="w-14 h-14 mx-auto mb-3 rounded-xl bg-white text-[color:var(--navy)] flex items-center justify-center text-2xl font-extrabold shadow-lg">
                    {{ strtoupper(substr($companySetting->company_name ?? 'C', 0, 1)) }}
                </div>
            @endif
            @if (!empty($companySetting->company_name))
                <p class="text-white/90 font-semibold tracking-wide">{{ $companySetting->company_name }}</p>
            @endif
        </div>

        {{-- Card --}}
        <div class="card w-full max-w-md bg-white rounded-2xl border border-slate-200/80 shadow-[0_24px_60px_-24px_rgba(11,42,74,.35)] p-8 sm:p-10">

            <h1 class="text-2xl font-extrabold text-[color:var(--ink)]">Sign in</h1>
            <p class="mt-1 mb-7 text-sm text-[color:var(--muted)]">Enter your email and password to open your account.</p>

            @if (session('status'))
                <div class="mb-5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm px-4 py-3">
                    {{ session('status') }}
                </div>
            @endif

            <form id="kt_sign_in_form" method="POST" action="{{ route('login') }}" class="space-y-5" novalidate>
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="field-label">Email address</label>
                    <div class="field @error('email') err @enderror">
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                               placeholder="you@example.com" autocomplete="email" autofocus required>
                        <svg class="icon" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                    </div>
                    @error('email') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="field-label">Password</label>
                    <div class="field @error('password') err @enderror">
                        <input id="password" type="password" name="password"
                               placeholder="Enter your password" autocomplete="current-password" required>
                        <svg class="icon" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                        <button type="button" id="togglePassword" aria-label="Show password"
                                class="absolute right-3 top-1/2 -translate-y-1/2 p-1 text-slate-400 hover:text-[color:var(--navy)] transition-colors">
                            <svg id="eyeOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <svg id="eyeClosed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                        </button>
                    </div>
                    @error('password') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Remember + Forgot --}}
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-[color:var(--muted)] cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="check">
                        Remember me
                    </label>
                    <a href="{{ route('password.request') }}" class="link-anim text-sm font-semibold text-[color:var(--navy)]">
                        Forgot password?
                    </a>
                </div>

                {{-- Submit --}}
                <button type="submit" id="kt_sign_in_submit" class="btn-main">
                    <span id="btnLabel" class="inline-flex items-center justify-center gap-2">
                        Sign in
                        <svg class="arrow w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </span>
                    <span id="btnSpinner" class="hidden absolute inset-0 items-center justify-center">
                        <svg class="animate-spin h-5 w-5" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"/>
                            <path fill="currentColor" class="opacity-75" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
                        </svg>
                    </span>
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-[color:var(--muted)] mt-6">
            &copy; {{ date('Y') }} {{ $companySetting->company_name ?? '' }}. All rights reserved.
        </p>
    </main>

    <script>
        // Show / hide password
        const pw = document.getElementById('password');
        const toggle = document.getElementById('togglePassword');
        toggle.addEventListener('click', () => {
            const show = pw.type === 'password';
            pw.type = show ? 'text' : 'password';
            toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            document.getElementById('eyeOpen').classList.toggle('hidden', show);
            document.getElementById('eyeClosed').classList.toggle('hidden', !show);
        });

        // Loading state on submit
        document.getElementById('kt_sign_in_form').addEventListener('submit', () => {
            const btn = document.getElementById('kt_sign_in_submit');
            btn.disabled = true;
            document.getElementById('btnLabel').classList.add('invisible');
            const sp = document.getElementById('btnSpinner');
            sp.classList.remove('hidden');
            sp.classList.add('flex');
        });
    </script>
</body>
</html>