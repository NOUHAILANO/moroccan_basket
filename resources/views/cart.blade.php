<x-app-layout>
    <div class="max-w-5xl mx-auto py-24 px-4">
        <h1 class="text-3xl font-serif text-center mb-16 uppercase tracking-[0.4em] text-emerald-950">Votre Panier</h1>

        @if(session('cart') && count(session('cart')) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                
                <div class="lg:col-span-2">
                    <div class="space-y-8">
                        @php $total = 0; @endphp
                        @foreach(session('cart') as $id => $details)
                            @php $total += $details['price'] * $details['quantity']; @endphp
                            
                            <div class="flex items-center justify-between border-b border-gray-100 pb-8 group">
                                <div class="flex items-center space-x-6">
                                    <div class="w-24 h-32 overflow-hidden bg-gray-50 border border-gray-100">
                                        <img src="{{ Str::startsWith($details['image'], 'http') ? $details['image'] : asset('storage/products/' . $details['image']) }}" 
                                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    </div>
                                    
                                    <div>
                                        <h3 class="text-xs uppercase tracking-widest font-bold text-gray-900 mb-1">{{ $details['name'] }}</h3>
                                        <p class="text-[10px] text-gray-400 uppercase tracking-[0.2em] mb-4">Artisanat Marocain</p>
                                        
                                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-[9px] uppercase tracking-widest text-red-400 hover:text-red-700 transition">
                                                Retirer l'article
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <p class="text-xs text-gray-400 mb-2">Quantité: {{ $details['quantity'] }}</p>
                                    <p class="text-sm font-serif text-emerald-900 font-bold">{{ number_format($details['price'] * $details['quantity'], 2) }} DH</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <a href="{{ route('products.index') }}" class="inline-block mt-12 text-[10px] uppercase tracking-widest text-gray-500 hover:text-emerald-900 transition border-b border-transparent hover:border-emerald-900 pb-1">
                        ← Continuer mes achats
                    </a>
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-gray-50/50 p-8 border border-gray-100 sticky top-32">
                        <h2 class="text-xs uppercase tracking-[0.3em] font-bold text-gray-900 mb-8 border-b border-gray-200 pb-4">Résumé de la commande</h2>
                        
                        <div class="space-y-4 mb-8">
                            <div class="flex justify-between text-[11px] uppercase tracking-widest text-gray-500">
                                <span>Sous-total</span>
                                <span>{{ number_format($total, 2) }} DH</span>
                            </div>
                            <div class="flex justify-between text-[11px] uppercase tracking-widest text-gray-500">
                                <span>Livraison</span>
                                <span class="italic text-emerald-600 font-medium text-[9px]">Offerte</span>
                            </div>
                            <div class="pt-4 border-t border-gray-200 flex justify-between items-baseline">
                                <span class="text-xs uppercase tracking-[0.3em] font-bold text-gray-900">Total</span>
                                <span class="text-2xl font-serif text-emerald-950">{{ number_format($total, 2) }} DH</span>
                            </div>
                        </div>

                        <form action="{{ route('checkout.store') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-emerald-900 text-white py-5 text-[10px] uppercase tracking-[0.3em] font-bold hover:bg-emerald-800 transition shadow-lg">
                                Confirmer la commande
                            </button>
                        </form>
                        
                        <p class="mt-6 text-[9px] text-gray-400 text-center leading-relaxed">
                            Paiement sécurisé par carte bancaire ou à la livraison. <br>
                            Retours gratuits sous 14 jours.
                        </p>
                    </div>
                </div>

            </div>
        @else
            <div class="max-w-xl mx-auto text-center py-24 border border-dashed border-gray-200 bg-gray-50/30 rounded-sm">
                <div class="mb-8 opacity-20 flex justify-center">
                    <svg class="w-16 h-16 text-emerald-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
                <h2 class="text-sm uppercase tracking-widest text-gray-900 mb-4 font-bold">Votre panier est vide</h2>
                <p class="text-xs text-gray-400 tracking-wide mb-10">Laissez-vous tenter par nos dernières créations artisanales.</p>
                <a href="{{ route('products.index') }}" class="bg-emerald-900 text-white px-10 py-4 text-[10px] uppercase tracking-[0.3em] hover:bg-emerald-800 transition">
                    Découvrir la boutique
                </a>
            </div>
        @endif
    </div>
</x-app-layout>