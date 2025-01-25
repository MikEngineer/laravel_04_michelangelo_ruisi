<x-layout>
    <x-navbar></x-navbar>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <h1>Dettagli {{$product['name']}}</h1>
            </div>
            <div class="col-12">
                <p>Categoria: {{$product['category']}}</p>
                <p>Prezzo: {{$product['price']}}€</p>
                <p>Ingredienti: Lorem ipsum dolor, sit amet consectetur adipisicing elit. Necessitatibus, reiciendis!</p>
                <p>Allergeni: Lorem ipsum dolor sit amet.</p>
            </div>
        </div>
    </div>

</x-layout>