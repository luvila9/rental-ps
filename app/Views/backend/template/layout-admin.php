<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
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

    <script src="<?= base_url('/js/lib/jquery-3.7.1.min.js'); ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body oncontextmenu="return false" class="min-h-screen bg-gray-50 dark:bg-gray-900">
    
    <?= $this->renderSection('navbar') ?>
    <?= $this->renderSection('sidebar') ?>
    <div class="p-4 sm:ml-64">
        <?= $this->renderSection('content') ?>
    </div>

    <?= $this->renderSection('footer') ?>
    <script src="<?= base_url('/js/main.js'); ?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
    <script src="<?= base_url('/js/lib/apexcharts.min.js'); ?>"></script>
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