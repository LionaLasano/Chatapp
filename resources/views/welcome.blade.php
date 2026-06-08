<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
        <title>ChitChat</title>
        <meta name="theme-color" content="#f2f2f7">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
            body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; background: #f2f2f7; -webkit-font-smoothing: antialiased; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
            .container { max-width: 400px; width: 100%; }
            .logo { width: 80px; height: 80px; background: #007aff; border-radius: 22px; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; box-shadow: 0 8px 32px rgba(0,122,255,0.25); }
            .logo svg { width: 36px; height: 36px; color: white; }
            h1 { font-size: 34px; font-weight: 800; text-align: center; color: #1c1c1e; letter-spacing: -0.5px; }
            p { font-size: 16px; color: #8e8e93; text-align: center; margin-top: 8px; line-height: 1.4; }
            .btn-group { margin-top: 40px; display: flex; flex-direction: column; gap: 12px; }
            .btn-primary { background: #007aff; color: white; text-decoration: none; text-align: center; padding: 16px; border-radius: 14px; font-size: 17px; font-weight: 600; transition: all 0.2s; }
            .btn-primary:hover { background: #0066d6; }
            .btn-secondary { background: white; color: #007aff; text-decoration: none; text-align: center; padding: 16px; border-radius: 14px; font-size: 17px; font-weight: 600; box-shadow: 0 1px 3px rgba(0,0,0,0.06); transition: all 0.2s; }
            .btn-secondary:hover { background: #f2f2f7; }
            .features { margin-top: 48px; display: flex; flex-direction: column; gap: 16px; }
            .feature { background: white; border-radius: 14px; padding: 16px; display: flex; align-items: center; gap: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); }
            .feature-icon { width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; color: white; font-size: 18px; font-weight: 700; }
            .feature h3 { font-size: 15px; font-weight: 600; color: #1c1c1e; }
            .feature span { font-size: 13px; color: #8e8e93; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="logo">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
            </div>
            <h1>ChitChat</h1>
            <p>Connect, share, and chat<br>with everyone around you</p>

            <div class="btn-group">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/feed') }}" class="btn-primary">Open App</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary">Get Started</a>
                        <a href="{{ route('register') }}" class="btn-secondary">Create Account</a>
                    @endauth
                @endif
            </div>

            <div class="features">
                <div class="feature">
                    <div class="feature-icon" style="background:#007aff">💬</div>
                    <div><h3>Real-time Chat</h3><span>Instant messaging with friends</span></div>
                </div>
                <div class="feature">
                    <div class="feature-icon" style="background:#34c759">📱</div>
                    <div><h3>Social Feed</h3><span>Share your moments with everyone</span></div>
                </div>
                <div class="feature">
                    <div class="feature-icon" style="background:#ff9500">🔒</div>
                    <div><h3>Clean iOS Design</h3><span>Beautiful native-like experience</span></div>
                </div>
            </div>
        </div>
    </body>
</html>
