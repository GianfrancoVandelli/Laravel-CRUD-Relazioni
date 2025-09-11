@props(['id', 'title', 'price', 'category', 'image'])

<div class="card m-2" style="width: 18rem;">
    <img src="{{ $image }}" class="card-img-top" alt="{{ $title }}">
    <div class="card-body">
        <h5 class="card-title">{{ $title }}</h5>
        <p class="card-text">Categoria: <b>{{ $category }}</b></p>
        <p class="card-text">Prezzo: <b>€{{ $price }}</b></p>
        <form method="POST" action="{{ route('cart.add', $id) }}">
            @csrf
            <button type="submit" class="btn btn-primary w-100">Aggiungi al carrello</button>
        </form>
    </div>
</div>