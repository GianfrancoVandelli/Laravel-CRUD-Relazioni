<x-layouts.app>
    <div class="container my-5">
        <h2 class="mb-4">Il tuo carrello</h2>
        @if(count($cartItems) > 0)
            <div class="row">
                @foreach($cartItems as $item)
                    <div class="col-md-4">
                        <x-product-card 
                            :id="$item->id"
                            :title="$item->title"
                            :price="$item->price"
                            :category="$item->category"
                            :image="$item->image"
                        />
                    </div>
                @endforeach
            </div>
            <form method="POST" action="{{ route('cart.checkout') }}" class="mt-4">
                @csrf
                <button type="submit" class="btn btn-primary">Procedi al pagamento</button>
            </form>
        @else
            <p>Il carrello è vuoto.</p>
        @endif
    </div>
</x-layouts.app>