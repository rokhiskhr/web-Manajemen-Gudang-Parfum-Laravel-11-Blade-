<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gudang Parfum</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#FBE4D8] flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-xl shadow-xl w-96 border border-[#DFB6B2]">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-[#522B2B]">Gudang Parfum</h2>
            <p class="text-[#522B2B] opacity-70 text-sm">Silahkan login ke akun Anda</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-[#522B2B] text-sm font-bold mb-2" for="username">
                    Username / Email
                </label>
                <input name="username" id="username" type="text" value="{{ old('username') }}" 
                    class="shadow-sm appearance-none border border-[#DFB6B2] rounded-lg w-full py-2 px-3 text-[#522B2B] leading-tight focus:outline-none focus:ring-2 focus:ring-[#12B124] focus:border-transparent" 
                    placeholder="gudang@gmail.com" required autofocus>
            </div>
            <div class="mb-6">
                <label class="block text-[#522B2B] text-sm font-bold mb-2" for="password">
                    Password
                </label>
                <input name="password" id="password" type="password" 
                    class="shadow-sm appearance-none border border-[#DFB6B2] rounded-lg w-full py-2 px-3 text-[#522B2B] leading-tight focus:outline-none focus:ring-2 focus:ring-[#12B124] focus:border-transparent" 
                    placeholder="********" required>
            </div>
            <div class="flex items-center justify-between">
                <button type="submit" 
                    class="bg-[#12B124] hover:bg-[#522B2B] text-white font-bold py-2 px-4 rounded-lg focus:outline-none focus:shadow-outline w-full transition duration-300 transform hover:scale-[1.02]">
                    Masuk
                </button>
            </div>
        </form>
        
        <div class="mt-8 pt-4 border-t border-[#DFB6B2] text-center">
            <p class="text-xs text-[#522B2B] opacity-60 uppercase font-semibold mb-2">Akun Default:</p>
            <div class="text-left text-xs text-[#522B2B] space-y-1 bg-[#FBE4D8] p-3 rounded-lg border border-[#DFB6B2]">
                <p><strong>Admin:</strong> abshadmin@gmail.com</p>
                <p><strong>Gudang:</strong> gudang@gmail.com</p>
                <p><strong>Produksi:</strong> produksi@gmail.com</p>
                <p class="mt-1 font-bold text-[#12B124] text-center">Password: admin123</p>
            </div>
        </div>
    </div>
</body>
</html>