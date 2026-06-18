<!DOCTYPE html>
<html lang="id" class="dark h-full"> <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun - WARDA PlayStation</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0f172a] text-white h-full flex items-center justify-center"> 
  <section class="w-full">
    <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto md:h-screen lg:py-0">
        
        <a href="<?= base_url('/') ?>" class="flex items-center mb-6 text-2xl font-bold text-white tracking-wide transition-transform hover:scale-105">
            <img class="w-10 h-10 mr-3 drop-shadow-md" src="<?= base_url('img/6.png'); ?>" alt="logo">
            <div class="flex flex-col">
                <span class="text-2xl font-extrabold font-sans leading-tight">WARDA</span>
                <span class="text-[11px] font-bold tracking-widest text-indigo-400 -mt-1">PLAYSTATION</span>
            </div>    
        </a>

        <div class="w-full bg-[#1e293b] rounded-2xl shadow-2xl border border-gray-700 sm:max-w-md xl:p-0">
            <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                <h1 class="text-xl font-bold leading-tight tracking-tight text-white md:text-2xl text-center">
                    Buat Akun Anda
                </h1>
                
                <?php if (session()->getFlashdata('success')) : ?>
                  <div class="p-4 mb-4 text-sm text-green-400 rounded-lg bg-green-900/30 border border-green-800" role="alert">
                      <span class="font-medium">Berhasil!</span> <?= session()->getFlashdata('success') ?>
                  </div>
                <?php endif; ?>

                <?php if(isset($validation)):?>
                  <div class="bg-red-900/30 border border-red-800 text-red-400 px-4 py-3 rounded-lg relative text-sm" role="alert">
                      <strong class="font-bold">Periksa Input Anda:</strong>
                      <span class="block sm:inline mt-1"><?= $validation->listErrors() ?></span>
                  </div>
                <?php endif;?>

                <form class="space-y-4 md:space-y-5" action="<?= base_url('regist_usr/process') ?>" method="post">
                  <?= csrf_field() ?>

                  <div>
                      <label for="username" class="block mb-2 text-sm font-semibold text-gray-300">Username</label>
                      <input type="text" name="username" id="username" class="bg-[#0f172a] border border-gray-600 text-white sm:text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-3 transition-colors placeholder-gray-500" placeholder="Masukan Username Anda" required="">
                  </div>

                  <div>
                      <label for="email" class="block mb-2 text-sm font-semibold text-gray-300">Email</label>
                      <input type="email" name="email" id="email" class="bg-[#0f172a] border border-gray-600 text-white sm:text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-3 transition-colors placeholder-gray-500" placeholder="name@gmail.com" required="">
                  </div>

                  <div>
                      <label for="password" class="block mb-2 text-sm font-semibold text-gray-300">Password</label>
                      <input type="password" name="password" id="password" placeholder="Masukan Password Anda" class="bg-[#0f172a] border border-gray-600 text-white sm:text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-3 transition-colors placeholder-gray-500" required="">
                  </div>

                  <div>
                      <label for="confpassword" class="block mb-2 text-sm font-semibold text-gray-300">Konfirmasi Password</label>
                      <input type="password" name="confpassword" id="confpassword" placeholder="Masukan Ulang Password Anda" class="bg-[#0f172a] border border-gray-600 text-white sm:text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block w-full p-3 transition-colors placeholder-gray-500" required="">
                  </div>

                  <div class="flex items-start">
                      <div class="flex items-center h-5">
                        <input id="terms" aria-describedby="terms" type="checkbox" class="w-4 h-4 border border-gray-600 rounded bg-[#0f172a] focus:ring-3 focus:ring-indigo-500 focus:ring-offset-gray-800 accent-indigo-500" required="">
                      </div>
                      <div class="ml-3 text-sm">
                        <label for="terms" class="font-medium text-gray-400">Saya menerima <a class="font-bold text-indigo-400 hover:underline" href="#">Syarat dan Ketentuan</a></label>
                      </div>
                  </div>
                  
                  <button type="submit" class="w-full text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:outline-none focus:ring-indigo-800 font-bold rounded-xl text-sm px-5 py-3.5 text-center transition-all shadow-[0_0_15px_rgba(79,70,229,0.3)] hover:shadow-[0_0_25px_rgba(79,70,229,0.5)]">
                      Daftar Akun
                  </button>
                  
                  <p class="text-sm font-medium text-center text-gray-400">
                      Sudah punya akun? <a href="<?= base_url('login') ?>" class="font-bold text-indigo-400 hover:underline">Masuk di sini!</a>
                  </p>
                </form>
            </div>
        </div>
    </div>
  </section>
</body>
</html>