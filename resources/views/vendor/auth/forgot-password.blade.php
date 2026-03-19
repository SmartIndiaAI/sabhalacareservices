@extends('components.layouts.app')

@section('title', 'Forgot Password - Vendor')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-20 bg-gray-50">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900">Forgot Password</h1>
            <p class="text-gray-600 mt-2">Enter your email address and we will send you a password reset link.</p>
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

        <form method="POST" action="{{ route('vendor.password.email') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="your@email.com" class="w-full border border-gray-300 rounded-xl p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
            </div>

            <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-black py-4 rounded-xl shadow-lg transition-colors uppercase tracking-widest text-sm">
                Email Password Reset Link
            </button>
            
            <p class="text-sm text-gray-600 text-center pt-2">
                Remembered your password?
                <a href="{{ route('vendor.login') }}" class="font-bold text-primary hover:text-primary-dark">Back to login</a>
            </p>
        </form>
    </div>
</div>
@endsection
