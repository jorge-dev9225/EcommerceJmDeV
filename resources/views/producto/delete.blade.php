<div class="modal fade" id="modal-eliminar-{{$reg->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog">
        <div class="modal-content bg-danger">
            <form action="{{route('productos.destroy', $reg->id)}}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h3 class="modal-title">Eliminar Registro</h4>
                </div>
                <div class="modal-body">
                    ¿Usted desea eliminar al Usuario {{$reg->name}}?
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-outline-light">Eliminar</button>
                </div>
            </form>
        </div>
    </div>
</div>