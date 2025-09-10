<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <div class="bg-light min-vh-100 d-flex flex-column">

        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold text-primary" href="{{ url('/') }}">
                    MyApp
                </a>
            </div>
        </nav>
        <!-- End Navbar -->

        <!-- Register Section -->
        <div class=" d-flex flex-row align-items-center justify-content-center">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden"
                 style="max-width: 900px; width: 100%; min-height: 480px;">

                <div class="row g-0 h-100">

                    <!-- Kiri: Foto Full -->
                    <div class="col-6 p-0 d-flex align-items-center justify-content-center bg-white">
                        <x-application-logo  alt="Foto Full"
                             class="img-fluid w-100 h-100"
                             style="object-fit: cover; max-height:480px;"/>
                            
                    </div>
    
<div class="col-6 d-flex flex-column justify-content-center px-5 bg-light">
     <div class="mb-4 text-center">
                            <h3 class="fw-bold text-primary mb-1" style="letter-spacing:1px;">Login</h3>
                            <p class="text-muted mb-0">Login untuk mulai Kelola</p>
                        </div>
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
         
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex flex-col mt-4">
           <x-primary-button class="ms-3 block">
                {{ __('Log in') }}
            </x-primary-button>
             @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>
    </form>
    </div>
                </div>
            </div>
        </div>
</x-guest-layout>
