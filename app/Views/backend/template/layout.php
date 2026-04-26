<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="<?= base_url('/css/output.css?v=' . time()); ?>">
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    <script src="<?= base_url('/js/lib/jquery-3.7.1.min.js'); ?>"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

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
</head>

<body class="bg-gray-50 dark:bg-gray-900">
    <?= $this->renderSection('navbar') ?>
    <main class="w-full">
        <?= $this->renderSection('content') ?>
    </main>
    <?= $this->renderSection('footer') ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
</body>
</html>