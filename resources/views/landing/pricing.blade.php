<x-landing-layout>
    <div class="min-h-screen bg-slate-950 text-slate-50">
        <section class="max-w-5xl mx-auto px-4 pt-16 pb-10 text-center">
            <h1 class="text-3xl md:text-4xl font-extrabold mb-3">
                Pilih paket Studio Nexa<br>
                yang cocok buat perjalanan brand kamu.
            </h1>
            <p class="text-slate-400 max-w-2xl mx-auto">
                Semua paket fokus ke konten social media, dengan gaya visual modern dan relevan untuk Gen Z.
            </p>
        </section>

        <section class="max-w-5xl mx-auto px-4 pb-16 grid md:grid-cols-3 gap-6">
            @foreach($packages as $package)
                <div class="bg-slate-900 border border-slate-700 rounded-3xl p-6 flex flex-col">
                    <p class="text-xs uppercase tracking-widest text-indigo-300 mb-2">
                        {{ $package->name }}
                    </p>
                    <p class="text-sm text-left text-slate-300 mb-3">
                        {{ $package->short_description }}
                    </p>
                    <p class="text-left mb-4">
                        <span class="text-2xl font-extrabold">
                            Rp {{ number_format($package->price_monthly, 0, ',', '.') }}
                        </span>
                        <span class="text-xs text-slate-400"> / bulan</span>
                    </p>

                    @if($package->features)
                        <ul class="text-xs text-slate-300 space-y-2 mb-4 flex-1 text-left">
                            @foreach($package->features as $feature)
                                <li class="flex gap-2">
                                    <span class="mt-[3px] w-1.5 h-1.5 rounded-full bg-indigo-400"></span>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @auth
                        <a href="{{ route('projects.create', ['package_id' => $package->id]) }}"
                           class="mt-2 inline-flex justify-center px-4 py-2 rounded-full bg-indigo-500 hover:bg-indigo-400 text-xs font-semibold">
                            Mulai brief dengan paket ini
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="mt-2 inline-flex justify-center px-4 py-2 rounded-full border border-indigo-400 text-xs font-semibold">
                            Buat akun client dulu
                        </a>
                    @endauth
                </div>
            @endforeach
        </section>
    </div>
</x-landing-layout>
