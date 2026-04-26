<nav class="bg-transparent backdrop-blur-sm dark:bg-gray-900 dark:border-gray-700 fixed top-0 left-0 right-0 z-50">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
        <a href="/" class="flex items-center space-x-3 rtl:space-x-reverse">
            <img src="<?= base_url('img/6.png') ?>" class="h-16" alt="WARDA Logo" />
            <div class="flex flex-col">
                <span class="text-xl font-semibold font-sans whitespace-nowrap text-white">WARDA</span>
                <span class="text-sm font-semibold font-caveat whitespace-nowrap text-white">PLAYSTATION</span>
            </div>
        </a>
        <button data-collapse-toggle="navbar-dropdown" type="button" class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600" aria-controls="navbar-dropdown" aria-expanded="false">
            <span class="sr-only">Open main menu</span>
            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15" />
            </svg>
        </button>

        <div class="hidden w-full md:block md:w-auto" id="navbar-dropdown">
            <ul class="flex flex-col font-medium p-4 md:p-0 mt-4 md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 bg-gray-900 md:bg-transparent items-center">
                
                <li>
                    <a href="/" class="block py-2 px-3 text-white rounded-sm hover:bg-gray-700 hover:text-green-500 md:hover:bg-transparent md:hover:text-green-500 md:p-0" aria-current="page">BERANDA</a>
                </li>
                
                <li>
                    <button data-modal-target="modalLokasi" data-modal-toggle="modalLokasi" class="block py-2 px-3 text-white font-bold rounded-sm hover:bg-gray-700 hover:text-yellow-400 md:hover:bg-transparent md:hover:text-yellow-400 md:p-0 cursor-pointer">LOKASI CABANG</button>
                </li>
                
                <li>
                    <a href="/fitur-unggulan" class="block py-2 px-3 text-white rounded-sm hover:bg-gray-700 hover:text-red-500 md:hover:bg-transparent md:hover:text-red-500 md:p-0">FITUR UNGGULAN</a>
                </li>
                
                <li>
                    <a href="/harga" class="block py-2 px-3 text-white rounded-sm hover:bg-gray-700 hover:text-blue-500 md:hover:bg-transparent md:hover:text-blue-500 md:p-0">HARGA / SEWA</a>
                </li>
                
                <li>
                    <a href="/tentang-kami" class="block py-2 px-3 text-white rounded-sm hover:bg-gray-700 hover:text-pink-500 md:hover:bg-transparent md:hover:text-pink-500 md:p-0">TENTANG KAMI</a>
                </li>
            
            </ul>
        </div>
    </div>
</nav>