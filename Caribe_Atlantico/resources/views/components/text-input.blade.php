@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-300 bg-white text-slate-800 placeholder-slate-400 dark:border-slate-700 dark:bg-slate-900 dark:text-white dark:placeholder-slate-500 focus:border-caribe-blueAtlantic focus:ring-2 focus:ring-caribe-blueAtlantic/20 rounded-xl shadow-sm transition text-sm']) }}>
