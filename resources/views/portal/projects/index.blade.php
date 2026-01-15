<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            {{ __('Project Studio Nexa Kamu') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-slate-900 border border-slate-800 shadow-sm sm:rounded-3xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-sm font-semibold text-slate-100">Portal Project</p>
                        <p class="text-xs text-slate-400">
                            Di sini kamu bisa pantau semua project yang berjalan di Studio Nexa.
                        </p>
                    </div>
                    <a href="{{ route('projects.create') }}"
                       class="inline-flex items-center px-4 py-2 rounded-full bg-indigo-500 text-xs font-semibold">
                        + Buat project baru
                    </a>
                </div>

                @if(session('status'))
                    <div class="mb-4 text-xs text-emerald-300 bg-emerald-900/30 border border-emerald-700 rounded-xl px-3 py-2">
                        {{ session('status') }}
                    </div>
                @endif

                @if($projects->isEmpty())
                    <p class="text-xs text-slate-500">
                        Belum ada project. Yuk mulai dengan klik tombol <span class="font-semibold">"Buat project baru"</span>.
                    </p>
                @else
                    <div class="space-y-3 text-sm">
                        @foreach($projects as $project)
                            <a href="{{ route('projects.show', $project) }}"
                               class="flex items-center justify-between px-4 py-3 rounded-2xl bg-slate-800/70 hover:bg-slate-800 border border-slate-700">
                                <div>
                                    <p class="font-semibold text-slate-100">{{ $project->title }}</p>
                                    <p class="text-[11px] text-slate-400">
                                        Status: <span class="uppercase">{{ $project->status }}</span>
                                        @if($project->package)
                                            · Paket {{ $project->package->name }}
                                        @endif
                                    </p>
                                </div>
                                <div class="text-right text-[11px] text-slate-400">
                                    @if($project->deadline)
                                        Deadline: {{ $project->deadline->format('d M Y') }}<br>
                                    @endif
                                    <span>Dibuat: {{ $project->created_at->format('d M Y') }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
