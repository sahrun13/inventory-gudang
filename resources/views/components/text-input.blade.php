{{-- resources/views/components/text-input.blade.php --}}
@props(['hasError' => false])

<input {{ $attributes }} class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 shadow-2xs transition focus:outline-none focus:ring-2 {{ $hasError
    ? 'border-red-400 bg-red-50 focus:border-red-500 focus:ring-red-500/20'
    : 'border-slate-300 bg-white focus:border-indigo-500 focus:ring-indigo-500/20' }}">
