{{-- resources/views/components/form-error.blade.php --}}
@props(['name'])

@error($name)
    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
@enderror
