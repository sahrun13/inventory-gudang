{{-- resources/views/components/input-label.blade.php --}}
@props(['for' => '', 'required' => false])

<label @if($for) for="{{ $for }}" @endif class="block text-sm font-medium text-slate-700">
    {{ $slot }}
    @if($required)
        <span class="text-red-500 ml-0.5">*</span>
    @endif
</label>
