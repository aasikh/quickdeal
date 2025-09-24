<nav class="navbar navbar-expand-lg bg-light">
  <div class="container-fluid">
  <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
      <img src="{{ asset('storage/images/quickdeal-logo.jpg') }}" alt="QuickDeal Logo" style="height: 40px;">
    </a>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" href="/">Home</a>
        </li>
       <li class="nav-item">
   <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}"
      href="{{ route('products.index') }}">
      Products
   </a>
      </li>
      </ul>
    </div> 
    <form action="{{ route('search') }}" method="GET" class="d-flex" role="search">
    <input class="form-control me-2" type="search" name="query" placeholder="Search Products..." aria-label="Search">
    <button class="btn btn-outline-success" type="submit">Search</button>
</form>

     <div class="d-flex align-items-center me-3 ms-2">
      <a href="{{ route('cart.index') }}" class="btn btn-outline-primary me-2">
        🛒 Cart
      </a>
      @guest
    <a href="{{ route('login') }}" class="btn btn-outline-dark">Login</a>
    <a href="{{ route('register') }}" class="btn btn-outline-primary ms-2">Register</a>
@endguest
  @auth
      <form action="{{ route('logout')}}" method="post">
        @csrf 
        <button class="btn btn-info" type="submit"> logout</button>
      </form>
      @endauth
    </div> 
  </div>
</nav>
