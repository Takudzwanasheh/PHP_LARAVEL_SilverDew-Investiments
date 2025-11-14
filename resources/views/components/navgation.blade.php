<div>
    <nav class="text-white items-center">
        <div class="mt-4 flex flex-wrap justify-between items-center mx-auto max-w-screen-xl p-4">
            <div class="flex justify-between">
                <a href="https://flowbite.com" class="flex items-center space-x-3 rtl:space-x-reverse">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSsdBzRy_VUC24dBKDaN4vsrWq_yAn1oey8kw&s"
                        class="h-8" alt="Flowbite Logo" />
                    <span
                        class="self-center text-2xl md:text-xl font-semibold whitespace-nowrap dark:text-white">Silver-Dew
                        Investments</span>
                </a>
            </div>
            <span class="hidden md:block text-yellow-500 dark:text-white">Make a call +263 781044370</span>
            <div class="flex items-center space-x-6 rtl:space-x-reverse">
                <x-social-media-icons />

                <div class="">
                    <button id="menu-toggle" data-collapse-toggle="navbar-dropdown" type="button"
                        class="inline-flex items-center p-2 ms-3 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600"
                        aria-controls="navbar-dropdown" aria-expanded="false">
                        <span class="sr-only">Open main menu</span>
                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 17 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M1 1h15M1 7h15M1 13h15" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <hr class="h-px my-1 bg-gray-500 border-0 dark:bg-gray-400">

    <nav class="text-white">
        <div class="max-w-screen-xl px-4 py-3 mx-auto">
            <div id="pages-content" class="hidden md:block transition-transform duration-300 ">
                <x-pages />
            </div>
        </div>
    </nav>
    {{ $slot }}

</div>

<style>
    /* Custom styles for sliding in */
    .slide-in {
        transform: translateX(0);
    }

    .slide-out {
        transform: translateX(-100%);
    }
</style>

<script>
    const menuToggle = document.getElementById('menu-toggle');
    const pagesContent = document.getElementById('pages-content');

    menuToggle.addEventListener('click', () => {
        if (pagesContent.classList.contains('hidden')) {
            pagesContent.classList.remove('hidden', 'slide-out');
            void pagesContent.offsetWidth; // Trigger reflow
            pagesContent.classList.add('slide-in');
        } else {
            pagesContent.classList.remove('slide-in');
            pagesContent.classList.add('slide-out');
            pagesContent.addEventListener('transitionend', function () {
                pagesContent.classList.add('hidden');
                pagesContent.classList.remove('slide-out');
            }, { once: true });
        }
    });
</script>