@extends('layouts.app')

@php
    $rawWhatsapp = preg_replace('/[^0-9]/', '', \App\Models\Setting::get('whatsapp', '212661533025')) ?: '212661533025';
    $displayPhone = \App\Models\Setting::get('phone', '0661533025');
    $displayWhatsapp = \App\Models\Setting::get('whatsapp', '+212661533025');
    $siteName = \App\Models\Setting::get('site_name', 'PHEM INDUSTRIE S.A.R.L');
@endphp

@section('content')
<!-- First Viewport: Engineering Catalog & Live Devis Workbench -->
<section class="tf-mesh-light pt-10 pb-16 lg:pt-14 lg:pb-24 border-b border-slate-200/80 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-stretch">
            <!-- Left Editorial Column (7 cols) -->
            <div class="lg:col-span-7 flex flex-col justify-center text-center lg:text-left">
                <h1 class="text-4xl sm:text-5xl lg:text-[56px] font-extrabold tracking-[-0.035em] leading-[1.05] text-[#1E2430] mb-6">
                    Maintenance de Machines <span class="text-[#C81E2B]">Hydrauliques</span> &amp; Pneumatiques
                </h1>

                <p class="text-base sm:text-lg text-slate-600 mb-8 max-w-[62ch] leading-relaxed mx-auto lg:mx-0">
                    Installation de circuits, diagnostic de pannes, réparation d'électro-pompes, confection de centrales et vérins, gonflage d'accumulateurs et usinage mécanique à Casablanca et partout au Maroc.
                </p>

                <!-- Primary Action Flow -->
                <div class="flex flex-col sm:flex-row gap-3.5 justify-center lg:justify-start mb-10">
                    <a href="https://wa.me/{{ $rawWhatsapp }}?text={{ urlencode('Bonjour, je souhaite une intervention ou un devis.') }}"
                       target="_blank"
                       class="inline-flex items-center justify-center gap-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm sm:text-base px-7 py-4 rounded-2xl shadow-lg shadow-emerald-600/20 transition transform hover:-translate-y-0.5">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                        </svg>
                        <span>WhatsApp Express : {{ $displayPhone }}</span>
                    </a>

                    <a href="{{ route('services') }}"
                       class="inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-[#1E2430] font-bold text-sm sm:text-base px-7 py-4 rounded-2xl border border-slate-300/90 shadow-sm transition">
                        <span>Explorer les 9 Services</span>
                        <svg class="w-4 h-4 text-[#C81E2B]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>

                <!-- 4-Cell Factual Strip -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 tf-tabular">
                    <div class="tf-surface rounded-2xl p-4 text-left">
                        <div class="text-xl sm:text-2xl font-extrabold text-[#1E2430] font-mono">09</div>
                        <div class="text-xs text-slate-600 mt-0.5">Services Spécialisés</div>
                    </div>
                    <div class="tf-surface rounded-2xl p-4 text-left">
                        <div class="text-xl sm:text-2xl font-extrabold text-[#C81E2B] font-mono">24/7</div>
                        <div class="text-xs text-slate-600 mt-0.5">Astreinte Urgence</div>
                    </div>
                    <div class="tf-surface rounded-2xl p-4 text-left">
                        <div class="text-xl sm:text-2xl font-extrabold text-emerald-700 font-mono">A4 PDF</div>
                        <div class="text-xs text-slate-600 mt-0.5">Devis Instantané</div>
                    </div>
                    <div class="tf-surface rounded-2xl p-4 text-left">
                        <div class="text-xl sm:text-2xl font-extrabold text-[#1E2430] font-mono">Casa</div>
                        <div class="text-xs text-slate-600 mt-0.5">75 BD 11 Janvier</div>
                    </div>
                </div>
            </div>

            <!-- Right Interactive Engineering Index (5 cols) -->
            <div class="lg:col-span-5 flex">
                <div class="tf-obsidian relative w-full rounded-3xl p-6 sm:p-7 text-white shadow-2xl border border-white/10 overflow-hidden flex flex-col justify-between">
                    <div class="relative z-10">
                        <div class="flex items-center justify-between pb-4 border-b border-white/10">
                            <span class="text-sm font-bold text-white tracking-tight">Index Technique &amp; Devis Rapide</span>
                            <span class="text-[11px] font-mono bg-emerald-500/15 text-emerald-300 border border-emerald-500/30 px-2.5 py-0.5 rounded-full">
                                EN LIGNE
                            </span>
                        </div>

                        <div class="mt-4 space-y-2.5">
                            <a href="{{ route('services') }}" class="p-3.5 rounded-2xl bg-white/[0.04] hover:bg-white/[0.08] border border-white/10 transition flex items-center justify-between gap-3 group">
                                <div>
                                    <span class="font-mono text-[11px] text-rose-400 block">SRV-01 • HYDRAULIQUE &amp; PNEUMATIQUE</span>
                                    <span class="text-sm font-bold text-white">Circuits, Pompes &amp; Électro-Pompes</span>
                                </div>
                                <span class="text-slate-400 group-hover:text-white transition">→</span>
                            </a>

                            <a href="{{ route('services') }}" class="p-3.5 rounded-2xl bg-white/[0.04] hover:bg-white/[0.08] border border-white/10 transition flex items-center justify-between gap-3 group">
                                <div>
                                    <span class="font-mono text-[11px] text-rose-400 block">SRV-04 • SUR MESURE</span>
                                    <span class="text-sm font-bold text-white">Centrales, Vérins &amp; Accumulateurs N2</span>
                                </div>
                                <span class="text-slate-400 group-hover:text-white transition">→</span>
                            </a>

                            <a href="{{ route('services') }}" class="p-3.5 rounded-2xl bg-white/[0.04] hover:bg-white/[0.08] border border-white/10 transition flex items-center justify-between gap-3 group">
                                <div>
                                    <span class="font-mono text-[11px] text-rose-400 block">SRV-09 • ATELIER CASABLANCA</span>
                                    <span class="text-sm font-bold text-white">Usinage, Tournage &amp; Fraisage Mécanique</span>
                                </div>
                                <span class="text-slate-400 group-hover:text-white transition">→</span>
                            </a>

                            <a href="{{ route('products') }}" class="p-3.5 rounded-2xl bg-white/[0.04] hover:bg-white/[0.08] border border-white/10 transition flex items-center justify-between gap-3 group">
                                <div>
                                    <span class="font-mono text-[11px] text-emerald-400 block">CAT-PRO • FOURNITURES</span>
                                    <span class="text-sm font-bold text-white">Catalogue Composants &amp; Devis A4 PDF</span>
                                </div>
                                <span class="text-slate-400 group-hover:text-white transition">→</span>
                            </a>
                        </div>
                    </div>

                    <div class="relative z-10 mt-5 pt-4 border-t border-white/10 space-y-2.5">
                        <a href="https://wa.me/{{ $rawWhatsapp }}?text={{ urlencode('Bonjour, j\'ai une urgence technique.') }}"
                           target="_blank"
                           class="flex items-center justify-center gap-2 w-full bg-[#C81E2B] hover:bg-red-700 text-white font-bold py-3.5 px-4 rounded-xl shadow-lg transition text-sm">
                            <span>Dépannage Express sur WhatsApp</span>
                        </a>
                        <a href="tel:{{ $rawWhatsapp }}"
                           class="flex items-center justify-center gap-2 w-full bg-white/5 hover:bg-white/10 text-slate-200 font-semibold py-2.5 px-4 rounded-xl border border-white/10 transition text-xs font-mono tf-tabular">
                            <span>GSM : {{ $displayPhone }} | Tél/Fax : 05 22 76 71 17</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section (Fixed 16:9 Specimen Plates) -->
<section class="max-w-7xl mx-auto px-4 pt-20 pb-16 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
        <div>
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#1E2430]">
                Nos Domaines d'Intervention
            </h2>
            <p class="text-sm sm:text-base text-slate-600 mt-2 max-w-[60ch]">
                Prestations hydrauliques, pneumatiques, mécaniques et d'usinage réalisées sur site ou en atelier.
            </p>
        </div>
        <a href="{{ route('services') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#C81E2B] hover:text-red-800 transition shrink-0">
            <span>Voir les 9 services complets</span>
            <span>→</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($services as $service)
        @php
            $imgKey = $service->icon ?: 'circuit';
            $imgPath = file_exists(public_path("images/services/{$imgKey}.svg")) ? "images/services/{$imgKey}.svg" : "images/services/circuit.svg";
        @endphp
        <div class="tf-surface tf-surface-hover rounded-3xl overflow-hidden flex flex-col justify-between">
            <div>
                <div class="aspect-[16/9] bg-[#1E2430] overflow-hidden border-b border-slate-100">
                    <img src="{{ asset($imgPath) }}" alt="{{ $service->name }}" class="w-full h-full object-cover">
                </div>
                <div class="p-6">
                    <span class="font-mono text-[11px] font-bold text-[#C81E2B] block mb-1.5">SRV-{{ str_pad((string) $service->order, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="text-base font-extrabold text-[#1E2430] mb-2 leading-snug">{{ $service->name }}</h3>

                    @if($service->name_ar)
                        <p class="text-xs font-semibold text-slate-500 mb-2.5" dir="rtl">{{ $service->name_ar }}</p>
                    @endif

                    <p class="text-xs text-slate-600 leading-relaxed">
                        {{ Str::limit($service->description, 105) }}
                    </p>
                </div>
            </div>

            <div class="px-6 pb-6 pt-3 border-t border-slate-100">
                <a href="https://wa.me/{{ $rawWhatsapp }}?text={{ urlencode('Bonjour, je souhaite un devis pour : ' . $service->name) }}"
                   target="_blank"
                   class="inline-flex items-center justify-center gap-2 w-full bg-[#1E2430] hover:bg-[#C81E2B] text-white py-2.5 px-4 rounded-xl text-xs font-bold transition">
                    <span>Devis via WhatsApp</span>
                    <span>→</span>
                </a>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- Products Catalog Showcase -->
<section class="py-20 bg-white border-y border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
            <div>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#1E2430]">
                    Catalogue Produits &amp; Composants
                </h2>
                <p class="text-sm sm:text-base text-slate-600 mt-2">
                    Équipements certifiés disponibles en stock avec génération de devis A4 instantanée.
                </p>
            </div>
            <a href="{{ route('products') }}" class="inline-flex items-center gap-1.5 text-[#C81E2B] hover:text-red-800 font-bold text-sm shrink-0">
                Voir tout le catalogue ({{ count($products) }}+) →
            </a>
        </div>

        <!-- Category Filter Chips -->
        <div class="flex flex-wrap items-center gap-2 mb-8" id="home-product-filters">
            <button class="filter-btn active px-4 py-2 rounded-xl text-xs font-bold bg-[#1E2430] text-white transition" data-filter="all">
                Tous les produits
            </button>
            <button class="filter-btn px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition" data-filter="hydraulique">
                Hydraulique
            </button>
            <button class="filter-btn px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition" data-filter="pneumatique">
                Pneumatique
            </button>
            <button class="filter-btn px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition" data-filter="pompe">
                Électro-pompes &amp; Centrales
            </button>
            <button class="filter-btn px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition" data-filter="verin">
                Vérins &amp; Accumulateurs
            </button>
            <button class="filter-btn px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition" data-filter="mecanique">
                Mécanique &amp; Usinage
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" id="products-grid">
            @foreach($products as $product)
            <div class="product-item tf-surface tf-surface-hover rounded-3xl overflow-hidden flex flex-col justify-between"
                 data-cat="{{ strtolower($product->category ?? '') }}">
                <div>
                    <div class="relative aspect-[4/3] bg-slate-100 flex items-center justify-center overflow-hidden border-b border-slate-100">
                        <span class="absolute top-4 left-4 z-10 bg-white/95 text-[#1E2430] text-[11px] font-bold px-2.5 py-1 rounded-full border border-slate-200 uppercase">
                            {{ $product->category ?? 'Équipement' }}
                        </span>
                        <span class="absolute top-4 right-4 z-10 bg-emerald-50 text-emerald-800 border border-emerald-200 text-[11px] font-bold px-2.5 py-0.5 rounded-full">
                            En stock
                        </span>

                        @if($product->image && $product->image != 'default.jpg' && file_exists(public_path('storage/' . $product->image)))
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="text-center p-6">
                                <div class="w-16 h-16 mx-auto rounded-2xl bg-white shadow-sm flex items-center justify-center text-[#C81E2B] mb-2">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </div>
                                <span class="text-xs font-semibold text-slate-600">Matériel Certifié</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-6">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <h3 class="font-extrabold text-[#1E2430] text-lg line-clamp-1">{{ $product->name }}</h3>
                            <span class="text-[11px] font-mono text-slate-500 shrink-0 tf-tabular">PH-{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}</span>
                        </div>

                        @if($product->name_ar)
                            <p class="text-xs font-medium text-slate-500 mb-2" dir="rtl">{{ $product->name_ar }}</p>
                        @endif

                        <p class="text-slate-600 text-xs leading-relaxed line-clamp-2 mb-4">
                            {{ $product->description }}
                        </p>

                        @if($product->price)
                            <div class="flex items-baseline gap-1.5 tf-tabular">
                                <span class="text-2xl font-extrabold text-[#1E2430] font-mono">{{ number_format($product->price, 2) }}</span>
                                <span class="text-xs font-bold text-slate-500 uppercase">DH H.T</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="px-6 pb-6 pt-0 flex flex-col sm:flex-row gap-2.5">
                    <a href="https://wa.me/{{ $rawWhatsapp }}?text={{ urlencode('Bonjour, je souhaite commander ou avoir des détails sur : ' . $product->name . ' (' . number_format($product->price, 2) . ' DH)') }}"
                       target="_blank"
                       class="flex-1 inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-4 rounded-xl transition text-xs sm:text-sm">
                        <span>WhatsApp</span>
                    </a>
                    <a href="{{ route('products.devis', $product) }}"
                       class="flex-1 inline-flex items-center justify-center gap-1.5 bg-[#1E2430] hover:bg-[#C81E2B] text-white font-bold py-3 px-4 rounded-xl transition text-xs sm:text-sm">
                        <span>Générer Devis</span>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Gallery Showcase -->
@if($gallery->count() > 0)
<section class="max-w-7xl mx-auto px-4 py-20 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
        <div>
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#1E2430]">
                Nos Dernières Réalisations
            </h2>
            <p class="text-sm sm:text-base text-slate-600 mt-2">
                Interventions hydrauliques, pneumatiques et mécaniques en atelier et sur site industriel.
            </p>
        </div>
        <a href="{{ route('gallery') }}" class="inline-flex items-center gap-1.5 text-[#1E2430] hover:text-[#C81E2B] font-bold text-sm shrink-0">
            Voir toute la galerie →
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($gallery as $item)
        <div class="tf-surface tf-surface-hover rounded-3xl overflow-hidden">
            <div class="relative aspect-video bg-[#1E2430] flex items-center justify-center text-white">
                @if($item->after_image && file_exists(public_path('storage/' . $item->after_image)))
                    <img src="{{ asset('storage/' . $item->after_image) }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                @else
                    <svg class="w-10 h-10 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                @endif
                <span class="absolute bottom-3 left-3 text-[11px] font-bold bg-[#1E2430]/90 px-2.5 py-1 rounded-full text-white border border-white/15">
                    {{ ucfirst($item->category ?? 'Maintenance') }}
                </span>
            </div>
            <div class="p-6">
                <h3 class="font-bold text-[#1E2430] text-lg mb-2">{{ $item->title }}</h3>
                <p class="text-slate-600 text-sm leading-relaxed mb-4">{{ Str::limit($item->description, 100) }}</p>
                <a href="{{ route('gallery') }}" class="text-[#C81E2B] font-bold text-xs inline-flex items-center gap-1 hover:text-red-800">
                    Voir les détails →
                </a>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif

<!-- Testimonials -->
<section class="tf-obsidian text-white py-20 border-t-4 border-[#C81E2B]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-12">
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white mb-3">
                La Confiance de nos Partenaires Industriels
            </h2>
            <p class="text-slate-300 text-sm sm:text-base">
                Usines, ateliers et responsables maintenance au Maroc témoignent de notre réactivité.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white/[0.04] p-7 rounded-3xl border border-white/10">
                <p class="text-slate-200 text-sm leading-relaxed mb-6">
                    "Intervention d'urgence sur notre presse hydraulique à Casablanca un dimanche. Fuite de vérin réparée et machine remise en production en moins de 3 heures."
                </p>
                <div class="flex items-center gap-3 border-t border-white/10 pt-4">
                    <div class="w-9 h-9 rounded-full bg-[#C81E2B] text-white font-bold flex items-center justify-center text-xs">KA</div>
                    <div>
                        <div class="font-bold text-white text-sm">Karim A.</div>
                        <div class="text-xs text-slate-400">Directeur Technique, Mohammédia</div>
                    </div>
                </div>
            </div>

            <div class="bg-white/[0.04] p-7 rounded-3xl border border-white/10">
                <p class="text-slate-200 text-sm leading-relaxed mb-6">
                    "Révision complète de nos électro-pompes hydrauliques et remplacement des flexibles haute pression. Matériel d'origine et garantie respectée."
                </p>
                <div class="flex items-center gap-3 border-t border-white/10 pt-4">
                    <div class="w-9 h-9 rounded-full bg-emerald-600 text-white font-bold flex items-center justify-center text-xs">SB</div>
                    <div>
                        <div class="font-bold text-white text-sm">Samir B.</div>
                        <div class="text-xs text-slate-400">Responsable Production, Ain Sebaa</div>
                    </div>
                </div>
            </div>

            <div class="bg-white/[0.04] p-7 rounded-3xl border border-white/10">
                <p class="text-slate-200 text-sm leading-relaxed mb-6">
                    "Contrat de maintenance annuelle pour nos compresseurs et lignes pneumatiques. Zéro arrêt imprévu depuis 2 ans grâce à leur suivi rigoureux."
                </p>
                <div class="flex items-center gap-3 border-t border-white/10 pt-4">
                    <div class="w-9 h-9 rounded-full bg-slate-700 text-white font-bold flex items-center justify-center text-xs">HE</div>
                    <div>
                        <div class="font-bold text-white text-sm">Hicham E.</div>
                        <div class="text-xs text-slate-400">Responsable Maintenance, Tanger Med</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA Banner -->
<section class="max-w-7xl mx-auto px-4 pt-16 sm:px-6 lg:px-8">
    <div class="tf-surface rounded-3xl p-8 sm:p-14 text-center relative overflow-hidden">
        <div class="tf-dots-light absolute inset-0 opacity-50 pointer-events-none"></div>
        <div class="relative z-10 max-w-2xl mx-auto">
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#1E2430] mb-4 tracking-tight">
                Besoin d'un Dépannage ou d'un Devis Officiel ?
            </h2>
            <p class="text-base text-slate-600 mb-8">
                Contactez directement nos techniciens sur WhatsApp ou par téléphone pour une prise en charge immédiate.
            </p>
            <div class="flex flex-col sm:flex-row gap-3.5 justify-center">
                <a href="https://wa.me/{{ $rawWhatsapp }}?text={{ urlencode('Bonjour, je souhaite un devis gratuit pour une intervention.') }}"
                   target="_blank"
                   class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm sm:text-base px-8 py-4 rounded-2xl shadow-lg shadow-emerald-600/20 transition">
                    <span>WhatsApp : {{ $displayPhone }}</span>
                </a>
                <a href="tel:{{ $rawWhatsapp }}"
                   class="inline-flex items-center justify-center gap-2 bg-[#1E2430] hover:bg-[#C81E2B] text-white font-bold text-sm sm:text-base px-8 py-4 rounded-2xl transition font-mono tf-tabular">
                    <span>Appeler : {{ $displayPhone }}</span>
                </a>
            </div>
        </div>
    </div>
</section>

<script>
    const filterBtns = document.querySelectorAll('#home-product-filters .filter-btn');
    const productItems = document.querySelectorAll('#products-grid .product-item');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => {
                b.classList.remove('bg-[#1E2430]', 'text-white');
                b.classList.add('bg-slate-100', 'text-slate-700');
            });
            this.classList.remove('bg-slate-100', 'text-slate-700');
            this.classList.add('bg-[#1E2430]', 'text-white');

            const filter = this.getAttribute('data-filter');
            productItems.forEach(item => {
                const cat = (item.getAttribute('data-cat') || '').toLowerCase();
                item.style.display = (filter === 'all' || cat.includes(filter)) ? 'flex' : 'none';
            });
        });
    });
</script>
@endsection
