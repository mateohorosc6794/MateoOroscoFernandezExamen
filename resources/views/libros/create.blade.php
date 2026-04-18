@extends('adminlte::page')

@section('content')

<form action="{{ route('admin.libros.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<input name="titulo" class="form-control" placeholder="Título"><br>

<select name="genero_literario" class="form-control">
    <option>Novela</option>
    <option>Poesía</option>
    <option>Ciencia</option>
    <option>Historia</option>
</select><br>

<input name="autor" class="form-control" placeholder="Autor"><br>
<input name="editorial" class="form-control" placeholder="Editorial"><br>

<input type="file" name="foto_portada"><br>

<button class="btn btn-success">Guardar</button>
</form>

@endsection