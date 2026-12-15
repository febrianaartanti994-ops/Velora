<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Velora</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans">

    <div class="min-h-screen lg:h-screen flex flex-col lg:flex-row">

        <div class="w-full lg:w-2/5 min-h-[220px] lg:min-h-screen bg-velora-100 flex items-center justify-center border-r-2 border-black">
            <img
                src="{{ asset('images/velora_logo.png') }}"
                alt="Logo Velora Greenhouse"
                class="w-[450px] max-w-full"
            >
        </div>

        <div class="w-full lg:w-3/5 lg:h-screen bg-velora-50 flex items-center justify-center px-6 py-4">
            <div class="w-full max-w-md">

                <form method="POST" action="/register">
                    @csrf

                    <div class="grid grid-cols-2 gap-5 mb-3">
                        <div>
                            <label class="block mb-1 text-sm font-semibold">Nama Petani</label>
                            <input
                                type="text"
                                name="name"
                                placeholder="Budi"
                                class="w-full border border-gray-800 rounded-lg px-3 py-2 text-sm"
                            >
                        </div>

                        <div>
                            <label class="block mb-1 text-sm font-semibold">Username</label>
                            <input
                                type="text"
                                name="username"
                                placeholder="Budisipetani"
                                class="w-full border border-gray-800 rounded-lg px-3 py-2 text-sm"
                            >
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="block mb-1 text-sm font-semibold">Email</label>
                        <input
                            type="email"
                            name="email"
                            placeholder="Xxxx@gmail.com"
                            class="w-full border border-gray-800 rounded-lg px-3 py-2 text-sm"
                        >
                    </div>

                    <div class="mb-3">
                        <label class="block mb-1 text-sm font-semibold">Kata sandi</label>
                        <input
                            type="password"
                            name="password"
                            placeholder="********"
                            class="w-full border border-gray-800 rounded-lg px-3 py-2 text-sm"
                        >
                    </div>

                    <div class="mb-3">
                        <label class="block mb-1 text-sm font-semibold">Lokasi</label>
                        <input
                            type="text"
                            name="lokasi"
                            placeholder="Jombang"
                            class="w-full border border-gray-800 rounded-lg px-3 py-2 text-sm"
                        >
                    </div>

                    <div class="mb-10">
                        <label class="block mb-1 text-sm font-semibold">Tanaman</label>
                        <input
                            type="text"
                            name="tanaman"
                            placeholder="Tomat"
                            class="w-full border border-gray-800 rounded-lg px-3 py-2 text-sm"
                        >
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-velora-500 text-velora-50 text-lg py-2 font-semibold rounded-lg hover:bg-velora-700 hover:scale-95 transition duration-200"
                    >
                        Register
                    </button>

                </form>

                <p class="text-center mt-4 text-sm">
                    Sudah punya akun?
                    <a href="/masuk" class="underline font-medium">Masuk</a>
                </p>

            </div>
        </div>

    </div>

</body>
</html>
