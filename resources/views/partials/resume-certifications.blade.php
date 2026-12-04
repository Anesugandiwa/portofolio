<div class="grid max-w-2xl gap-6">
    @foreach ([
        ['Java / Spring Boot', 'Backend development certification'],
        ['CompTIA Cloud Security', 'Cloud security certification'],
        ['Angular', 'Frontend development certification'],
    ] as [$name, $desc])
        <div class="card">
            <div class="flex items-start justify-between gap-4">
                <h3 class="text-lg font-semibold text-slate-900">{{ $name }}</h3>
                <span class="flex-none rounded-full bg-brand-light px-3 py-1 text-xs font-semibold text-brand">IN PROGRESS</span>
            </div>
            <p class="mt-1 text-sm text-slate-500">{{ $desc }}</p>
        </div>
    @endforeach
</div>
