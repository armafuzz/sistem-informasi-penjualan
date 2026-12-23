
@props(['label', 'value'])

<div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">

    <p class="text-sm font-medium text-slate-500">
        {{ $label }}
    </p>

    <h3 class="mt-3 break-words text-2xl font-bold text-slate-800">
        {{ $value }}
    </h3>

    <div class="mt-4 h-1 w-12 rounded-full bg-blue-600"></div>

</div>
