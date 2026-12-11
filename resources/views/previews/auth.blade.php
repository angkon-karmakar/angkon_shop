@extends('layouts.app')

@section('title', 'Account Preview — ' . config('app.name'))

@section('content')
    <div class="container" style="padding-bottom:2rem;">
    <div class="notice">
        <strong>Phase 2 UI Preview:</strong> Login, registration, session security, and email password reset will be wired to Laravel's native Auth controllers in Phase 2.
    </div>

    <div class="panel" style="max-width:460px; margin:0 auto;">
        <div style="display:flex; gap:0.5rem; margin-bottom:1.25rem;">
            <button type="button" class="btn btn-primary btn-sm" data-auth-tab="login">Login</button>
            <button type="button" class="btn btn-outline btn-sm" data-auth-tab="register">Register</button>
            <button type="button" class="btn btn-outline btn-sm" data-auth-tab="reset">Reset Password</button>
        </div>

        <form id="tab-login" onsubmit="event.preventDefault(); alert('Phase 2 will wire real Laravel Auth login here.');">
            <h2 style="margin-top:0;">Sign In</h2>
            <div class="field" style="margin-bottom:0.9rem;">
                <label for="login-email">Email</label>
                <input id="login-email" type="email" class="input" placeholder="you@example.com">
            </div>
            <div class="field" style="margin-bottom:1.1rem;">
                <label for="login-password">Password</label>
                <input id="login-password" type="password" class="input" placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Sign In (Preview)</button>
        </form>

        <form id="tab-register" style="display:none;" onsubmit="event.preventDefault(); alert('Phase 2 will wire real registration into the MySQL users table.');">
            <h2 style="margin-top:0;">Create Account</h2>
            <div class="field" style="margin-bottom:0.9rem;">
                <label for="reg-name">Full Name</label>
                <input id="reg-name" type="text" class="input" placeholder="Angkon">
            </div>
            <div class="field" style="margin-bottom:0.9rem;">
                <label for="reg-email">Email</label>
                <input id="reg-email" type="email" class="input" placeholder="you@example.com">
            </div>
            <div class="field" style="margin-bottom:1.1rem;">
                <label for="reg-password">Password</label>
                <input id="reg-password" type="password" class="input" placeholder="Minimum 8 characters">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Register (Preview)</button>
        </form>

        <form id="tab-reset" style="display:none;" onsubmit="event.preventDefault(); alert('Phase 2 will send password reset tokens using password_reset_tokens.');">
            <h2 style="margin-top:0;">Reset Password</h2>
            <div class="field" style="margin-bottom:1.1rem;">
                <label for="reset-email">Account Email</label>
                <input id="reset-email" type="email" class="input" placeholder="you@example.com">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Send Reset Link (Preview)</button>
        </form>
    </div>
    </div>

    <script>
        (() => {
            const buttons = document.querySelectorAll('[data-auth-tab]');
            const panels = {
                login: document.getElementById('tab-login'),
                register: document.getElementById('tab-register'),
                reset: document.getElementById('tab-reset'),
            };

            buttons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const target = btn.dataset.authTab;
                    Object.entries(panels).forEach(([key, el]) => {
                        el.style.display = key === target ? 'block' : 'none';
                    });
                    buttons.forEach((b) => {
                        b.className = b === btn ? 'btn btn-primary btn-sm' : 'btn btn-outline btn-sm';
                    });
                });
            });
        })();
    </script>
@endsection
