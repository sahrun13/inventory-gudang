{{-- resources/views/components/nav-link.blade.php --}}
@props(['active' => false])

<a {{ $attributes }} class="{{ $active
    ? 'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium bg-indigo-600 text-white shadow-xs'
    : 'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition' }}">
    {{ $slot }}
</a>
