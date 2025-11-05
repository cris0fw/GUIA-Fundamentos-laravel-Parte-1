## 🧭 RUTAS (`routes/web.php`)

En Laravel, las rutas definen **qué vista o controlador** se ejecuta al acceder a una URL específica.

| URL                               | Vista asociada          |
| --------------------------------- | ----------------------- |
| `http://localhost:8000`           | `public.index` (inicio) |
| `http://localhost:8000/dashboard` | `private.dashboard`     |

---

### 🌐 Rutas públicas

Cabe destacar que para acceder al archivo no se hace mediante / se hace con puntos .

---

```php
// 🏠 Rutas públicas
Route::view("/", "public.index");
Route::view("/about", "public.about");
Route::view("/contact", "public.contacts");

// 🔒 Rutas privadas
Route::view("/dashboard", "private.dashboard");
Route::view("/profile", "private.profileuser");

// 👤 Rutas de autenticación
Route::view("/register", "auth.register");
Route::view("/login", "auth.login");
```

---

### 🧱 LAYOUTS Y VISTAS

### 📁 Estructura de carpetas

resources/
├── views/
│ ├── layouts/
│ │ └── layout.blade.php
│ └── welcome.blade.php

🧩 Archivo base: `layouts/layout.blade.php`

---

```html
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>@yield('title')</title>
    </head>
    <body>
        @yield('content')
    </body>
</html>
```

---

🏠 Ejemplo de vista: views/welcome.blade.php

---

```php
@extends('layouts.layout')
@section('title', "Home")
@section('content')
<h1>Mi Home</h1>
@endsection
```

---

## 🧩 PARCIALES

Los parciales son componentes reutilizables (por
ejemplo: navbar, footer, sidebar). Se guardan dentro de la carpeta:

resources/views/layouts/\_partials/

📄 Ejemplo: layouts/\_partials/menu.blade.php

---

```html
<nav>
    <div class="logo">Mi Sitio</div>
    <ul>
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><a href="{{ route('about') }}">About</a></li>
        <li><a href="{{ route('login') }}">Login</a></li>
        <li><a href="{{ route('register') }}">Register</a></li>
    </ul>
</nav>
```

---

🧠 Incluir el parcial en el layout

---

```html
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>@yield('title')</title>
    </head>

    <style>
        /* Estilos generales */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
        }
    </style>

    <body>
        @include("layouts._partials.menu") @yield('content')
    </body>
</html>
```

---

### 🏷️ RUTAS NOMBRADAS

Las rutas nombradas permiten mantener los enlaces
actualizados incluso si el path cambia. Se definen usando ->name("nombre") al
final de cada ruta.

---

```php
// Rutas públicas
Route::view("/","public.index")->name("home");
Route::view("/about","public.about")->name("about");
Route::view("/contact","public.contacts")->name("contact");

// Rutas privadas
Route::view("/dashboard","private.dashboard")->name("dashboard");
Route::view("/profile","private.profileuser")->name("profile");

// Rutas de autenticación
Route::view("/register", "auth.register")->name("register");
Route::view("/login", "auth.login")->name("login");
```

---

## 🧭 Navbar final con rutas nombradas

```html
<nav>
    <div class="logo">Mi Sitio</div>
    <ul>
        <li><a href="{{ route('home') }}">🏠 Home</a></li>
        <li><a href="{{ route('about') }}">ℹ️ About</a></li>
        <li><a href="{{ route('login') }}">🔐 Login</a></li>
        <li><a href="{{ route('register') }}">📝 Register</a></li>
    </ul>
</nav>
```

---

# ⚙️ Componentes Blade y Recursos Estáticos en Laravel

### 🧩 COMPONENTES BLADE

Los **componentes Blade** te permiten reutilizar bloques de código HTML de forma dinámica, similar a los `_partials`, pero con **propiedades personalizables** mediante variables o _slots_.

### 💡 ¿Cuándo usarlos?

Por ejemplo, si estás en la página `/about` y querés mostrar varias tarjetas (card1, card2, card3...) con distinto contenido, en lugar de duplicar el HTML, podés crear un **componente reutilizable** y pasarle los datos necesarios.

📁 Estructura recomendada
resources/
└── views/
└── layouts/
└── \_components/
└── card.blade.php

🧱 Ejemplo: `layouts/_components/card.blade.php`

---

```html
<div class="card">
    <img
        src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e"
        alt="Paisaje"
    />
    <div class="card-content">
        <h3>{{ $title }}</h3>
        <p>{{ $content }}</p>
        <a href="#" class="card-button">{{ $titlebutton }}</a>
    </div>
</div>
```

---

🧠 Cómo usarlo en una vista (por ejemplo `about.blade.php`)

---

```php
@component('_components.card')
@slot('title', 'Sobre mí')
@slot('content', 'Este
va a tener un contenido agradable')
@slot('titlebutton', 'Ver más')
@endcomponent
```

---

Podés duplicar el componente varias veces con diferentes valores:

---

```php
@component('_components.card')
 @slot('title', 'Misión')
 @slot('content','Nuestra misión es ofrecer la mejor calidad.')
 @slot('titlebutton', 'Leer más')
@endcomponent

@component('_components.card')
@slot('title', 'Visión')
@slot('content', 'Ser referentes en innovación y servicio.')
@slot('titlebutton', 'Conocer más')
@endcomponent
```

---

🎨 Sugerencia de estilos básicos (opcional)
Podés añadir este CSS en tu archivo public/assets/css/style.css:

---

```css
.card {
    border: 1px solid #ccc;
    border-radius: 10px;
    overflow: hidden;
    max-width: 300px;
    margin: 10px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}
```

---

### 🖼️ RECURSOS ESTÁTICOS En Laravel

los recursos estáticos (imágenes, CSS, JS, videos, etc.) se ubican en la carpeta public/. Esto permite que el navegador los acceda directamente desde la URL del proyecto.

public/ └── assets/ ├── img/ │ └── img.jpg └── css/ └── style.css

🧾 Uso en vistas Blade
Para incluir imágenes o archivos dentro de tus vistas, utilizá la función asset(), que genera la URL pública del archivo.

### 🖼️ Imagen en una vista:

---

```html
<img src="{{ asset('assets/img/img.jpg') }}" alt="Imagen de ecommerce" />
```

---

### 🎨 Hoja de estilo:

---

```html
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
```

---

### 🎬 Ejemplo con video:

---

```html
<video controls width="400">
    <source src="{{ asset('assets/videos/demo.mp4') }}" type="video/mp4" />
    Tu navegador no soporta el elemento de video.
</video>
```

---

### Configuracion a la capa de persistencia

Conectarse a la base de datos de posgreql. Vamos a .env y colocamos lo siguiente:

---

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=dbshopelectric
DB_USERNAME=postgres
DB_PASSWORD=

---

### Migrar estructura de tablas

Para Migrar las tablas que laravel nos da por defecto es con el siguiente comando:

---

php artisan migrate

---

### Crear una migracion

---

php artisan make:migration create_notes_table

---

Una vez creada la migracion nosotros podemos agregarle valores lo que va a tener mi modelo / schema ejemplo:

---

```php
 Schema::create('notes', function (Blueprint $table) {
     $table->id();
    $table->string("title", 255);
    $table->string("description", 255)->nullable();
    $table->boolean("done")->default(false);
    $table->timestamps();
    $table->integer("ejemplo");
    $table->unsignedInteger("aceptasolopositivos");
    $table->text("textosgrandes");
    $table->bigInteger("valorenterogrande");
    $table->float("valorflotante");
    $table->double("valorflotante");
    $table->enum("estados", ["admin", "editors", "customer"])
});

```

---

Siempre que escribamos una nueva migracion, o una nueva tabla ejecutar el comando php artisan make:migration xnombre

---

### Rollbacking

Suponete que ya migraste la tabla y se te olvido colocar un valor tenemos dos formas de hacerlo:

# Primera forma

Tirar para atras una migracion:

---

php artisan migrate:rollback

---

Y luego de eso ya podemos migrar nuevamente sin problema con los nuevos datos cambiados y modificados.

Tirar abajo todas las migraciones que hice:

---

php artisan migrate:reset

---

O especificandole el numero de la migracion o lote

---

php artisan migrate:rollback --batch-numeroLote

---

# Segunda forma

Esto sucede cuando tenemos tablas relacionadas entre si y nos interesa hacer mas migraciones

---

php artisan make:migration update_notes_table

---

Y en la migracion lo modificamos de esta manera:

---

    ```php
        public function up(): void
    {
       Schema::table("notes", function(Blueprint $table) {
            $table->string("author"); // esta seria el nuevo valor
            $table->dropColumn(["description"]); // y con drop column podemos borrar
       });
    }

    public function down(): void
    {
        Schema::dropColumn(["author"]);
    }

````

---

### Creacion de modelos
Para crear un modelo nosotros tenemos que hacer lo siguiente
si el nombre de la tabla es notes tiene que ser en mayuscula y en singular

---
php artisan make:model Note
---

Table nos sirve para hacer la vinculacion hacia el sistema de persistencia

---

```php
     protected $table = "notes"

````

---

Fillable nos va a indicar que tantos campos van a ser cumplimentados por ejemplo el id ya que el id es autoincrementable, por eso vamos a poner los otros valores title, description, done porque si se van a poder cumplimentar

---

```php
     protected $fillable = ["title", "description", "done"]

```

---

Guardded es lo contrario lo que vamos a proteger

---

```php
     protected $guarded = ["title", "description", "done"] //esto seria mas que opcional
```

---

Cast lo que hace es forzar que tipo de dato tiene que ser un campo por ejemplo la fecha

---

```php
     protected $casts =  [created_at => "date"]
```

---

Hidden nos va a servir para evitar que nosotros estemos entregando datos que no deben ser entregados hacemos una serializacion de contenido es decir vamos a ocultar datos cuando serialicemos ejemplo cuando tengamos que entregar la informacion de un usuario vamos a mostrar todo menos la contraseña

### Crear migracion y modelo al mismo tiempo

---

php artisan make:model Note -m

---

### Controlador

Para crear un nuevo controlador se hace de la siguiente forma:

---

php artisan make:controller NoteController

---

En el controlador vamos a poner lo siguiente de modo de ejemplo para entender como funciona:

---

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NoteController extends Controller
{
   public function PrimeraFuncion() {
        dd("vamos a ver que sale");
   }
}

```

---

En las rutas vamos a poner algo asi: importo el controlador, coloco el nombre del controlador indicando que es una clase, y luego el nombre del metodo

---

```php
use App\Http\Controllers\NoteController;
Route::get("/", [NoteController::class, 'PrimeraFuncion])->name("home");

```

---

Para mostrar una vista del controlador se hace de la siguiente manera:

---

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NoteController extends Controller
{
   public function PrimeraFuncion() {
      return view("public.index");
   }
}

```

---

### Consultar a los modelos |GET|

En el controlador para pasarle datos ejemplo todas las notas haremos lo siguiente:
compact es lo mismo que hacer esto $notes = Note::all("public.index", ["notes" => $notes])

---

```php
<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Note;

class NoteController extends Controller
{
   public function PrimeraFuncion() {
   $notes = Note::all(); // obtengo todas las notas

      return view("public.index", compact('notes'));
   }
}

```

---

Para pintar los datos en la vista hay que hacer lo siguiente:

### Directivas

### Foreach

Con el foreach voy a poder iterar cada elemento ya sea una lista de elementos

---

```php
<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Note;

class NoteController extends Controller
{
   public function PrimeraFuncion() {
   $notes = Note::all(); // obtengo todas las notas

      return view("public.index", compact('notes'));
   }
}

```

```php
@extends('layouts.layout')
@section('title', "Home")
@section("content")
<h1>Home</h1>
<img src="{{ asset("assets/img/img.jpg") }}" alt="imagen de eccommerce">

    @foreach ($notes as $note)
        <li>
            {{ $note->title }}
        </li>
    @endforeach

@endsection()
```

---

### Switch

---

```php

@switch($age)
    @case(18)
        <h2>Tiene 18 años</h2>
        @break
    @case(19)
        <h2>Tiene 19 años</h2>
        @break
    @case(20)
        <h2>Tiene 20 años</h2>
    @default
@endswitch

```

---

### If

o lo podemos hacer con el metodo isEmpty()

---

```php
  @if($notes->count() === 0)
    <h2>No hay datos</h2>

  @else
      @foreach ($notes as $note)
        <li>
            {{ $note->title }}
        </li>
    @endforeach
  @endif
@endsection()

```

---

### Forelse

Esta seria una mezcla entre el if y el foreach me agregaria el empty automaticamente

---

```php
  @forelse($notes as $note)
      <li>
            {{ $note->title }}
        </li>

  @empty
      <h2>No hay datos</h2>

    @endforelse

@endsection()

```

---

### Consultar a modelos |POST|

En rutas vamos agregar otro endpoint mas con su vista y todo

public / create.blade.php

---

```php
use App\Http\Controllers\NoteController;

Route::get("/create", [NoteController::class, "addNote"])->name("create");
```

---

En el controlador agregaremos la siguiente funcion:
En teoria lo que tiene que hacer es ir a la ruta /create esto me va a volver a redigir a la pagina principal y luego me tendria que cargar los dos usuarios que cree

---

```php
   public function addNote() {
      //Primera forma de crear notas o cualquier cosa
      $note = new Note();
      $note->title = "Cristian";
      $note->description = "Este va a ser un contenido";
      $note->done = true;

      $note->save();

      //Segunda forma de crear notas o cualquier cosa
      Note::create([
         "title" => "Tarea 1",
         "description" => "Esta va a ser la descripcion 1",
         "done" => true,
      ]);

      //redireccion a la pagina principal
      return redirect()->route("home");
   }
```

---

### Eloquent

Con where podemos hacer condiciones en este caso le estoy diciendo traeme las notas que ya esten realizadas

---

```php

 $notes = Note::where("done", true);

```

---

## Se puede ademas con > | < | >= | <= | === | ==!

```php

 $notes = Note::where("age", ">" 17);

```

---

Se puede con multiple where diciendole traeme los mayores a 17 y los que se llamen cristian

---

```php

 $notes = Note::where("age", ">" 17).where("name", "===", "Cristian")

```

---

### Or

Esta instrucion esta diciendo o una condicion o la otra

---

```php

 $notes = Note::where("age", ">" 17).orWhere("name", "===", "Cristian")

```

---

### OrderBy

Esta instrucion ordena valores enteros

---

```php

 $notes = Note::where("age", ">" 17).orderby("age", "asc")->get()

```

---

### Limit

Traeme 5 resultados pero saltate los 10 primeros

---

```php

 $notes = Note::where("age", ">" 17).limit(5, 10)->get()

```

---

### Buscar un unico usuario

---

```php

 $notes = Note::where("age", ">" 17).find()->get()

```

---

### Sql raw

## Con esta consulta estamos seleccionando solo las notas que estan realizadas

```php
use DB
$dune = true
 $notes = DB::select(DB::raw("SELECT * FROM notes WHERE dune='$dune'"))
```

---

Con esta consulta me permite insertar datos

---

```php
use DB
 $notes = DB::select(DB::raw("INSET INTO notes ...."))
```

---
