<div class="modal fade" id="modal-toggle-{{$reg->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog">
        <div class="modal-content {{ $reg->activo ? 'bg-warning' : 'bg-success' }}">
            <form action="{{route('usuarios.toggle', $reg->id)}}" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h3 class="modal-title">{{$reg->activo ? ' Desactivar ' : ' Activar' }} Registro</h4>
                </div>
                <div class="modal-body">
                    ¿Usted desea {{$reg->activo ? ' desactivar ' : ' activar' }} al Usuario {{$reg->name}}?
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-outline-light">{{$reg->activo ? ' Desactivar ' : ' Activar' }}</button>
                </div>
            </form>
        </div>
    </div>
</div>