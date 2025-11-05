<style>
    /* Contenedor de la card */
    .card {
      background-color: #fff;
      width: 320px;
      border-radius: 16px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    /* Imagen */
    .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    /* Contenido */
    .card-content {
      padding: 20px;
    }

    .card-content h3 {
      margin: 0 0 10px;
      font-size: 1.3rem;
      color: #333;
    }

    .card-content p {
      color: #666;
      font-size: 0.95rem;
      line-height: 1.5;
    }

    /* Botón */
    .card-button {
      display: inline-block;
      margin-top: 15px;
      padding: 10px 16px;
      background-color: #007bff;
      color: #fff;
      text-decoration: none;
      border-radius: 8px;
      transition: background-color 0.3s ease;
    }

    .card-button:hover {
      background-color: #0056b3;
    }
  </style>

<div class="card">
    <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e" alt="Paisaje">
    <div class="card-content">
      <h3>{{ $title }}</h3>
      <p>{{ $content }}</p>
      <a href="#" class="card-button">{{ $titlebutton }}</a>
    </div>
</div>