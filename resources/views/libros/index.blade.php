@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Datos de una libreria</h1>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div id="librosContent">
    <button class="btn btn-success mb-3" id="btnRegistrarLibro">Registrar Libro</button>

    <!-- Tabla de libros registrados -->
    <div class="card mt-4">
        <div class="card-header bg-primary text-white">
            Libros Registrados
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Género</th>
                        <th>Autor</th>
                        <th>Editorial</th>
                        <th>Portada</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($libros as $libro)
                        <tr>
                            <td>{{ $libro->titulo }}</td>
                            <td>{{ $libro->genero_literario }}</td>
                            <td>{{ $libro->autor }}</td>
                            <td>{{ $libro->editorial }}</td>
                            <td>
                                @if($libro->foto_portada)
                                    <img src="{{ asset('storage/' . $libro->foto_portada) }}" alt="Portada" width="50">
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.libros.edit', $libro->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fa fa-edit"></i> Editar
                                </a>
                                <form action="{{ route('admin.libros.destroy', $libro->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este libro?')">
                                        <i class="fa fa-trash"></i> Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No hay libros registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="formRegistrarLibro" style="display: none;">
    <div class="card mt-4">
        <div class="card-header bg-primary text-white">
            <strong>Registro de un nuevo libro</strong>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.libros.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="foto_portada">Portada</label>
                    <input type="file" name="foto_portada" class="form-control" id="inputFotoPortada">
                    <div class="mt-2">
                        <img id="previewFotoPortada" src="#" alt="Vista previa" style="display:none; max-width:100%; max-height:120px; border:1px solid #ccc;" />
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="titulo"><i class="fa fa-book"></i> Título</label>
                    <input name="titulo" class="form-control" placeholder="Título">
                    <div class="mt-3">
                        <label for="editorial"><i class="fa fa-building"></i> Editorial</label>
                        <input name="editorial" class="form-control" placeholder="Editorial">
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="genero_literario"><i class="fa fa-tags"></i> Género Literario</label>
                    <select name="genero_literario" class="form-control">
                        <option>Novela</option>
                        <option>Poesía</option>
                        <option>Ciencia</option>
                        <option>Historia</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="autor"><i class="fa fa-user"></i> Autor</label>
                    <input name="autor" class="form-control" placeholder="Autor">
                </div>
            </div>
            <div class="d-flex justify-content-start gap-2 mt-3">
                <button type="button" class="btn btn-secondary mr-2" id="btnCancelarRegistro">&#8592; Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Guardar</button>
            </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('btnRegistrarLibro').addEventListener('click', function() {
        document.getElementById('librosContent').style.display = 'none';
        document.getElementById('formRegistrarLibro').style.display = 'block';
    });
    document.getElementById('btnCancelarRegistro').addEventListener('click', function() {
        document.getElementById('formRegistrarLibro').style.display = 'none';
        document.getElementById('librosContent').style.display = 'block';
        document.getElementById('inputFotoPortada').value = '';
        document.getElementById('previewFotoPortada').style.display = 'none';
    });
    document.getElementById('inputFotoPortada').addEventListener('change', function(event) {
        const [file] = event.target.files;
        const preview = document.getElementById('previewFotoPortada');
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.src = '#';
            preview.style.display = 'none';
        }
    });
</script>

@endsection