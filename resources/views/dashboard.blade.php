@extends('plantilla.app')
@section('contenido')
    <div class="app-content">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title">Dashboard</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            @if (Session::has('mensaje'))
                                <div class="alert alert-info alert-dismissible fade show mt-2">
                                    {{Session::get('mensaje')}}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                        </div>
                        <!-- /.card-body -->
                        <div class="card-footer clearfix">
                        </div>
                    </div>
                    <!-- /.card -->
                    <!-- /.card -->
                </div>
                <!-- /.col -->
                <!-- /.col -->
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Activar elementos
            document.getElementById('mnuDashboard').classList.add('active');

            // Manejar clicks en los menús
            const menus = ['mnuSeguridad', 'mnuAlmacen', 'itemRole'];

            menus.forEach(menuId => {
                const trigger = document.querySelector(`#${menuId} > a.nav-link`);
                if (trigger) {
                    trigger.addEventListener('click', (e) => {
                        e.preventDefault();
                        document.getElementById(menuId).classList.toggle('menu-open');
                    });
                }
            });
        });
    </script>
@endpush