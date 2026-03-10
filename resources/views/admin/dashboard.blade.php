<x-app-layout>
    <div class="max-w-7xl mx-auto py-12 px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white p-6 shadow-sm border border-gray-100">
                <p class="text-xs uppercase text-gray-400">Total Produits</p>
                <p class="text-3xl font-bold text-emerald-900">{{ $totalProducts }}</p>
            </div>
            <div class="bg-white p-6 shadow-sm border border-gray-100">
                <p class="text-xs uppercase text-gray-400">Total Commandes</p>
                <p class="text-3xl font-bold text-emerald-900">{{ $totalOrders }}</p>
            </div>
        </div>

        <div class="mb-6 flex justify-between items-center">
            <h2 class="text-xl font-serif text-emerald-900 uppercase">Gestion du Stock</h2>
            <a href="{{ route('admin.products.create') }}" class="bg-emerald-900 text-white px-6 py-2 text-xs uppercase tracking-widest hover:bg-emerald-800 transition">
                + Ajouter Produit
            </a>
        </div>

        <div class="bg-white shadow-sm border border-gray-100 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-6 py-3 text-left tracking-widest">Produit</th>
                        <th class="px-6 py-3 text-left tracking-widest">Stock</th>
                        <th class="px-6 py-3 text-left tracking-widest">Prix</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($products as $product)
                    <tr>
                        <td class="px-6 py-4 flex items-center">
                            <img src="{{ asset('storage/products/'.$product->image) }}" class="w-10 h-10 object-cover mr-3 rounded">
                            <span class="text-sm font-medium text-gray-900 uppercase">{{ $product->name }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $product->stock }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500 font-bold">{{ $product->price }} DH</td>
                        <td class="px-6 py-4 text-right">
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Wach mti9n bghiti t-m7i had l-produit?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-[10px] font-bold uppercase tracking-widest">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>