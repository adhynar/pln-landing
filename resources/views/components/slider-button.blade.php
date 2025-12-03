@props(['mode' => 'next'])

{{-- Ada 2 mode: next dan prev --}}

<button class="cursor-pointer">
    @if ($mode == 'next')
        <svg class="w-15 rotate-180" {{ $attributes }} height="200px" width="200px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve" fill="#F6E72E"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path style="fill:;" d="M256,0C114.608,0,0,114.608,0,256c0,141.376,114.608,256,256,256s256-114.624,256-256 C512,114.608,397.392,0,256,0z"></path> <g style="opacity:0.2;"> <polygon points="255.824,415.328 113.664,271.248 255.824,127.168 392.24,127.168 249.84,271.248 392.24,415.328 "></polygon> </g> <polygon style="fill:#094676;" points="239.824,399.328 97.664,255.248 239.824,111.168 376.24,111.168 233.84,255.248 376.24,399.328 "></polygon></g></svg>
    @else
        <svg class="w-15" {{ $attributes }} height="200px" width="200px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve" fill="#F6E72E"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path style="fill:;" d="M256,0C114.608,0,0,114.608,0,256c0,141.376,114.608,256,256,256s256-114.624,256-256 C512,114.608,397.392,0,256,0z"></path> <g style="opacity:0.2;"> <polygon points="255.824,415.328 113.664,271.248 255.824,127.168 392.24,127.168 249.84,271.248 392.24,415.328 "></polygon> </g> <polygon style="fill:#094676;" points="239.824,399.328 97.664,255.248 239.824,111.168 376.24,111.168 233.84,255.248 376.24,399.328 "></polygon></g></svg>
    @endif
</button>