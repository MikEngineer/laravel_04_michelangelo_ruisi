<x-layout>
    <x-navbar />

    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="display-4 mx-3">Prodotti</h1>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-3">
                @foreach ($products as $product)
                    <x-card productId="{{$product['id']}}" productName="{{$product['name']}}" productCategory="{{$product['category']}}" productPrice="{{$product['price']}}"></x-card>
                @endforeach
            </div>
        </div>
    </div>












</x-layout>