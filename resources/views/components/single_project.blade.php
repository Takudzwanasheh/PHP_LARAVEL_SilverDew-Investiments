<x-layout>

<div class=" flex flex-col md:flex-row my-5  mx-10 max-w-full bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
    <div class="flex-2">
        <a href="">
            <img class="p-4 rounded-t-lg w-96 md:w-full h-96" src="{{ $project->image}}" alt="" />
        </a>
    </div>
    <div class="p-5 flex-2">
        <a href="#">
            <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">{{ $project->name  }}</h5>
        </a>
        <p class="mb-3 font-normal text-gray-700 dark:text-gray-400">{{  $project->description  }}</p>
       
    </div>
</div>

<x-request-form />
</x-layout>