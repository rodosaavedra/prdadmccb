@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1> Módulo {{ $modulo }} </h1>
    </section>
@stop

@section('content')
    <h4 class="text-gray">{{ $mensaje }}</h4>
@stop