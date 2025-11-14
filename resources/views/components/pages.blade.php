<div class="ml-10 mt-4 flex flex-col md:flex-row justify-between items-start gap-10">
    <ul class="flex flex-col md:flex-row gap-4 items-start md:items-center font-medium mt-0 space-y-2 md:space-y-0 md:space-x-8 rtl:space-x-reverse text-lg">
        <li>
            <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
        </li>
        <li>
            <x-nav-link href="/services" :active="request()->is('services')">Services</x-nav-link>
        </li>
        <li>
            <x-nav-link href='/projects' :active="request()->is('projects')">Projects</x-nav-link>
        </li>
        <li>
            <x-nav-link href='/team' :active="request()->is('team')">Team</x-nav-link>
        </li>
        <li>
            <x-nav-link href='/about' :active="request()->is('about')">Why us</x-nav-link>
        </li>
    </ul>
    <div class="hidden md:block">
        <a href="{{ route('request_form') }}"
           class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">GET A QUOTE</a>
    </div>
</div>