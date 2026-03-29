@extends('include.admin-header', ['activePage' => 'users'])
@section('container')
    <div class="layout-page">
        <style>
            .avatar img {
                border-radius: 100px;
            }
            .tab-content {
                background: #F8F7FA !important;
                padding: 0;
            }
        </style>
        <div class="content-wrapper" style="justify-content: flex-start">
            <div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
                <h5>Detail Manajemen Pengguna</h5>
            </div>
            <ul class="nav nav-tabs" id="myTab" role="tablist" style="justify-content: center">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true">Informasi Pengguna</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">Akun Pengguna</button>
                </li>
            </ul>
            <div class="tab-content mt-5" id="myTabContent">
                <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                    <div class="card mx-5">
                        <div class="card-content collapse show" aria-expanded="true">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-3">
                                        <p for="first_name">Nama Depan</p>
                                    </div>
                                    <div class="col-9">
                                        <p for="first_name">: {{ $user->first_name }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">
                                        <p for="first_name">Nama Belakang</p>
                                    </div>
                                    <div class="col-9">
                                        <p for="first_name">: {{ $user->last_name }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">
                                        <p for="first_name">Nomor Telepon</p>
                                    </div>
                                    <div class="col-9">
                                        <p for="first_name">: {{ $user->userInfo->phone_number }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">
                                        <p for="first_name">Alamat</p>
                                    </div>
                                    <div class="col-9">
                                        <p for="first_name">: {{ $user->userInfo->address }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">
                                        <p for="first_name">Tipe Pengguna</p>
                                    </div>
                                    <div class="col-9">
                                        <p for="first_name">: {{ $type }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">
                                        <p for="first_name">{{$user->userInfo->type == 1 ? 'Jabatan' : "Perusahaan"}}</p>
                                    </div>
                                    <div class="col-9">
                                        <p for="first_name">: {{ $duty }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">
                                        <p for="first_name">Divisi</p>
                                    </div>
                                    <div class="col-9">
                                        <p for="first_name">: {{ $division }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">
                                        <p for="first_name">Departemen</p>
                                    </div>
                                    <div class="col-9">
                                        <p for="first_name">: {{ $department }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mt-5">
                        <div class="card-content collapse show" aria-expanded="true">
                            <div class="card-body">
                                <div class="d-flex justify-content-end">
                                    <button type="button" class="btn btn-secondary btn-delete" style="margin-right:24px">
                                        Hapus
                                        <i class="ti ti-trash"></i>
                                    </button>
                                    <button type="button" class="btn btn-info btn-edit" data-id="{{ $user->id }}">
                                        Ubah
                                        <i class="ti ti-pencil"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                    <div class="card mx-5">
                        <div class="card-content collapse show" aria-expanded="true">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-3">
                                        <p for="first_name">Email</p>
                                    </div>
                                    <div class="col-9">
                                        <p for="first_name">: {{ $user->email }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">
                                        <p for="first_name">Password</p>
                                    </div>
                                    <div class="col-9">
                                        <p for="first_name">: ******</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mt-5">
                        <div class="card-content collapse show" aria-expanded="true">
                            <div class="card-body">
                                <div class="d-flex justify-content-end">
                                    <button type="button" class="btn btn-secondary btn-delete" style="margin-right:24px">
                                        Hapus
                                        <i class="ti ti-trash"></i>
                                    </button>
                                    <button type="button" class="btn btn-info btn-edit" data-id="{{ $user->id }}">
                                        Ubah
                                        <i class="ti ti-pencil"></i>
                                    </button>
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
                <form id="deleteForm" action="/users/{{ $user->id }}/delete" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menghapus user ini?</p>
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

        window.location = `/users/${id}/edit`;
    });
    $('.btn-delete').click(function() {
            $('#deleteUser').modal('show');
        })
    });
</script>
@endsection
