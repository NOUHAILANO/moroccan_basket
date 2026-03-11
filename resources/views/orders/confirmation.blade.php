<x-app-layout>
    <div class="max-w-3xl mx-auto py-20 px-4 text-center">
        <div class="mb-8 flex justify-center">
            <div class="rounded-full bg-emerald-50 p-4">
                <svg class="w-16 h-16 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
        </div>
        
        <h1 class="text-4xl font-serif text-gray-900 mb-4">Merci pour votre commande !</h1>
        <p class="text-gray-600 mb-10">Votre commande a été enregistrée avec succès sous la référence : 
            <span class="font-bold text-black tracking-widest">{{ $order->reference }}</span>
        </p>

        <div class="bg-gray-50 p-8 border border-gray-100 mb-10">
            <div class="flex justify-between text-sm uppercase tracking-widest text-gray-400 mb-2">
                <span>Total réglé</span>
                <span class="text-gray-900 font-medium">{{ $order->total_amount }} DH</span>
            </div>
            <div class="flex justify-between text-sm uppercase tracking-widest text-gray-400">
                <span>Statut</span>
                <span class="text-emerald-700 font-medium">{{ $order->status }}</span>
            </div>
        </div>

        <a href="{{ route('products.index') }}" class="inline-block bg-black text-white px-10 py-4 uppercase text-xs tracking-[0.3em] hover:bg-emerald-900 transition">
            Retour à la boutique
        </a>
    </div>
</x-app-layout>