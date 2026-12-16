<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Desa Singajaya</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="m-0 min-h-screen bg-[#f3f6f2] font-[Segoe_UI,Arial,sans-serif] text-[#252c28] antialiased">
    <main class="grid min-h-screen place-items-center p-6">
        <section class="w-full max-w-[420px] rounded-xl border border-[#e4eae5] bg-white p-9 shadow-[0_16px_50px_rgba(40,69,51,0.10)]">
            <a class="inline-flex items-center gap-2.5" href="{{ route('login') }}">
                <span class="grid h-[42px] w-[42px] shrink-0 place-items-center rounded-full bg-[#4c8a58] text-[13px] font-bold text-white">DS</span>
                <span>
                    <strong class="block text-[#315a3b]">Desa Singajaya</strong>
                    <small class="mt-0.5 block text-[#849087]">Portal Administrasi</small>
                </span>
            </a>

            <h1 class="mb-1.5 mt-7 text-[28px] text-[#26352b]">Masuk ke akun</h1>
            <p class="mb-[22px] mt-0 text-[#788278]">Gunakan akun yang terdaftar untuk melanjutkan.</p>

            @if ($errors->any())
                <div class="mb-[18px] rounded-md border border-[#eccbc4] bg-[#fff2ef] px-3.5 py-3 text-[13px] text-[#a84d40]">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="grid gap-2.5">
                @csrf
                <label class="text-[13px] font-semibold text-[#47544b]" for="email">Email</label>
                <input class="mb-1 h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

                <label class="text-[13px] font-semibold text-[#47544b]" for="password">Password</label>
                <input class="mb-1 h-11 w-full rounded-md border border-[#dbe3dc] bg-white px-3 text-[#26352b] focus:border-[#4c8a58] focus:outline-none focus:ring-2 focus:ring-[#4c8a58]/20" id="password" type="password" name="password" required>

                <label class="my-1 flex items-center gap-2">
                    <input class="m-0 h-4 w-4" type="checkbox" name="remember" value="1">
                    Ingat saya
                </label>

                <button type="submit" class="inline-flex min-h-[42px] cursor-pointer items-center justify-center rounded-md border-0 bg-[#4c8a58] px-4 text-[13px] font-semibold text-white hover:bg-[#397244]">Masuk</button>
            </form>

            <a class="mt-[18px] block text-center text-[13px] text-[#4c8a58] hover:text-[#315a3b]" href="{{ url('/') }}">Kembali ke website desa</a>
        </section>
    </main>
</body>
</html>
