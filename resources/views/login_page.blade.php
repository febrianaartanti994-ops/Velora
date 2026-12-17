
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Velora</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="font-sans">

    <div class="min-h-screen flex flex-col lg:flex-row">

        <div class="w-full lg:w-2/5 min-h-[220px] lg:min-h-screen bg--velora-00 flex items-center justify-center border-r-2 bg-velora-200">

            <img
                src="{{ asset('images/velora_logo.png') }}"
                alt="Logo Velora Greenhouse"
                class="w-[450px]  max-w-full"
            >

        </div>

        <div class="w-full lg:w-3/5 min-h-[550px] lg:min-h-screen bg-velora-50 flex items-center justify-center px-6 py-12">

            <div class="w-full max-w-sm">

                <h1 class="text-2xl font-bold text-center mb-9">
                    Selamat datang di Velora
                </h1>

                @if ($errors->any())
                    <div class="mb-5 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl text-sm">
                            @foreach ($errors->all() as $error) {{ $error }}@endforeach
                    </div>
                @endif

                <form method="POST" action="/masuk">
                    @csrf

                    <div class="mb-4">
                        <label class="block mb-2 font-semibold">
                            Username atau email
                        </label>

                        <input
                            type="text"
                            name="login"
                            placeholder="Xxxxx@gmail.com"
                            class="w-full border-2 border-velora-200 bg-velora-50 rounded-xl px-6 py-3 focus:outline-none focus:ring-2 focus:ring-green-600"
                        >
                    </div>

                    <div class="mb-10">
                        <label class="block mb-2 font-semibold">
                            Kata sandi
                        </label>

                        <input
                            type="password"
                            name="password"
                            placeholder="********"
                            class="w-full border-2 border-velora-200 bg-velora-50 rounded-xl px-6 py-3 focus:outline-none focus:ring-2 focus:ring-green-600"
                        >
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-velora-200 text-velora-50 text-xl py-2 font-semibold rounded-xl hover:bg-velora-700 hover:scale-95 transition duration-200"
                    >
                        Login
                    </button>

                </form>

                <p class="text-center mt-4">
                    Belum punya akun?
                    <a href="/register" class="underline font-medium">
                        Daftar Sekarang
                    </a>
                </p>

            </div>

        </div>

    </div>

</body>
</html>
