@props (['active'=>false])

<a class='{{ $active? " text-yellow-500" : "dark:text-white hover:underline " }}'
 aria-current="{{ $active ? 'true' : 'false' }}" 
 {{ $attributes }}
 >{{ $slot }}</a> 