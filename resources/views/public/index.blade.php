@extends('layouts.layout')
@section('title', "Home")
@section("content")
    <h1>Home</h1>
    <img src="{{ asset("assets/img/img.jpg") }}" alt="imagen de eccommerce">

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


    
