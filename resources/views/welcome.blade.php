<x-app-layout>
    <div class="max-w-7xl mx-auto py-12 px-4">
        
        <h1 class="text-3xl font-serif text-center mb-8 uppercase tracking-[0.3em] text-emerald-900">
            Collection Artisanale
        </h1>

        <div class="flex flex-wrap justify-center gap-8 mb-12 border-b border-gray-100 pb-4">
            <a href="{{ route('products.index') }}" 
               class="text-[11px] uppercase tracking-[0.2em] {{ !request('category_id') ? 'text-emerald-900 font-bold border-b-2 border-emerald-900' : 'text-gray-400 hover:text-emerald-700' }} pb-2 transition">
                Tout l'univers
            </a>

            @foreach($categories as $category)
                <a href="{{ route('products.index', ['category_id' => $category->id]) }}" 
                   class="text-[11px] uppercase tracking-[0.2em] {{ request('category_id') == $category->id ? 'text-emerald-900 font-bold border-b-2 border-emerald-900' : 'text-gray-400 hover:text-emerald-700' }} pb-2 transition">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            @forelse($products as $product)
                <div class="bg-white border border-gray-100 group shadow-sm hover:shadow-md transition duration-300">
                    
                    <div class="relative h-80 overflow-hidden bg-gray-50">
                        <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset('storage/products/' . $product->image) }}" 
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        
                        @if($product->stock <= 5)
                            <span class="absolute top-4 right-4 bg-orange-100 text-orange-800 text-[10px] px-2 py-1 uppercase tracking-widest">
                                Stock Limité
                            </span>
                        @endif
                    </div>
                    
                    <div class="p-6 text-center">
                        <h2 class="text-lg font-medium uppercase tracking-widest text-gray-900">{{ $product->name }}</h2>
                        <p class="text-emerald-800 font-bold mt-2 text-xl">{{ number_format($product->price, 2) }} DH</p>
                        
                        <div class="flex flex-col items-center gap-3">
                            <a href="{{ route('products.show', $product->id) }}" 
                               class="inline-block mt-4 text-[10px] uppercase tracking-widest border-b border-black pb-1 hover:text-emerald-600 hover:border-emerald-600 transition">
                                 Découvrir l'article
                            </a>
                            
                            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="w-full">
                                @csrf
                                <button type="submit" class="mt-2 w-full bg-emerald-900 text-white px-6 py-2 text-[10px] uppercase tracking-widest hover:bg-emerald-800 transition">
                                    Ajouter au Panier
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-20">
                    <p class="text-gray-500 tracking-widest uppercase text-sm font-serif">
                        Aucun article trouvé.
                    </p>
                </div>
            @endforelse
        </div>

        <div class="mt-16">
            {{ $products->links() }}
        </div>
    </div>
</x-app-layout>