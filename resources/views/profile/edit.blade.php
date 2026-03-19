<x-app-layout>
    <div class="bg-gray-50 py-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-12 flex flex-col md:flex-row md:items-center justify-between">
                <div>
                    <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Edit Profile</h1>
                    <p class="mt-2 text-lg text-gray-600">Update your account settings and preferences.</p>
                </div>
                <div class="mt-4 md:mt-0 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-full bg-white px-6 py-3 text-sm font-bold text-gray-900 shadow-sm border border-gray-200 hover:bg-gray-50 hover:border-gray-300 transition-all">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Back to Dashboard
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex w-full sm:w-auto items-center justify-center rounded-full bg-red-50 text-red-600 px-6 py-3 text-sm font-bold shadow-sm border border-red-100 hover:bg-red-100 hover:border-red-200 transition-all">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Sign Out
                        </button>
                    </form>
                </div>
            </div>

            <div class="space-y-8">
                <div class="bg-white p-8 md:p-12 shadow-xl rounded-[2rem] border border-gray-100">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="bg-white p-8 md:p-12 shadow-xl rounded-[2rem] border border-gray-100">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="bg-white p-8 md:p-12 shadow-xl rounded-[2rem] border border-red-50 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-red-50 rounded-bl-full -mr-8 -mt-8 opacity-50"></div>
                    <div class="max-w-xl relative py-2">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
