<div class="glass-card rounded-[20px] p-5 transition-all">
    <div class="flex items-center justify-between mb-3">
        <span class="text-xs font-semibold text-content-secondary">{{ $label }}</span>
        <span class="w-9 h-9 rounded-xl liquid-btn-glass border-brand-primary/30 flex items-center justify-center"><i data-lucide="{{ $icon }}" class="w-4 h-4 text-brand-primary"></i></span>
    </div>
    <p class="text-2xl font-extrabold text-white tabular-nums tracking-tight">{{ $value }}</p>
    @isset($hint)<p class="text-[11px] text-content-muted mt-1">{{ $hint }}</p>@endisset
</div>
