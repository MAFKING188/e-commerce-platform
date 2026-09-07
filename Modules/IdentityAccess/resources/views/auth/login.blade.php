@section('title', 'Sign In | LUWI')

<x-app-layout>
<div class="auth-wrapper">
    <div class="auth-card auth-card--narrow">
        <h1 class="auth-title">Welcome Back</h1>
        <p class="auth-subtitle">Please enter your details to sign in.</p>

        <form method="POST" action="{{ url('/accessaccount') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-input" required autofocus>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" required>
            </div>

            <div class="form-footer">
                <label class="remember-me">
                    <input type="checkbox" name="remember"> Remember me
                </label>
                <a href="{{ route('forgot-password') }}" class="forgot-link">Forgot password?</a>
            </div>

            <button type="submit" class="auth-button">Sign In</button>
        </form>

        @include('identityaccess::partials.auth-google')

        <p class="switch-auth">
            Don't have an account? <a href="{{ route('join') }}">Join SmartShop</a>
        </p>
    </div>
</div>
</x-app-layout>
