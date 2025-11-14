{{-- <div class=" flex ml-10 justify-center">
        <div class="flex justify-center gap-4 flex-wrap mt-10">

            <x-request-form/>
            @foreach ($requests as $request)

                <div class="flex flex-col h-62">

                    <a href="#"
                        class="block max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">

                        <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                            {{ Str()->words($request->Subject, 3)  }}</h5>
                        <p class="font-normal text-gray-700 dark:text-gray-400">{{Str()->words($request->Message, 15)  }}</p>

                        <div class="flex justify-between mt-10">
                            <p>{{ $request->FName }}</p>
                            <span class="text-blue-600">{{ $request->Email }}</span>
                        </div>
                        <button type="button"
                            class="mt-5 focus:outline-none text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">Reply</button>
                    </a>
                </div>
            @endforeach
        </div>
    </div> --}}
