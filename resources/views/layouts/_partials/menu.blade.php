
  <style>
    /* Navbar */
    nav {
      background-color: #333;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 20px;
    }

    /* Logo o título */
    .logo {
      font-size: 1.2rem;
      font-weight: bold;
    }

    /* Lista de enlaces */
    ul {
      list-style: none;
      display: flex;
      gap: 20px;
    }

    ul li a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s;
    }

    ul li a:hover {
      color: #00bcd4; /* Efecto hover celeste */
    }
  </style>


  <nav>
    <div class="logo">Mi Sitio</div>
    <ul>
      <li><a href="{{ route("home") }}">Home</a></li>
      <li><a href="{{ route("about") }}">About</a></li>
       <li><a href="{{ route("login") }}">Login</a></li>
      <li><a href="{{ route("register") }}">Login</a></li>
    </ul>
  </nav>

