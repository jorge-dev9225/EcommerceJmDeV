<div class="modal fade" id="modal-estado-{{$reg->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog">
        <div class="modal-content bg-warning">
            <form action="{{route('pedidos.cambiar.estado', $reg->id)}}" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h3 class="modal-title">Cambiar estado del pedido numero #{{$reg->id}}</h4>
                </div>
                <div class="modal-body">
                    <p>Seleccione el nuevo estado:</p>
                    <div class="form-group">
                        <select name="estado" class="form-control">
                            @can('pedido-anulate')
                                <option value="enviado">Enviado</option>
                                <option value="anulado">Anulado</option>
                            @endcan
                            @can('pedido-cancel')
                                <option value="cancelado">Cancelado</option>
                            @endcan
                        </select>

                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-outline-light">Cambiar Estado</button>
                </div>
            </form>
        </div>
    </div>
</div>