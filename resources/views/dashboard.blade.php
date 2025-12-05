<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                    <div class="p-6 text-gray-900">
                        {{-- Sapaan Personal --}}
                        <h3 class="text-lg font-bold">Halo, {{ Auth::user()->name }}! 👋</h3>
    
                        {{-- Menampilkan Jumlah Proyek --}}
                        <p class="mt-2">
                            Saat ini kamu memiliki 
                            <span class="text-3xl font-bold text-blue-600">{{ $total }}</span> 
                            proyek dalam portofolio.
                        </p>
    
                        <div class="mt-4">
                            <a href="{{ route('proyek.create') }}" class="text-sm text-blue-500 hover:underline">
                                + Tambah Proyek Baru
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
