@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-300 bg-white text-slate-900 placeholder:text-slate-400 text-sm rounded-md shadow-xs focus:border-civic-600 focus:ring-civic-600/20 focus:ring-2 disabled:bg-slate-100 disabled:text-slate-500 transition duration-150']) }}>
