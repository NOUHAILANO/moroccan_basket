<x-app-layout>
    <div class="max-w-4xl mx-auto py-20 px-4">
        <h1 class="text-3xl font-serif text-center mb-12 uppercase tracking-widest">Mon Panier</h1>

        @if(session('cart') && count(session('cart')) > 0)
            <div class="bg-white border border-gray-100 p-8 shadow-sm">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 text-[10px] uppercase tracking-[0.2em] text-gray-400">
                            <th class="pb-4 font-medium">Article</th>
                            <th class="pb-4 font-medium text-center">Quantité</th>
                            <th class="pb-4 font-medium text-right">Prix</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @php $total = 0; @endphp
                        @foreach(session('cart') as $id => $details)
                            @php $total += $details['price'] * $details['quantity']; @endphp
                            <tr>
                                <td class="py-6 flex items-center space-x-4">
                                    <img src="{{ asset($details['image']) }}" class="w-16 h-20 object-cover border border-gray-50">
                                    <span class="text-sm uppercase tracking-widest font-medium text-gray-900">{{ $details['name'] }}</span>
                                </td>
                                <td class="py-6 text-center text-sm font-light">
                                    {{ $details['quantity'] }}
                                </td>
                                <td class="py-6 text-right text-sm font-medium text-emerald-800">
                                    {{ $details['price'] * $details['quantity'] }} DH
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-10 border-t border-gray-100 pt-8 flex justify-between items-center">
                    <div>
                        <span class="text-[10px] uppercase tracking-widest text-gray-400">Sous-total</span>
                        <p class="text-2xl font-serif text-gray-900">{{ $total }} DH</p>
                    </div>
                    
                    <form action="{{ route('checkout.store') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-black text-white px-10 py-4 uppercase text-[10px] tracking-[0.3em] hover:bg-emerald-900 transition">
                            Commander
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="text-center py-20 bg-gray-50 border border-dashed border-gray-200">
                <p class="text-gray-400 font-light italic">Votre panier est vide pour le moment.</p>
                <a href="{{ route('home') }}" class="inline-block mt-6 text-[10px] uppercase tracking-widest border-b border-black pb-1 hover:text-gray-500 transition">
                    Retour à la boutique
                </a>
            </div>
        @endif
    </div>
</x-app-layout>