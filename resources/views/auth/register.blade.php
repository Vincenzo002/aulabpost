<x-layout>
<div class="container-fluid p5 bg-secondary-subtle text center">
    <div class="row justify-content-center">
        <div class="col-12">
            <h1 class="display-1">Registrati</h1>
        </div>
    </div>
</div>
 
<div class="container my-5">
        <div class="row justify-content-center">
             <div class="col-12 col-md-8">
                <form action="{{route('register')}}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Nome</label>
                        <input type="text" class="form-control" name="name">
                        
                   

                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="email">
                        <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Password</label>
                        <input type="password" class="form-control" id="exampleInputPassword1" name="password">
                    </div>
                     <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Password confirmation</label>
                        <input type="password" class="form-control" id="exampleInputPassword1" name="password_confirmation">
                    <div class="mb-3 form-check">
                         <input type="checkbox" class="form-check-input" id="exampleCheck1">
                        <label class="form-check-label" for="exampleCheck1">Check me out</label>
                    </div>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
             </div>
        </div>
</div>





</x-layout>