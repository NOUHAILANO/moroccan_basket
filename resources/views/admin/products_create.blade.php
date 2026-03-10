<x-app-layout>
    <div class="max-w-4xl mx-auto py-12 px-4">
        <h1 class="text-2xl font-serif mb-8 uppercase tracking-widest text-emerald-900">Ajouter un nouveau produit</h1>
        
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 shadow-sm border border-gray-100">
            @csrf
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-xs uppercase tracking-widest text-gray-500 mb-2">Nom du produit</label>
                    <input type="text" name="name" class="w-full border-gray-200 focus:border-emerald-500 focus:ring-0">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-widest text-gray-500 mb-2">Prix (DH)</label>
                        <input type="number" step="0.01" name="price" class="w-full border-gray-200 focus:border-emerald-500 focus:ring-0">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-widest text-gray-500 mb-2">Stock</label>
                        <input type="number" name="stock" class="w-full border-gray-200 focus:border-emerald-500 focus:ring-0">
                    </div>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-widest text-gray-500 mb-2">Image du produit</label>
                    <input type="file" name="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:border-0 file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                </div>
                <button type="submit" class="bg-emerald-900 text-white py-3 uppercase text-xs tracking-[0.2em] hover:bg-emerald-800 transition">
                    Enregistrer le produit
                </button>
            </div>
        </form>
    </div>
</x-app-layout>