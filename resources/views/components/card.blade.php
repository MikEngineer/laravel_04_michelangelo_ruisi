<div class="card" style="width: 18rem;">
    <img src="https://picsum.photos/200?{{$productId}}" class="card-img-top" alt="immagine {{$productName}}">
    <div class="card-body">
      <h5 class="card-title">{{$productName}}</h5>
      <p class="card-text">{{$productCategory}}</p>
      <p class="card-text">{{$productPrice}}</p>
      <a href="{{route('detail', ['id'=>$productId])}}" class="btn btn-primary">Vai al prodotto</a>
    </div>
  </div>