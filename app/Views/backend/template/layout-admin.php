<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - WARDA PlayStation</title>
    <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>" type="image/x-icon">
    <link rel="stylesheet" href="<?= base_url('/css/output.css?v=' . time()); ?>">
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {"50":"#eff6ff","100":"#dbeafe","200":"#bfdbfe","300":"#93c5fd","400":"#60a5fa","500":"#3b82f6","600":"#2563eb","700":"#1d4ed8","800":"#1e40af","900":"#1e3a8a","950":"#172554"}
                    }
                }
            }
        }
    </script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body oncontextmenu="return false" class="min-h-screen bg-gray-50 dark:bg-gray-900">
    
    <nav class="fixed top-0 z-50 w-full bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700">
      <div class="px-3 py-3 lg:px-5 lg:pl-3">
        <div class="flex items-center justify-between">
          <div class="flex items-center justify-start rtl:justify-end">
            <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar" type="button" class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600">
                <span class="sr-only">Buka sidebar</span>
                <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                   <path clip-rule="evenodd" fill-rule="evenodd" d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z"></path>
                </svg>
            </button>
            <a href="/" class="flex ms-2 md:me-24 items-center gap-3">
              <img src="<?= base_url('img/6.png') ?>" class="h-10" alt="WARDA Logo" />
              <div class="flex flex-col hidden sm:flex">
                  <span class="text-xl font-bold font-sans whitespace-nowrap dark:text-white leading-tight">WARDA</span>
                  <span class="text-[10px] font-bold tracking-widest whitespace-nowrap text-indigo-500">PLAYSTATION</span>
              </div>
            </a>
          </div>
          <div class="flex items-center">
              <div class="flex items-center ms-3 gap-3">
                <div class="text-sm font-medium text-gray-900 dark:text-white hidden sm:block">
                    Halo, <span class="text-indigo-500 font-bold"><?= session()->get('name') ?? 'Admin' ?></span>
                </div>
                <div class="w-8 h-8 rounded-full bg-indigo-500 text-white flex items-center justify-center font-bold text-sm">
                    <?= strtoupper(substr(session()->get('name') ?? 'A', 0, 1)) ?>
                </div>
              </div>
          </div>
        </div>
      </div>
    </nav>

    <?= $this->renderSection('sidebar') ?>
    
    <div class="p-4 sm:ml-64 pt-20">
        <?= $this->renderSection('content') ?>
    </div>

    <?= $this->renderSection('footer') ?>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    
    <script src="<?= base_url('/js/main.js'); ?>"></script>
    <?= $this->renderSection('scripts') ?>
    <script src="https://kit.fontawesome.com/a76276d75b.js" crossorigin="anonymous"></script>
    
    <script>
        document.addEventListener("DOMContentLoaded", function() { 
            const btnLogout = document.getElementById('btn-logout');
            if(btnLogout) {
                btnLogout.addEventListener('click', function(e) {
                    e.preventDefault();
                    const href = this.getAttribute('href');
                    Swal.fire({
                        title: 'Yakin ingin keluar?',
                        text: "Sesi Anda akan segera diakhiri.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, Keluar!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.location.href = href;
                        }
                    })
                });
            }
        });
    </script>
</body>
</html>