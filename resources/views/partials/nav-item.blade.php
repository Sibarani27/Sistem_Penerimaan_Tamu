<a href="{{ $url }}"
   class="group relative w-12 h-12 rounded-2xl flex items-center justify-center transition
          {{ $active ? 'bg-blue-50 text-blue-600' : 'text-slate-400 hover:bg-slate-50 hover:text-slate-700' }}">
    <x-icon :name="$icon" class="w-[22px] h-[22px]"/>
    @if ($active)
        <span class="absolute -bottom-0.5 w-1.5 h-1.5 rounded-full bg-blue-600"></span>
    @endif
    <span class="pointer-events-none absolute left-full ml-3 whitespace-nowrap rounded-lg bg-slate-800 text-white text-xs px-2.5 py-1.5 opacity-0 -translate-x-1 group-hover:opacity-100 group-hover:translate-x-0 transition">
        {{ $label }}
    </span>
</a>