@php
    $passed2FA = session('2fa_passed');
@endphp

<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo dan link lain di sini -->
            </div>

            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <!-- Dropdown User -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            @if (!$passed2FA)
                                disabled
                                class="opacity-50 cursor-not-allowed"
                                title="Selesaikan 2FA dulu untuk akses ini"
                            @endif
                            class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300
                                focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out"
                        >
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ml-1">
                                <svg class="fill-current h-4 w-4" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 011.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @if ($passed2FA)
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                        this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        @else
                            <div class="px-4 py-2 text-gray-400 text-sm cursor-not-allowed select-none">
                                Selesaikan 2FA dulu untuk akses menu ini
                            </div>
                        @endif
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>
@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dropdownButton = document.querySelector('.dropdown-button');
            if (dropdownButton) {
                dropdownButton.addEventListener('click', function () {
                    if (this.disabled) {
                        alert('Selesaikan 2FA dulu untuk akses ini');
                    }
                });
            }
        });
    </script>