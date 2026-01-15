<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            {{ $project->title }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-slate-900 border border-slate-800 sm:rounded-3xl p-6">
                @if(session('status'))
                    <div class="mb-4 text-xs text-emerald-300 bg-emerald-900/30 border border-emerald-700 rounded-xl px-3 py-2">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 mb-4">
                    <div>
                        <p class="text-sm font-semibold text-slate-100">
                            {{ $project->title }}
                        </p>
                        <p class="text-[11px] text-slate-400">
                            Status: <span class="uppercase">{{ $project->status }}</span>
                            @if($project->package)
                                · Paket {{ $project->package->name }}
                            @endif
                        </p>
                    </div>
                    <div class="text-[11px] text-slate-400 text-right">
                        <p>Dibuat: {{ $project->created_at->format('d M Y') }}</p>
                        @if($project->deadline)
                            <p>Deadline: {{ $project->deadline->format('d M Y') }}</p>
                        @endif
                    </div>
                </div>

                @if($project->brief)
                    <div class="mb-4">
                        <p class="text-xs font-semibold text-slate-200 mb-1">Brief</p>
                        <p class="text-xs text-slate-300 whitespace-pre-line">
                            {{ $project->brief }}
                        </p>
                    </div>
                @endif

                {{-- Upload File --}}
                <div class="mt-6 border-t border-slate-800 pt-4">
                    <p class="text-xs font-semibold text-slate-200 mb-2">
                        Upload file pendukung (asset / referensi / materi)
                    </p>

                    <form action="{{ route('projects.files.store', $project) }}"
                          method="POST"
                          enctype="multipart/form-data"
                          class="flex flex-col md:flex-row gap-3 items-start md:items-center">
                        @csrf
                        <input type="file" name="file"
                               class="text-xs text-slate-100 bg-slate-800 border border-slate-700 rounded-xl px-3 py-2">
                        <select name="type"
                                class="text-xs text-slate-100 bg-slate-800 border border-slate-700 rounded-xl px-3 py-2">
                            <option value="asset">Asset</option>
                            <option value="brief">Brief tambahan</option>
                            <option value="referensi">Referensi</option>
                        </select>
                        <button type="submit"
                                class="text-xs px-4 py-2 rounded-full bg-indigo-500 hover:bg-indigo-400 text-white font-semibold">
                            Upload
                        </button>
                    </form>

                    @error('file')
                        <p class="text-[11px] text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Files list --}}
                <div class="mt-6">
                    <p class="text-xs font-semibold text-slate-200 mb-2">File Project</p>

                    @if($project->files->isEmpty())
                        <p class="text-[11px] text-slate-500">
                            Belum ada file. Upload asset atau referensi untuk bantu proses kreatif.
                        </p>
                    @else
                        <div class="space-y-3 text-xs">
                            @foreach($filesByType as $type => $files)
                                <div class="bg-slate-800/60 rounded-2xl p-3">
                                    <p class="text-[11px] uppercase tracking-widest text-slate-400 mb-1">
                                        {{ $type ?: 'Lainnya' }}
                                    </p>
                                    <div class="space-y-1">
                                        @foreach($files as $file)
                                            <div class="flex justify-between items-center">
                                                <div class="flex items-center gap-2">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-400"></span>
                                                    <span>{{ $file->original_name }}</span>
                                                </div>
                                                <span class="text-[10px] text-slate-500">
                                                    {{ $file->created_at->format('d M Y H:i') }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
