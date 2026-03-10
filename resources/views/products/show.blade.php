<x-app-layout>
    <div class="max-w-7xl mx-auto py-20 px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
            <div>
                <img src="{{ asset($product->image) }}" class="w-full shadow-2xl border border-gray-100">
            </div>
            
            <div class="space-y-6">
                <h1 class="text-4xl font-serif text-gray-900">{{ $product->name }}</h1>
                <p class="text-2xl text-emerald-800 font-light">{{ $product->price }} DH</p>
                <div class="h-px bg-gray-200 w-20"></div>
                <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>
                <p class="text-xs uppercase tracking-widest text-gray-400 italic">Disponibilité : {{ $product->stock }} pièces en stock</p>
                
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="pt-6">
                    @csrf
                    <button class="w-full bg-black text-white py-4 uppercase text-xs tracking-[0.3em] hover:bg-emerald-900 transition">
                        Ajouter au panier
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>