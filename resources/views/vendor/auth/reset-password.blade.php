@extends('components.layouts.app')

@section('title', 'Reset Password - Vendor')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-20 bg-gray-50">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900">Reset Password</h1>
            <p class="text-gray-600 mt-2">Enter your new secure password below.</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('vendor.password.store') }}" class="space-y-4">
            @csrf
            
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus class="bg-gray-50 w-full border border-gray-300 rounded-xl p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">New Password</label>
                <input type="password" name="password" required class="w-full border border-gray-300 rounded-xl p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Confirm New Password</label>
                <input type="password" name="password_confirmation" required class="w-full border border-gray-300 rounded-xl p-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary">
            </div>

            <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-black py-4 rounded-xl shadow-lg transition-colors uppercase tracking-widest text-sm mt-4">
                Reset Password
            </button>
        </form>
    </div>
</div>
@endsection
