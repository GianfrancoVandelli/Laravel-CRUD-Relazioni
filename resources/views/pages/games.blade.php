<x-layouts.app>
    <div class="container my-5">
        <h2 class="mb-4">Videogiochi disponibili</h2>
        <div class="row">
            @foreach($games as $item)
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
    </div>
</x-layouts.app>