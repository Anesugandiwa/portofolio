<div class="card max-w-2xl">
    <div class="flex items-start justify-between">
        <p class="text-sm text-slate-500">2023 — Present</p>
        <span class="rounded-full bg-brand-light px-3 py-1 text-xs font-semibold text-brand">CURRENT</span>
    </div>
    <h3 class="mt-3 text-lg font-semibold text-slate-900">PHP Developer</h3>
    <p class="mt-1 text-sm text-slate-500">Axtra</p>
    <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-100 pt-4">
        @foreach (['PHP', 'Spring Boot', 'Vue.js', 'Angular', 'Flutter'] as $tech)
            <span class="rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-medium text-slate-600">{{ $tech }}</span>
        @endforeach
    </div>
</div>
