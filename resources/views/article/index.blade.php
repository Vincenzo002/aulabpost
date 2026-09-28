<x-layout>
<div class="container-fluid p-5 bg-secondary-subtle text-center">
    <div class="row justify-content-center">
        <div class="col-12">
         <h1 class="display-1">Tutti gli articoli</h1>   
        </div>
    </div>
</div>
<div class="container my-5">
    <div class="row justify-content-evely">
        <div class="col-12 col-md-3">
         <div class="card" style="width: 18rem;">
  <img src="{{Storage::url($article->image)}}" class="card-img-top" alt="Immagine dell'articolo">
  <div class="card-body">
    <h5 class="card-title">Card title</h5>
    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div>   
        </div>
    </div>
</div>    
</x-layout>