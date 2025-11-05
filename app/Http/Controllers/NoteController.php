<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Note;
use DB;

class NoteController extends Controller
{
   public function PrimeraFuncion() {
   $notes = Note::all(); // obtengo todas las notas

      return view("public.index", compact("notes"));
   }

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
}
