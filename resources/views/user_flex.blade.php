@extends('layouts.app')

@section('title', 'User')

@section('content')
    <div class="flex min-h-[calc(100vh-152px)] flex-col lg:flex-row">

        <div class="flex w-full flex-col items-center justify-center gap-4 bg-white p-8 lg:w-2/5">
            <div class="flex h-40 w-40 items-center justify-center rounded-full bg-velora-100">
                <svg class="h-24 w-24 text-velora-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4" />
                    <path stroke-linecap="round" d="M4 21c0-4 3.5-6 8-6s8 2 8 6" />
                </svg>
            </div>
            <p class="text-xl font-bold">Nama Petani</p>
        </div>

        <div class="flex w-full items-center justify-center bg-velora-600 p-8 lg:w-3/5">
            <div class="w-full max-w-md rounded-sm bg-white p-8">

                <h1 class="mb-4 text-2xl font-bold">Informasi Petani</h1>

                <form>
                    <div class="mb-3">
                        <label class="mb-1 block text-sm font-semibold">Nama Petani:</label>
                        <input type="text" name="farmer_name"
                            class="w-full rounded-md border border-gray-800 px-2 py-1 focus:outline-none focus:ring-2 focus:ring-velora-500">
                    </div>

                    <div class="mb-3">
                        <label class="mb-1 block text-sm font-semibold">Username:</label>
                        <input type="text" name="username"
                            class="w-full rounded-md border border-gray-800 px-2 py-1 focus:outline-none focus:ring-2 focus:ring-velora-500">
                    </div>

                    <div class="mb-3">
                        <label class="mb-1 block text-sm font-semibold">Email:</label>
                        <input type="email" name="email"
                            class="w-full rounded-md border border-gray-800 px-2 py-1 focus:outline-none focus:ring-2 focus:ring-velora-500">
                    </div>

                    <div class="mb-3">
                        <label class="mb-1 block text-sm font-semibold">Lokasi:</label>
                        <input type="text" name="location"
                            class="w-full rounded-md border border-gray-800 px-2 py-1 focus:outline-none focus:ring-2 focus:ring-velora-500">
                    </div>

                    <div class="mb-6">
                        <label class="mb-1 block text-sm font-semibold">Jenis Tanaman:</label>
                        <input type="text" name="plant_type"
                            class="w-full rounded-md border border-gray-800 px-2 py-1 focus:outline-none focus:ring-2 focus:ring-velora-500">
                    </div>

                    <div class="mx-auto w-4/5">
                        <button type="submit"
                            class="w-full rounded-sm bg-velora-500 py-1.5 text-sm font-semibold text-white hover:scale-95 transition duration-200 hover:bg-velora-700">
                            Simpan Perubahan
                        </button> </form>

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                        <button type="submit"
                            class="mt-2 w-full rounded-sm bg-velora-500 py-1.5 text-sm font-semibold text-white hover:scale-95 transition duration-200 hover:bg-velora-700">
                            Logout
                        </button>
                    </div>
                </form>

            </div>
        </div>

    </div>
@endsection
