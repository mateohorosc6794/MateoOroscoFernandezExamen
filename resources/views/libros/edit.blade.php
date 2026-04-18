@extends('adminlte::page')

@section('content')

<form action="{{ route('libros.update',$libro->id) }}" method="POST" enctype="multipart/form-data">
@csrf
@method('PUT')

<input name="titulo" value="{{ $libro->titulo }}" class="form-control"><br>

<select name="genero_literario" class="form-control">
    <option {{ $libro->genero_literario=='Novela'?'selected':'' }}>Novela</option>
    <option {{ $libro->genero_literario=='Poesía'?'selected':'' }}>Poesía</option>
    <option {{ $libro->genero_literario=='Ciencia'?'selected':'' }}>Ciencia</option>
    <option {{ $libro->genero_literario=='Historia'?'selected':'' }}>Historia</option>
</select><br>

<input name="autor" value="{{ $libro->autor }}" class="form-control"><br>
<input name="editorial" value="{{ $libro->editorial }}" class="form-control"><br>

<input type="file" name="foto_portada"><br>

<button class="btn btn-primary">Actualizar</button>
</form>

@endsection