@props(['nomError'])
@error($nomError)
    <p class="text-sm italic mt-1 text-red-500">*** {{ $message }}</p>
@enderror