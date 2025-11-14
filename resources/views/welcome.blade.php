<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Silver-Dew Investiments</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>
    <div class="flex-col gap-20 ">

        <div class="relative">
            <x-home />
        </div>

        <div class="absolute top-4/4 mt-4 w-full">
            <div class="flex mb-4 justify-between">

                <div class="flex-1 ml-10 ">
                    <span class="text-yellow-500 dark:text-white text-xl">Build Your Dream
                    </span>
                    <h2 class="text-3xl font-bold ">Quality Services</h2>
                </div>

                <div class="flex-col mr-5">
                    <a href="/services"
                        class="inline-flex items-center px-4 gap-4 py-2 text-sm font-medium text-gray-900 bg-transparent border border-gray-900 rounded-e-lg hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                        View All
                        <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M1 5h12m0 0L9 1m4 4L9 9" />
                        </svg>
                    </a>
                </div>
            </div>

            <x-all_projects :projects="$projects->slice(0, 3)" />
            <x-clients-section />
            <x-request-form />
            <x-footer />
        </div>
    </div>

</body>

</html>