@extends('layouts.layout')
@section('title', "Sobre mi")
@section("content")
    <h1>Sobre x cosa</h1>
    @component("_components.card")
        @slot("title", "Sobre mi")
        @slot("content", "Este va a tener un contenido agradable")
        @slot("titlebutton", "Ver mas")
    @endcomponent
@endsection()
    
