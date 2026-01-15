<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-100 leading-tight">
                Detail Project
            </h2>

            <div class="flex items-center gap-3">
                <form action="{{ route('projects.destroy', $project) }}"
          method="POST"
          onsubmit="return confirm('Yakin hapus project ini?')">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="text-sm rounded-lg bg-red-600 px-4 py-2 text-white hover:bg-red-500">
            Hapus Project
        </button>
    </form>
                <a href="{{ route('projects.index') }}"
                   class="text-sm text-slate-300 hover:text-white">
                    ← Kembali
                </a>    
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-950 border border-slate-800 sm:rounded-xl">
                <div class="p-6 text-slate-50 space-y-4">
                    <div>
                        <p class="text-xs text-slate-400">Judul</p>
                        <p class="text-lg font-semibold">{{ $project->title }}</p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Paket</p>
                        <p class="text-sm">{{ $project->package?->name ?? '-' }}</p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Status</p>
                        <p class="text-sm">{{ \Illuminate\Support\Str::headline($project->status) }}</p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Brief</p>
                        <p class="text-sm text-slate-200 whitespace-pre-line">
                            {{ $project->brief ?? '-' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
