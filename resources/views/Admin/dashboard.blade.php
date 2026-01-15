<x-landing-layout :title="'Admin – Studio Nexa'">
    <section class="max-w-6xl mx-auto px-4 py-10 space-y-8">
        <h1 class="text-2xl font-bold mb-4">Admin Dashboard</h1>

        <div class="grid md:grid-cols-2 gap-6">
            <div class="p-4 rounded-2xl bg-slate-900/70 border border-slate-800">
                <h2 class="font-semibold mb-2 text-sm">Incoming / Recent Projects</h2>
                <ul class="space-y-2 text-xs">
                    @forelse($pendingProjects as $project)
                        <li class="flex justify-between border-b border-slate-800/60 pb-1">
                            <span>{{ $project->title ?? 'Untitled Project' }}</span>
                            <span class="text-slate-400">{{ $project->status ?? 'draft' }}</span>
                        </li>
                    @empty
                        <li class="text-slate-500">Belum ada project masuk.</li>
                    @endforelse
                </ul>
            </div>

            <div class="p-4 rounded-2xl bg-slate-900/70 border border-slate-800">
                <h2 class="font-semibold mb-2 text-sm">Paket Studio Nexa</h2>
                <ul class="space-y-2 text-xs">
                    @foreach($packages as $package)
                        <li class="flex justify-between border-b border-slate-800/60 pb-1">
                            <span>{{ $package->name }}</span>
                            <span class="text-slate-400">Rp {{ number_format($package->price_monthly,0,',','.') }}/bln</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>
</x-landing-layout>
