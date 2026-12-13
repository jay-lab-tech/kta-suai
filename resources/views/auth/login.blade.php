<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portal - MY.PUK</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #e0f2fe 0%, #dbeafe 45%, #eff6ff 100%);
        }
        .glass-box {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 15px 35px 0 rgba(30, 64, 175, 0.08);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md glass-box rounded-3xl p-6 sm:p-8">
        
        <div class="text-center mb-6">
            <div class="w-12 h-12 bg-gradient-to-tr from-blue-700 to-blue-500 rounded-2xl flex items-center justify-center text-white mx-auto mb-3 shadow-md shadow-blue-700/20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">MY<span class="text-blue-600">.PUK</span></h1>
            <p class="text-xs text-slate-500 mt-0.5">PT. Subang Autocomp Indonesia</p>
        </div>

        <!-- Switch Tab -->
        <div class="grid grid-cols-2 p-1 bg-slate-200/60 rounded-2xl mb-6 text-xs font-bold text-center">
            <button type="button" onclick="switchTab('member')" id="tab-member" class="py-2.5 rounded-xl bg-white text-blue-700 shadow-xs transition">
                Portal Karyawan
            </button>
            <button type="button" onclick="switchTab('admin')" id="tab-admin" class="py-2.5 rounded-xl text-slate-500 hover:text-slate-800 transition">
                Admin Pengurus
            </button>
        </div>

        <!-- Form Karyawan -->
        <div id="form-member">
            @if ($errors->has('member_error'))
                <div class="mb-4 p-3 bg-rose-50 border-l-4 border-rose-500 text-rose-700 text-xs rounded-xl font-medium">
                    {{ $errors->first('member_error') }}
                </div>
            @endif

            <form action="{{ route('login.member') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">NIK Pegawai</label>
                    <input type="text" name="nik" value="{{ old('nik') }}" placeholder="Masukkan NIK Anda" required class="w-full px-3.5 py-2.5 bg-white/80 border border-slate-200 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Tanggal Lahir (Verifikasi)</label>
                    <input type="date" name="tanggal_lahir" required class="w-full px-3.5 py-2.5 bg-white/80 border border-slate-200 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-blue-700 to-blue-500 hover:from-blue-800 hover:to-blue-600 text-white font-bold py-3 rounded-2xl text-xs shadow-md shadow-blue-700/20 transition duration-200">
                    login 
                </button>
            </form>
        </div>

        <!-- Form Admin -->
        <div id="form-admin" class="hidden">
            @if ($errors->has('admin_error'))
                <div class="mb-4 p-3 bg-rose-50 border-l-4 border-rose-500 text-rose-700 text-xs rounded-xl font-medium">
                    {{ $errors->first('admin_error') }}
                </div>
            @endif

            <form action="{{ route('login.action') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Email Administrator</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@suai.com" required class="w-full px-3.5 py-2.5 bg-white/80 border border-slate-200 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Password</label>
                    <input type="password" name="password" placeholder="••••••••" required class="w-full px-3.5 py-2.5 bg-white/80 border border-slate-200 rounded-2xl text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>

                <button type="submit" class="w-full bg-blue-900 hover:bg-slate-900 text-white font-bold py-3 rounded-2xl text-xs shadow-md transition duration-200">
                    Masuk Dashboard Admin
                </button>
            </form>
        </div>

    </div>

    <script>
        function switchTab(type) {
            const memberForm = document.getElementById('form-member');
            const adminForm = document.getElementById('form-admin');
            const tabMember = document.getElementById('tab-member');
            const tabAdmin = document.getElementById('tab-admin');

            if (type === 'member') {
                memberForm.classList.remove('hidden');
                adminForm.classList.add('hidden');
                tabMember.className = "py-2.5 rounded-xl bg-white text-blue-700 shadow-xs transition";
                tabAdmin.className = "py-2.5 rounded-xl text-slate-500 hover:text-slate-800 transition";
            } else {
                memberForm.classList.add('hidden');
                adminForm.classList.remove('hidden');
                tabAdmin.className = "py-2.5 rounded-xl bg-white text-blue-700 shadow-xs transition";
                tabMember.className = "py-2.5 rounded-xl text-slate-500 hover:text-slate-800 transition";
            }
        }

        @if ($errors->has('admin_error'))
            switchTab('admin');
        @endif
    </script>
</body>
</html>