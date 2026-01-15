<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            {{ __('Buat Project Baru') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-900 border border-slate-800 sm:rounded-3xl p-6">
                <form method="POST" action="{{ route('projects.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-semibold text-slate-200 mb-1">
                            Judul Project
                        </label>
                        <input type="text" name="title" value="{{ old('title') }}"
                               class="w-full rounded-xl bg-slate-800 border-slate-700 text-sm text-slate-100"
                               required>
                        @error('title')
                            <p class="text-[11px] text-red-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-200 mb-1">
                            Paket (opsional)
                        </label>
                        <select name="package_id"
                                class="w-full rounded-xl bg-slate-800 border-slate-700 text-sm text-slate-100">
                            <option value="">Tanpa paket</option>
                            @foreach($packages as $package)
                                <option value="{{ $package->id }}" @selected(old('package_id') == $package->id)>
                                    {{ $package->name }} — Rp {{ number_format($package->price_monthly, 0, ',', '.') }}/bln
                                </option>
                            @endforeach
                        </select>
                        @error('package_id')
                            <p class="text-[11px] text-red-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-200 mb-1">
                            Deadline (opsional)
                        </label>
                        <input type="date" name="deadline" value="{{ old('deadline') }}"
                               class="w-full rounded-xl bg-slate-800 border-slate-700 text-sm text-slate-100">
                        @error('deadline')
                            <p class="text-[11px] text-red-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-200 mb-1">
                            Brief singkat
                        </label>
                        <textarea name="brief" rows="4"
                                  class="w-full rounded-xl bg-slate-800 border-slate-700 text-sm text-slate-100"
                                  placeholder="Ceritakan kebutuhan konten/brand kamu di sini...">{{ old('brief') }}</textarea>
                        @error('brief')
                            <p class="text-[11px] text-red-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-4">
                        <a href="{{ route('projects.index') }}"
                           class="text-xs px-4 py-2 rounded-full border border-slate-600 text-slate-300">
                            Batal
                        </a>
                        <button type="submit"
                                class="text-xs px-5 py-2 rounded-full bg-indigo-500 hover:bg-indigo-400 text-white font-semibold">
                            Simpan project
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
    