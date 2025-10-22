<nav class="navbar navbar-expand-lg navbar-dark w-100" style="background-color:#4E342E; margin:0; padding:0;">
  <div class="container-fluid px-4">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="{{ asset('uploads/Logo.png') }}" alt="Logo" style="height:40px; width:auto; margin-right:8px;">
      <span>Chocoffey</span>
    </a>
    <div>
      <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-light">Dashboard</a>
      <a href="{{ route('pengelolaan') }}" class="btn btn-sm btn-outline-light">Pengelolaan</a>
      <a href="{{ route('profile') }}" class="btn btn-sm btn-outline-light">Profile</a>
    </div>
  </div>
</nav>
