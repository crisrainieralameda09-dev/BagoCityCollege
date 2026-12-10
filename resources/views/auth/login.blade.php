<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sign In | Bago City College</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700&display=swap">
<style>
:root {
    --navy:#0B2A6F; --royal:#1E4FB8; --gold:#F5B800; --white:#FFFFFF;
    --surface:#F5F8FF; --text:#0F1B3D; --muted:#5B6B8C; --border:#D5DEF0;
    --error:#a82332; --ring:rgba(30,79,184,.35);
}
* { box-sizing:border-box; }
[hidden] { display:none !important; }
body { margin:0; background:var(--surface); color:var(--text); font:400 16px/1.5 Inter,Arial,sans-serif; }
button,input { font:inherit; }
button { cursor:pointer; }
a { color:var(--royal); font-weight:600; }
:focus-visible { outline:3px solid var(--ring); outline-offset:2px; }
.hero :focus-visible { outline-color:white; }
.portal { position:relative; min-height:100vh; min-height:100svh; display:grid; grid-template-columns:55% 45%; }
.hero {
    position:relative; color:white; display:flex; flex-direction:column; align-items:center;
    justify-content:center; padding:6rem 2rem 12rem;
    /* Replace login-entrance.jpg with the official building photograph. */
    background:linear-gradient(145deg,rgba(11,42,111,.85),rgba(30,79,184,.85)),url("{{ asset('login-entrance.jpg') }}") center 65% / cover;
}
.back { position:absolute; z-index:2; right:1.5rem; top:1.5rem; color:var(--navy); text-decoration:none; border:1px solid #bfd6ef; padding:.6rem 1rem; border-radius:2rem; background:white; font-size:.875rem; }
.brand { text-align:center; }
h1,h2,h3 { margin:0; font-family:Poppins,Arial,sans-serif; }
h1 { font-size:56px; font-weight:700; line-height:1.03; letter-spacing:.015em; }
h1 span { display:block; color:var(--gold); }
.tagline { text-transform:uppercase; letter-spacing:.22em; font-size:.83rem; font-weight:600; }
.programs { position:absolute; bottom:2.5rem; width:min(78%,32rem); border-radius:16px; padding:1rem 1.3rem; border:1px solid #fff3; background:#ffffff16; backdrop-filter:blur(12px); }
.programs h3 { font-size:.875rem; color:var(--gold); }
.program-row,.arrows,.options,.remember { display:flex; align-items:center; }
.program-row,.options { justify-content:space-between; gap:.7rem; }
.program-row p { margin:.5rem 0; }
.arrows button { background:transparent; color:white; border:none; width:40px; height:44px; font-size:1.5rem; }
.panel { display:grid; place-items:center; padding:3rem clamp(2rem,5vw,6rem); }
.card { width:100%; max-width:28rem; animation:appear 300ms ease-out both; }
@keyframes appear { from { opacity:0; transform:translateY(8px); } to { opacity:1; transform:translateY(0); } }
h2 { font-size:28px; font-weight:600; }
.subtitle { margin:.35rem 0 2rem; color:var(--muted); }
.field { margin-top:1.1rem; }
.field label { display:block; font-size:14px; font-weight:600; margin-bottom:7px; }
.control { position:relative; }
.icon { width:20px; height:20px; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; vertical-align:middle; }
.control > .icon { position:absolute; top:16px; left:15px; color:var(--muted); pointer-events:none; }
.control input { width:100%; height:52px; padding:0 3rem; border:1px solid var(--border); border-radius:12px; color:var(--text); background:white; }
.control input::placeholder { color:var(--muted); }
.control input:focus { outline:3px solid var(--ring); outline-offset:0; border-color:var(--royal); }
.control input[aria-invalid=true] { border-color:var(--error); }
.toggle { position:absolute; right:3px; top:3px; height:46px; width:46px; border:none; background:transparent; color:var(--muted); }
.options { margin:.65rem 0 1rem; font-size:.875rem; flex-wrap:wrap; }
.remember { min-height:44px; gap:.5rem; cursor:pointer; }
.remember input { width:17px; height:17px; margin:0; accent-color:var(--royal); }
.submit { width:100%; height:52px; border:0; border-radius:12px; background:linear-gradient(105deg,var(--navy),var(--royal)); color:white; font-weight:600; display:flex; justify-content:center; align-items:center; gap:.6rem; }
.submit:hover:enabled { transform:translateY(-1px); }
.submit:disabled { cursor:wait; }
.submit[aria-busy=true] .icon { display:none; }
.submit[aria-busy=true]::before { content:""; width:16px; height:16px; border:2px solid #ffffff70; border-top-color:white; border-radius:50%; animation:spin .8s linear infinite; }
@keyframes spin { to { transform:rotate(360deg); } }
.contact { margin:1.5rem 0 0; text-align:center; font-size:.875rem; }
.error { color:var(--error); font-size:.875rem; margin:.4rem 0 0; }
@media(max-width:1023px) {
    .portal { display:block; }
    .hero { height:160px; padding:2.4rem 1rem 1rem; }
    .brand { display:flex; align-items:center; gap:.85rem; text-align:left; }
    h1 { font-size:27px; }
    .back { right:1rem; top:.55rem; padding:.35rem .8rem; font-size:.8rem; }
    .programs,.tagline { display:none; }
    .panel { padding:1.3rem 1rem; }
    .card { background:white; border-radius:20px; padding:clamp(1.2rem,5vw,2rem); box-shadow:0 6px 24px #0b2a6f0c; }
}
@media(prefers-reduced-motion:reduce) { .card,.submit[aria-busy=true]::before { animation:none; } .submit:hover:enabled { transform:none; } }
:root { --navy:#002B5B; --royal:#0056B3; --gold:#FFC107; --text:#102A43; --muted:#64748B; }
.portal { grid-template-columns:60% 40%; overflow:hidden; }
.hero { isolation:isolate; justify-content:flex-end; gap:clamp(1rem,3vh,2rem); padding:6rem 7% 5rem; background:var(--navy); }
h1 { margin-top:.75rem; font-size:clamp(3rem,4.4vw,5rem); font-weight:700; }
.tagline { color:white; font-weight:600; }
@media (min-width:1024px) {
    .hero { container-type:inline-size; }
    /* The entrance lettering is centered at x=775 in the 1365px-wide photo. */
    .hero::before {
        content:""; position:absolute; inset:0; z-index:-1;
        background-image:linear-gradient(180deg,#002b5b59,#002147b8),url("{{ asset('login-entrance.jpg') }}");
        background-size:cover,max(116cqw,177.735svh) auto;
        background-position:center,calc(50% - max(7.86cqw,12.05svh)) center;
        background-repeat:no-repeat;
    }
    .programs { margin-bottom:clamp(1.5rem,6vh,4rem); }
}
.programs { position:relative; bottom:auto; width:min(100%,38rem); border-radius:1.4rem; }
.programs h3 { color:white; }
.programs h3 i { color:var(--gold); margin-right:.4rem; }
.features { display:flex; gap:1rem; color:white; z-index:1; }
.features span { display:flex; align-items:center; gap:.65rem; font-size:.9rem; line-height:1.2; }
.features span + span { border-left:1px solid white; padding-left:1rem; }
.features i { font-size:1.5rem; }
.waves { position:absolute; bottom:0; left:0; width:100%; height:8vh; pointer-events:none; }
.panel { position:relative; padding-block:5rem; background:linear-gradient(125deg,#EAF3FF,white 40%,#f4f9ff); padding-inline:clamp(2rem,4vw,5rem); }
.card { max-width:36rem; }
.seal { display:block; width:clamp(5.5rem,14vh,9rem); aspect-ratio:1; object-fit:contain; margin:0 auto; }
h2,.subtitle,footer { text-align:center; }
h2 { color:var(--navy); font-size:clamp(2rem,2.55vw,3rem); margin-top:.75rem; }
.subtitle { display:flex; align-items:center; gap:1rem; color:#004C99; font-size:1.15rem; }
.subtitle::before,.subtitle::after { content:""; flex:1; height:1px; background:#bfd6ef; }
.control input { background:linear-gradient(110deg,white,#EAF3FF); }
footer { padding-top:1.1rem; border-top:1px solid #bfd6ef; margin-top:1.2rem; color:var(--muted); font-size:.85rem; }
@media(max-width:1023px) {
    .hero { height:auto; padding:0; position:static; }
    .hero .brand,.features,.waves { display:none; }
    .back { color:var(--navy); border-color:#bfd6ef; background:white; z-index:1; }
    .panel { margin:0; border-radius:0; min-height:100svh; padding:5rem 1rem 2rem; }
}
.program-names { overflow:hidden; }
@media (prefers-reduced-motion:no-preference) {
    .program-names p:not([hidden]) { animation:program-rise 420ms ease-out both; }
    @keyframes program-rise { from { transform:translateY(100%); opacity:0; } to { transform:translateY(0); opacity:1; } }
}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<!-- Inline icons keep the controls independent of an icon library. -->
<svg xmlns="http://www.w3.org/2000/svg" style="display:none" aria-hidden="true">
    <symbol id="user-icon" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/></symbol>
    <symbol id="lock-icon" viewBox="0 0 24 24"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></symbol>
    <symbol id="eye-icon" viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></symbol>
    <symbol id="signin-icon" viewBox="0 0 24 24"><path d="M14 3h6v18h-6M3 12h12m-5-5 5 5-5 5"/></symbol>
</svg>
<main class="portal">
    <a class="back" href="{{ route('home') }}">← Back to Website</a>
    <section class="hero" aria-label="Bago City College campus">
        <section class="programs" aria-labelledby="program-heading">
            <h3 id="program-heading"><i class="fas fa-graduation-cap"></i> OUR PROGRAMS</h3>
            <div class="program-row">
                <div class="program-names">
                    <p>Bachelor of Science in Information System</p>
                    <p hidden>Bachelor of Elementary Education</p>
                    <p hidden>Bachelor of Science in Criminology</p>
                    <p hidden>Bachelor of Arts</p>
                    <p hidden>Bachelor of Science in Office Administration</p>
                </div>
                <div class="arrows" hidden><button type="button" aria-label="Previous program">‹</button><button type="button" aria-label="Next program">›</button></div>
            </div>
        </section>
        <div class="features"><span><i class="fas fa-book-open"></i> Quality<br>Education</span><span><i class="fas fa-trophy"></i> Student<br>Support</span><span><i class="fas fa-users"></i> A Strong<br>Community</span></div>
        <svg class="waves" aria-hidden="true" viewBox="0 0 1000 100" preserveAspectRatio="none"><path fill="#0056B3" d="M0 0Q370 160 720 76T1000 46V100H0Z"/><path fill="#EAF3FF" d="M0 22Q400 155 730 80T1000 50V100H0Z"/><path fill="#004C99" d="M0 46Q390 166 730 94T1000 52V100H0Z"/></svg>
    </section>
    <section class="panel" aria-labelledby="welcome">
        <div class="card">
            <img class="seal" src="{{ asset('storage/bcc_logo.png') }}" alt="">
            <h2 id="welcome">Bago City College</h2>
            <p class="subtitle">Sign in to your account</p>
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
                        <input id="login" name="login" autocomplete="username" placeholder="e.g. 2023110829" required maxlength="255" value="{{ old('login') ?: old('email') }}"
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
                <div class="options"><label class="remember"><input type="checkbox" name="remember" @checked(old('remember'))> Remember me</label>
                    <a href="mailto:registrar@bagocitycollege.edu.ph?subject=Password%20reset%20request">Forgot password?</a>
                </div>
                <button class="submit" type="submit"><svg class="icon" aria-hidden="true"><use href="#signin-icon"/></svg><span>Sign In</span></button>
            </form>
            <p class="contact">Don't have an account? <a href="mailto:registrar@bagocitycollege.edu.ph">Contact the Registrar</a></p>
            <footer><i class="fas fa-shield-halved"></i> Sign in with your Technopal user code and password.</footer>
        </div>
    </section>
</main>
<script>
const programs = Array.from(document.querySelectorAll('.program-row p'));
const arrows = document.querySelector('.arrows');
let current = 0;
if (programs.length > 1) {
    arrows.hidden = false;
    const card = arrows.closest('.programs');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    function changeProgram(step) {
        programs[current].hidden = true;
        current = (current + step + programs.length) % programs.length;
        programs[current].hidden = false;
    }
    arrows.querySelectorAll('button').forEach((button, index) => {
        button.addEventListener('click', () => changeProgram(index ? 1 : -1));
    });
    window.setInterval(() => {
        if (!document.hidden && card.offsetWidth && !reducedMotion.matches && !card.matches(':hover, :focus-within')) {
            changeProgram(1);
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
    submit.querySelector('span').textContent = busy ? 'Signing in…' : 'Sign In';
}
document.querySelector('form').addEventListener('submit', () => setLoading(true));
window.addEventListener('pageshow', () => setLoading(false));
</script>
</body>
</html>
