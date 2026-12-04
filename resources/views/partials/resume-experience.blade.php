    <div class="card max-w-2xl">
        <h3 class="text-lg font-semibold text-slate-900">Lead Developer</h3>
        <p class="mt-1 text-sm text-slate-500">Greats Industries · ZB Innovation Hub · Harare, Zimbabwe</p>
        <p class="mt-4 text-sm leading-6 text-slate-600">
            Collaborating as Lead Developer on a project basis through the ZB Innovation Hub (Smile Factory),
            delivering multiple enterprise products across fintech, agri-tech, logistics, and government sectors.
        </p>
        <ul class="mt-4 list-disc space-y-2 pl-5 text-sm leading-6 text-slate-600 marker:text-brand">
            <li>Built <strong class="font-semibold text-slate-800">FreeTrader</strong> — an end-to-end agricultural marketplace connecting farmers and buyers across Africa</li>
            <li>Implemented warehouse, transport, and cold-chain management modules</li>
            <li>Created agri-financing tools for upfront farmer payments and buyer cycle management</li>
            <li>Designed KYC/verification and onboarding flows for all marketplace actor types</li>
            <li>Integrated ZB Smile &amp; Pay payment gateway with regional supply-demand analytics</li>
            <li>Designed and built <strong class="font-semibold text-slate-800">proDairy Cash Position</strong> — a treasury application consolidating balances across multiple corporate bank accounts</li>
            <li>Engineered a payment sequencing engine prioritising purchase-order payments against real-time available funds</li>
            <li>Delivered <strong class="font-semibold text-slate-800">ZB Bank QMS</strong> — a full queue-management system across web and mobile</li>
            <li>Built <strong class="font-semibold text-slate-800">proDairy Delivery</strong> — a logistics platform for trip-sheet planning, driver assignment, and proof-of-delivery capture</li>
            <li>Built the <strong class="font-semibold text-slate-800">ZB Bank × Ministry of Women Affairs Indaba Registration</strong> platform with real-time WebSocket dashboards and QR gate scanning</li>
        </ul>
        <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-100 pt-4">
            @foreach (['Laravel', 'Vue.js', 'Java / Spring Boot', 'Angular', 'MySQL', 'RESTful APIs', 'WebSockets'] as $tech)
                <span class="rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-medium text-slate-600">{{ $tech }}</span>
            @endforeach
        </div>
    </div>

    <div class="card mt-6 max-w-2xl">
        <h3 class="text-lg font-semibold text-slate-900">Software Developer</h3>
        <p class="mt-1 text-sm text-slate-500">Omnix</p>
        <p class="mt-4 text-sm leading-6 text-slate-600">
            Started as an industrial attaché after graduating, then retained as a full-time developer — progressing
            from IT support to building the Omni learning platform and other projects, assisted by my Senior Developer,
            Emmanuel Siziba.
        </p>
        <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-100 pt-4">
            @foreach (['Laravel', 'Vue.js', 'MySQL'] as $tech)
                <span class="rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-medium text-slate-600">{{ $tech }}</span>
            @endforeach
        </div>
    </div>
