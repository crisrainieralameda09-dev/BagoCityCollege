<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sign In | Bago City College</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700&display=swap">
<style>
:root {
    --navy: #002a52;
    --navy-dark: #001f42;
    --navy-light: #40607e;
    --surface: #F4F8FD;
    --white: #FFFFFF;
    --text: #17365D;
    --border: #b8cce7;
    --error: #a82332;
}
* { box-sizing: border-box; }
[hidden] { display: none !important; }
body { margin: 0; font: 400 1rem/1.45 Inter, Arial, sans-serif; color: var(--text); background: var(--surface); }
h2, h3, p { margin: 0; }
input, button { font: inherit; }
button { cursor: pointer; }
a { color: var(--navy); font-weight: 600; }
:focus-visible { outline: 3px solid var(--navy); outline-offset: 2px; }
.portal {
    --login-width: 42%;
    position: relative;
    isolation: isolate;
    display: grid;
    grid-template-columns: minmax(0, 1fr) var(--login-width);
    min-height: 100vh;
    min-height: 100svh;
    overflow: hidden;
    background: linear-gradient(145deg, var(--navy-dark) 50%, var(--navy-light));
}
.hero { display: flex; flex-direction: column; justify-content: space-between; gap: 2rem; min-width: 0; padding: clamp(1.6rem, 4.5vh, 3rem) 5vw clamp(6rem, 15vh, 9rem); color: var(--white); }
.campus-photo {
    position: absolute;
    z-index: -2;
    inset: 0 var(--login-width) 0 0;
    background: linear-gradient(180deg, #002a5250, #002a5230 42%, #002a52d9), url("{{ asset('login-entrance.jpg') }}") 65% center / cover no-repeat;
}
.brand { display: flex; align-items: center; gap: clamp(.7rem, 2vw, 1.7rem); }
.brand img { width: clamp(3.5rem, 7vw, 7rem); height: auto; }
.brand div { border-left: 1px solid #ffffffa0; padding-left: clamp(.7rem, 2vw, 1.7rem); text-align: left; }
.brand b { display: block; color: var(--white); font-size: clamp(1rem, 1.8vw, 1.85rem); letter-spacing: .015em; }
.brand small { display: block; margin-top: .15rem; font-size: clamp(.63rem, 1vw, .85rem); font-weight: 600; letter-spacing: .2em; }
.waves { position: absolute; z-index: -1; bottom: 0; left: 0; width: calc(100% - var(--login-width)); height: clamp(5rem, 22vh, 14rem); pointer-events: none; }
.page-controls { position: absolute; z-index: 2; top: 1rem; right: 1rem; }
.page-controls summary {
    display: grid;
    place-items: center;
    width: 44px;
    height: 44px;
    border: 1px solid var(--border);
    border-radius: 12px;
    list-style: none;
    background: var(--white);
    color: var(--navy);
    cursor: pointer;
}
.page-controls summary::-webkit-details-marker { display: none; }
.page-control-links {
    position: absolute;
    top: calc(100% + .5rem);
    right: 0;
    width: max-content;
    min-width: 10rem;
    padding: .35rem;
    border: 1px solid var(--border);
    border-radius: 12px;
    background: var(--white);
    box-shadow: 0 8px 24px #001f4226;
}
.back, .layout-picker button {
    display: block;
    width: 100%;
    padding: .55rem .75rem;
    border: 0;
    border-radius: 8px;
    background: transparent;
    color: var(--navy);
    font-size: .85rem;
    font-weight: 600;
    text-align: left;
    text-decoration: none;
}
.back:hover, .layout-picker button:hover { background: var(--surface); }
.layout-picker { display: grid; gap: 2px; margin-top: .2rem; padding-top: .3rem; border-top: 1px solid var(--border); }
.layout-picker button[aria-pressed=true] { color: var(--white); background: var(--navy); }
.panel {
    display: grid;
    place-items: center;
    min-width: 0;
    padding: 4.5rem clamp(1.5rem, 4vw, 4.5rem) 2.5rem;
    background: #f9f8f4;
}
.card {
    position: relative;
    z-index: 1;
    width: min(100%, 34rem);
}
.form-heading { color: var(--navy); font-size: clamp(2.4rem, 4vw, 3.75rem); line-height: 1.1; letter-spacing: -.045em; }
.form-heading::before { display: block; width: 2.8rem; height: 5px; margin-bottom: 1.35rem; border-radius: 1rem; background: #eab308; content: ""; }
.form-intro { max-width: 30ch; margin: .8rem 0 clamp(1.5rem, 4vh, 3rem); color: #425469; font-size: clamp(1rem, 1.35vw, 1.18rem); }
.icon { width: 20px; height: 20px; flex: none; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; vertical-align: middle; }
.field + .field { margin-top: clamp(1rem, 2.6vh, 1.65rem); }
.field label { display: block; margin-bottom: .55rem; font-size: .95rem; font-weight: 600; }
.control { position: relative; }
.control > .icon { position: absolute; top: 50%; left: 1rem; transform: translateY(-50%); color: #53657a; pointer-events: none; }
.control input { width: 100%; min-height: 58px; padding: .65rem 3rem; border: 1px solid #c5ced8; border-radius: 14px; background: var(--white); color: var(--text); }
.control input::placeholder { color: #516789; }
.control input[aria-invalid=true] { border-color: var(--error); }
.toggle { position: absolute; inset: 3px 3px 3px auto; min-width: 44px; border: 0; border-radius: 10px; background: transparent; color: var(--navy); }
.options, .remember { display: flex; align-items: center; gap: .5rem; }
.options { margin: 1rem 0 1.15rem; justify-content: space-between; flex-wrap: wrap; font-size: .92rem; }
.remember { min-height: 44px; cursor: pointer; }
.remember input { width: 17px; height: 17px; margin: 0; accent-color: var(--navy); }
.submit { background: var(--navy); color: var(--white); display: flex; align-items: center; justify-content: center; gap: .45rem; width: 100%; min-height: 60px; border: 0; border-radius: 14px; font-weight: 700; }
.submit:hover:enabled { background: var(--navy-dark); }
.submit:disabled { opacity: .8; cursor: wait; }
.contact { margin-top: 2rem; padding-top: 1.55rem; border-top: 1px solid #dce2e9; font-size: .95rem; }
.error { margin: .35rem 0; color: var(--error); font-size: .85rem; }
.programs {
    align-self: center;
    width: min(100%, 46rem);
    padding: 1rem clamp(1rem, 2vw, 1.4rem);
    border: 1px solid #ffffff60;
    border-radius: 1rem;
    background: #002a52e6;
    box-shadow: 0 8px 24px #001f4245;
}
.programs h3 { margin-bottom: .4rem; color: #deedff; font-size: .75rem; letter-spacing: .12em; text-transform: uppercase; }
.program-names { overflow: hidden; font-size: clamp(1.125rem, 1.45vw, 1.5rem); font-weight: 600; line-height: 1.35; }
.program-dots { display: flex; justify-content: center; margin-top: .65rem; }
.program-dots button {
    display: grid;
    place-items: center;
    width: 24px;
    height: 18px;
    padding: 0;
    border: 0;
    border-radius: 50%;
    background: transparent;
}
.program-dots button::before { width: 5px; height: 5px; border-radius: 50%; background: #ffffff80; content: ""; }
.program-dots button:hover::before { background: var(--white); }
.program-dots button[aria-current=true]::before { background: #f5b800; }
.program-dots button:focus-visible { outline-color: var(--white); }
@media (min-width: 1024px) {
    .portal[data-layout=campus] { --login-width: 0%; }
    .portal[data-layout=login] { --login-width: 100%; }
    [data-layout=campus] .panel { display: none; }
    [data-layout=login] .hero { visibility: hidden; opacity: 0; overflow: clip; }
    [data-layout=login] .campus-photo { opacity: 0; }
    [data-layout=login] .waves { display: none; }
    [data-layout=login] .panel { padding: 4.5rem 1.5rem 2.5rem; }
}
@media (min-width: 760px) and (max-width: 1023px) {
    .portal { --login-width: 52%; }
    .hero { padding-inline: 1.5rem; }
    .panel { padding-inline: 1.25rem; }
    .layout-picker { display: none; }
}
@media (max-width: 759px) {
    .portal { display: block; background: var(--surface); }
    .hero { position: relative; isolation: isolate; padding: 4.25rem 1.1rem 2.35rem; }
    .campus-photo { inset: 0; }
    .waves, .layout-picker, .programs { display: none; }
    .panel { padding: 2rem 1.25rem; }
    .control input { padding-left: 2.55rem; }
}
@media (prefers-reduced-motion: no-preference) {
    .portal { transition: grid-template-columns 350ms ease; }
    .hero, .panel { transition: opacity 180ms ease; }
    .campus-photo { transition: right 350ms ease, opacity 180ms ease; }
    .waves { transition: width 350ms ease; }
    .submit { transition: background-color 180ms ease; }
    .program-names p:not([hidden]) { animation: program-rise 420ms ease-out both; }
    @keyframes program-rise { from { transform: translateY(100%); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
}
</style>
</head>
<body>
<!-- Inline icons keep the controls independent of an icon library. -->
<svg xmlns="http://www.w3.org/2000/svg" style="display:none" aria-hidden="true">
    <symbol id="user-icon" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/></symbol>
    <symbol id="lock-icon" viewBox="0 0 24 24"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></symbol>
    <symbol id="eye-icon" viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></symbol>
    <symbol id="signin-icon" viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6"/></symbol>
</svg>
<main class="portal">
    <details class="page-controls">
        <summary aria-label="Portal navigation">
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </summary>
        <div class="page-control-links">
            <a class="back" href="{{ route('home') }}">← Back to Website</a>
            <div class="layout-picker" role="group" aria-label="Page layout">
                <button type="button" data-view="campus" aria-pressed="false">Campus</button>
                <button type="button" data-view="split" aria-pressed="true">Split view</button>
                <button type="button" data-view="login" aria-pressed="false">Sign in</button>
            </div>
        </div>
    </details>
    <section id="campus-panel" class="hero" aria-label="Bago City College campus">
        <div class="campus-photo" aria-hidden="true"></div>
        <div class="brand">
            <img src="{{ asset('storage/bcc_logo.png') }}" alt="" width="112" height="112">
            <div><b>BAGO CITY COLLEGE</b><small>Bago City, Negros Occidental</small></div>
        </div>
        <section class="programs" aria-labelledby="program-heading">
            @php
                $programNames = [
                    'Bachelor of Science in Information System',
                    'Bachelor of Elementary Education',
                    'Bachelor of Science in Criminology',
                    'Bachelor of Arts',
                    'Bachelor of Science in Office Administration',
                ];
            @endphp
            <div class="program-copy">
                <h3 id="program-heading">OUR PROGRAMS</h3>
                <div class="program-names">
                    @foreach ($programNames as $programName)
                        <p @unless ($loop->first) hidden @endunless>{{ $programName }}</p>
                    @endforeach
                </div>
            </div>
            <div class="program-dots" role="group" aria-label="Choose a program" hidden>
                @foreach ($programNames as $programName)
                    <button type="button" aria-label="{{ $programName }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>
                @endforeach
            </div>
        </section>
    </section>
    <svg class="waves" aria-hidden="true" viewBox="0 0 1440 200" preserveAspectRatio="none">
        <path fill="var(--navy-light)" d="M0 20C260 204 465 208 725 165S1110 182 1440 0V200H0Z"/>
        <path fill="#FFFFFF" d="M0 45C260 210 465 218 725 175S1110 190 1440 24V200H0Z"/>
        <path fill="var(--navy)" d="M0 58C260 214 465 230 725 184S1110 196 1440 41V200H0Z"/>
        <path fill="var(--navy-dark)" d="M0 90C260 215 470 245 745 193S1130 207 1440 66V200H0Z"/>
    </svg>
    <section class="panel" aria-labelledby="login-heading">
        <div class="card">
            <h2 id="login-heading" class="form-heading">Sign in</h2>
            <p class="form-intro">Use your username or Technopal user code and password.</p>
            @if (session('error'))
                <p class="error" role="alert">{{ session('error') }}</p>
            @endif
            @if (session('success') || session('status'))
                <p role="status">{{ session('success') ?: session('status') }}</p>
            @endif
            <form method="post" action="{{ route('login.post') }}">
                @csrf
                <div class="field">
                    <label for="login">Username / User Code</label>
                    <div class="control">
                        <svg class="icon" aria-hidden="true"><use href="#user-icon"/></svg>
                        <input id="login" name="login" autocomplete="username" placeholder="Enter your username or user code" required maxlength="255" value="{{ old('login') ?: old('email') }}"
                            @if ($errors->has('login') || $errors->has('email')) aria-invalid="true" aria-describedby="login-error" @endif>
                    </div>
                    @if ($errors->has('login') || $errors->has('email'))
                        <p class="error" role="alert" id="login-error">{{ $errors->first('login') ?: ($errors->first('email') === 'The provided credentials do not match our records.' ? 'Incorrect user code or password' : $errors->first('email')) }}</p>
                    @endif
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <div class="control">
                        <svg class="icon" aria-hidden="true"><use href="#lock-icon"/></svg>
                        <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Enter your password"
                            @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                        <button class="toggle" type="button" aria-label="Show password" aria-controls="password">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><use href="#eye-icon"/><path id="slash" d="m3 3 18 18" visibility="hidden"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="error" role="alert" id="password-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="options"><label class="remember"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Remember me</label>
                    <a href="mailto:registrar@bagocitycollege.edu.ph?subject=Password%20reset%20request">Forgot password?</a>
                </div>
                <button class="submit" type="submit"><span>Sign in</span><svg class="icon" aria-hidden="true"><use href="#signin-icon"/></svg></button>
            </form>
            <p class="contact">Don't have an account? <a href="mailto:registrar@bagocitycollege.edu.ph">Contact the Registrar</a></p>
        </div>
    </section>
</main>
<script>
const layoutPicker = document.querySelector('.layout-picker');
const layoutButtons = layoutPicker.querySelectorAll('button');
const navigation = layoutPicker.closest('details');
const navigationToggle = navigation.querySelector('summary');
function closeNavigation() {
    navigation.open = false;
    navigationToggle.focus();
}

navigation.addEventListener('keydown', event => {
    if (event.key === 'Escape' && navigation.open) {
        closeNavigation();
    }
});
layoutButtons.forEach(button => {
    button.addEventListener('click', () => {
        layoutPicker.closest('.portal').dataset.layout = button.dataset.view;
        layoutButtons.forEach(option => option.setAttribute('aria-pressed', String(option === button)));
        closeNavigation();
    });
});
const programs = document.querySelectorAll('.program-names p');
const programDots = document.querySelector('.program-dots');
if (programs.length > 1) {
    programDots.hidden = false;
    const card = programDots.closest('.programs');
    const dots = programDots.querySelectorAll('button');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let currentProgram = 0;
    function showProgram(index) {
        programs[currentProgram].hidden = true;
        dots[currentProgram].setAttribute('aria-current', 'false');
        currentProgram = index;
        programs[currentProgram].hidden = false;
        dots[currentProgram].setAttribute('aria-current', 'true');
    }
    dots.forEach((button, index) => {
        button.addEventListener('click', () => showProgram(index));
    });
    window.setInterval(() => {
        if (!document.hidden && card.offsetWidth && !reducedMotion.matches && !card.matches(':hover, :focus-within')) {
            showProgram((currentProgram + 1) % programs.length);
        }
    }, 4000);
}
const password = document.getElementById('password');
const toggle = document.querySelector('.toggle');
toggle.addEventListener('click', () => {
    const visible = password.type === 'password';
    password.type = visible ? 'text' : 'password';
    toggle.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
    document.getElementById('slash').setAttribute('visibility', visible ? 'visible' : 'hidden');
});
const submit = document.querySelector('.submit');
function setLoading(busy) {
    submit.disabled = busy;
    submit.setAttribute('aria-busy', String(busy));
    submit.querySelector('span').textContent = busy ? 'Signing in…' : 'Sign in';
}
document.querySelector('form').addEventListener('submit', () => setLoading(true));
window.addEventListener('pageshow', () => setLoading(false));
</script>
</body>
</html>
