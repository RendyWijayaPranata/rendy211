<x-guest-layout>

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

                    <!-- Kanan: Form Register -->
                    <div class="col-6 d-flex flex-column justify-content-center px-5 bg-light">
                        <div class="mb-4 text-center">
                            <h3 class="fw-bold text-primary mb-1" style="letter-spacing:1px;">Register</h3>
                            <p class="text-muted mb-0">Daftar untuk mulai menggunakan aplikasi</p>
                        </div>
                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="form-group mb-3">
                                <x-input-label for="name" :value="__('Name')" class="fw-semibold" />
                                <x-text-input id="name" class="form-control rounded-3"
                                              type="text" name="name" :value="old('name')"
                                              required autofocus autocomplete="name" />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>
                            <div class="form-group mb-3">
                                <x-input-label for="email" :value="__('Email')" class="fw-semibold" />
                                <x-text-input id="email" class="form-control rounded-3"
                                              type="email" name="email" :value="old('email')"
                                              required autocomplete="username" />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>
                            <div class="form-group mb-3">
                                <x-input-label for="password" :value="__('Password')" class="fw-semibold" />
                                <x-text-input id="password" class="form-control rounded-3"
                                              type="password" name="password" required
                                              autocomplete="new-password" />
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>
                            <div class="form-group mb-4">
                                <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="fw-semibold" />
                                <x-text-input id="password_confirmation" class="form-control rounded-3"
                                              type="password" name="password_confirmation" required
                                              autocomplete="new-password" />
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                            </div>
                            <div class="d-flex flex-col align-items-center">
                                
                                <x-primary-button class="btn btn-primary px-4 fw-bold rounded-3">
                                    {{ __('Register') }}
                                </x-primary-button>
                                <a class="small text-primary fw-semibold" href="{{ route('login') }}">
                                    {{ __('Sudah punya akun?') }}
                                </a>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
        <!-- End Register Section -->

        <!-- Footer -->
        <footer class="bg-white text-center py-2 shadow-sm mt-auto">
            <small class="text-muted"> {{ date('Y') }} menyala tugas ku</small>
        </footer>

    </div>
</x-guest-layout>
