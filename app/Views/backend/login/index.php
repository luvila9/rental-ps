<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Your App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .h-full {
            height: 100vh;
        }
    </style>
</head>
<body class="h-full flex items-center justify-center">
    <div class="relative w-full max-w-sm mx-auto p-8 bg-gray-800 border border-gray-700 rounded-xl shadow-2xl">
        
        <a href="/" class="absolute top-4 right-4 text-gray-400 hover:text-white transition duration-150 ease-in-out">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </a>
        
        <div>
            <img src="<?= base_url('img/6.png'); ?>" alt="Your Company" class="mx-auto h-12 w-auto" />
            <h2 class="mt-8 text-center text-3xl font-extrabold tracking-tight text-white">
                Masuk ke Akun Anda
            </h2>
        </div>

        <div class="mt-6">
            <?php if(session()->getFlashdata('success')):?>
                <div class="bg-green-600 text-white text-sm font-medium px-4 py-3 rounded-lg mb-4" role="alert">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif;?>

            <?php if(session()->getFlashdata('error')):?>
                <div class="bg-red-600 text-white text-sm font-medium px-4 py-3 rounded-lg mb-4" role="alert">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif;?>
        </div>

        <form action="<?= base_url('login/process') ?>" method="POST" class="mt-6 space-y-6">
            
            <?= csrf_field() ?>
            
            <div>
                <label for="username" class="block text-sm font-medium text-gray-200">Username</label>
                <div class="mt-1">
                    <input 
                        id="username" 
                        type="text" 
                        name="username" 
                        required 
                        placeholder="Masukan Username Anda"
                        class="block w-full rounded-lg border-0 py-2.5 px-4 bg-gray-700 text-white shadow-sm ring-1 ring-inset ring-gray-600 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6" 
                    />
                </div>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-200">Password</label>
                <div class="mt-1">
                    <input 
                        id="password" 
                        type="password" 
                        name="password" 
                        required 
                        placeholder="Masukan Password Anda"
                        class="block w-full rounded-lg border-0 py-2.5 px-4 bg-gray-700 text-white shadow-sm ring-1 ring-inset ring-gray-600 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-500 sm:text-sm sm:leading-6" 
                    />
                </div>
            </div>

            <div>
                <button 
                    type="submit" 
                    class="flex w-full justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md transition duration-150 ease-in-out hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                >
                    Masuk
                </button>
            </div>
        </form>

        <p class="mt-8 text-center text-sm text-gray-400">
            Belum punya akun?
            <a href="<?= base_url('register') ?>" class="font-semibold text-indigo-400 hover:text-indigo-300 transition duration-150 ease-in-out">
                Daftar Member
            </a>
        </p>
    </div>
</body>
</html>