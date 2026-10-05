<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Navbar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#"></a>
        </li>
        @auth
        <li class="nav-item">
        <a class="nav-link" href="{{route('article.create')}}">Inserisci un articolo</a>
        </li>
        <li class="nav-item">

        <a href="{{route('article.index')}}" class="nav-link active" aria-current="page">Tutti gli articoli</a>
      </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
             Ciao {{Auth::user()->name}}
          </a>
          <ul class="dropdown-menu">
            <li>
                <a href="#" class="dropdown-item" onclick="event.preventDefault(); document.querySelector('#form-logout').submit()";>Logout</a>
            </li> 
            @if(Auth::user()->is_admin)
            <li><a class="dropdwon-item" href="{{route('admin.dashboard')}}">Dashboard Admin</a></li>
            @endif
            @if(Auth::user()->is_revisor)
            <li><a class="dropdwon-item" href="{{route('revisor.dashboard')}}">Dashboard Revisor</a></li>
            @endif
            @if(Auth::user()->is_writer)
            <li><a class="dropdown-item" href="{{route('writer.dashboard')}}">Dashboard writer</a></li>
            @endif


          </ul>

      </li>
      <li class="nav-item">
        <a href="{{route('careers')}}" class="nav-link active" aria-current="page" >Lavora con noi</a>
      </li>

      
    
      
      

      <form action="{{route('logout')}}" method="POST" id="form-logout" class="d-none">
        @csrf
      </form>
   
        @endauth
        @guest
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Dropdown
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{route('login')}}">Login</a></li>
            <li><a class="dropdown-item" href="{{route('register')}}">Registrati</a></li>
            <li><hr class="dropdown-divider"></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" aria-disabled="true">Disabled</a>
        </li>
        @endguest
      </ul>
      <form action="{{route('article.search')}}" class="d-flex" role="search" method="GET">
        <input class="form-control me-2" type="search" name="query" placeholder="Cerca tra gli articoli..." aria-label="Search"/>
        <button class="btn btn-outline-secondary" type="submit">Cerca</button>
      </form>
    </div>
  </div>
</nav>