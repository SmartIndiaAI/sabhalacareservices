@extends('components.layouts.app')

@section('title', 'Vendor Login')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-20 bg-gray-50">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900">Vendor Portal</h1>
            <p class="text-gray-600 mt-2">Sign in to view your assigned orders and contacts.</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('vendor.login.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full border border-gray-300 rounded-xl p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
            </div>
            <div>
                <div class="flex justify-between items-center mb-2">
                    <label class="block text-sm font-bold text-gray-700">Password</label>
                    <a href="{{ route('vendor.password.request') }}" class="text-sm font-semibold text-primary hover:text-primary-dark">Forgot password?</a>
                </div>
                <input type="password" name="password" required class="w-full border border-gray-300 rounded-xl p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
            </div>
            <label class="flex items-center text-sm text-gray-600">
                <input type="checkbox" name="remember" class="mr-2 rounded text-primary focus:ring-primary">
                Remember me
            </label>

            <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-black py-4 rounded-xl shadow-lg transition-colors uppercase tracking-widest text-sm">
                Login
            </button>

            <p class="text-sm text-gray-600 text-center pt-2">
                New vendor?
                <a href="{{ route('vendor.register') }}" class="font-bold text-primary hover:text-primary-dark">Create an account</a>
            </p>
        </form>
    </div>
</div>
@endsection

