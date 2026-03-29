@extends('include.admin-header', ['activePage' => 'users'])
@section('container')
    <div class="layout-page">
        <style>
           
        </style>
        <div class="content-wrapper" style="justify-content: flex-start">
            <div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
                <h5>Detail Simulasi Inventori</h5>
            </div>

            <div class="d-flex justify-content-center align-item-center" style="height: 50%; margin: 50px 150px 50px 150px">
                <div class="card" style="width:100%">
                    <div class="col-12 p-4">
                        <div class="content-header mb-3">
                            <h5 id="title-form" class="mb-0">Informasi Simulasi</h5>
                        </div>
                        <hr />
                        <div class="row my-4">
                            <div class="col-6">Kebutuhan Simulasi</div>
                            <div class="col-6">: {{$data->purpose}}</div>
                        </div>
                        <div class="row my-4">
                            <div class="col-6">Tanggal Dibuat</div>
                            <div class="col-6">: {{date_format($data->created_at, "d M Y")}}</div>
                        </div>
                        <div class="row my-4">
                            <div class="col-6">Nama PIC</div>
                            <div class="col-6">: {{$data->pic}}</div>
                        </div>
                        <div class="row my-4">
                            <div class="col-6">Link Excel Simulasi</div>
                            <div class="col-6">: 
                                <a target='_blank' href='/simulation/lookup-excel/{{$data->id}}' > Lihat Excel </a>    
                            </div>
                        </div>
                    </div>
                    <div class="card mt-5">
                        <div class="card-content collapse show" aria-expanded="true">
                            <div class="card-body">
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-secondary btn-delete" style="margin-right:24px">Hapus <i class="ti ti-trash"></i></button>
                                    <button type="submit" class="btn btn-info btn-edit" data-id="{{ $data->id }}" >Ubah <i class="ti ti-pencil"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
                    
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteUser" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="margin-top: 20%">
                <div class="modal-header">
                    <h2 class="modal-title mx-auto">Konfirmasi Hapus</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="deleteForm" action="/simulation/{{ $data->id }}/delete" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menghapus simulasi ini?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                        <button type="submit" class="btn btn-danger">Iya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
<script>
$(function() {
    $('.btn-edit').click(function() {
        const id = $(this).attr('data-id');

        window.location = `/simulation/${id}/edit`;
    });
    $('.btn-delete').click(function() {
            $('#deleteUser').modal('show');
        })
    });
</script>
@endsection
