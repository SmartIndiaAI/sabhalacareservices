@extends('components.layouts.app')

@section('title', 'Login')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-20 bg-gray-50">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900">Welcome back</h1>
            <p class="text-gray-600 mt-2">Sign in to view your profile and order history.</p>
        </div>

        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       class="w-full border border-gray-300 rounded-xl p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary" />
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       class="w-full border border-gray-300 rounded-xl p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary" />
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center text-sm text-gray-600">
                    <input id="remember_me" type="checkbox" class="mr-2 rounded text-primary focus:ring-primary" name="remember">
                    Remember me
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm font-bold text-primary hover:text-primary-dark" href="{{ route('password.request') }}">
                        Forgot password?
                    </a>
                @endif
            </div>

            <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-black py-4 rounded-xl shadow-lg transition-colors uppercase tracking-widest text-sm">
                Login
            </button>

            <p class="text-sm text-gray-600 text-center pt-2">
                New here?
                <a href="{{ route('register') }}" class="font-bold text-primary hover:text-primary-dark">Create an account</a>
            </p>

            <p class="text-xs text-gray-500 text-center">
                Vendor login is separate:
                <a href="{{ route('vendor.login') }}" class="font-semibold text-gray-700 hover:text-primary">Vendor Portal</a>
            </p>
        </form>
    </div>
</div>
@endsection
