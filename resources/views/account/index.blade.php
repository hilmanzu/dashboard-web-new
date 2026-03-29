@extends('include.admin-header', ['activePage' => 'account'])
@section('container')
    <div class="layout-page">
        <style>
            .avatar img {
                border-radius: 100px;
                object-fit: cover;
            }

            .tab-content {
                background: #F8F7FA !important;
                padding: 0;
            }
        </style>
        <div class="content-wrapper" style="justify-content: flex-start">
            <div class="py-4 px-4 row" style="background-color: white;border-bottom-width: 1">
                <div class="col-6">
                    <h5>Pengaturan Akun</h5>
                </div>
                <div class="col-6 float-end text-end">
                    <button id="btnclose" type="button" class="btn-close"></button>
                </div>
            </div>

            <ul class="nav nav-tabs" id="myTab" role="tablist" style="justify-content: center">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home"
                            type="button" role="tab" aria-controls="home" aria-selected="true">Informasi Pengguna
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile"
                            type="button" role="tab" aria-controls="profile" aria-selected="false">Informasi Akun
                    </button>
                </li>
            </ul>
            <div class="tab-content" id="myTabContent">
                @include('include.flash-message')
                <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                    <form class="mt-4 needs-validation" action="{{route('account.update_info')}}" method="post" enctype="multipart/form-data"
                        novalidate>
                          @csrf
                        <div class="card mx-5">
                            <div class="card-content collapse show" aria-expanded="true">
                                <div class="card-body">
                                    <div class="d-flex flex-column justify-content-center align-items-center">
                                        <div class="avatar mb-2 changePhoto" style="width: 124px; height: 124px;">
                                            <img id="img_profile_photo" 
                                                src="{{$user->profile_picture != null ? asset('storage/profile/'.$user->profile_picture) : asset('images/user-placeholder.png') }}" 
                                                alt="avatar" width="124" height="124"
                                            />
                                        </div>
                                        <a href="#" class="changePhoto">Ubah Foto</a>
                                        <input type="file" name="profile_picture" accept=".jpg,.jpeg,.png" class="form-control d-none" id="photo" aria-describedby="photo">
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label for="first_name" class="form-label">Nama Depan</label>
                                                <input required type="text" class="form-control" id="first_name"
                                                       aria-describedby="first_name" name="first_name"
                                                       value="{{ $user->first_name }}">
                                                <div class="invalid-feedback">Field cannot be blank.</div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label for="last_name" class="form-label">Nama Belakang</label>
                                                <input required type="text" class="form-control" id="last_name"
                                                       aria-describedby="last_name" name="last_name"
                                                       value="{{ $user->last_name }}">
                                                <div class="invalid-feedback">Field cannot be blank.</div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label for="phone_number" class="form-label">Nomor Telepon</label>
                                                <input required type="text" class="form-control" id="phone_number"
                                                       aria-describedby="phone_number" name="phone_number"
                                                       value="{{ $user->userInfo->phone_number }}">
                                                <div class="invalid-feedback">Field cannot be blank.</div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label for="type" class="form-label">Tipe Pengguna</label>
                                                <input type="text" class="form-control" id="type"
                                                       aria-describedby="type" name="user_type" value="{{ $type }}"
                                                       disabled>
                                                <input type="hidden" value="{{$user->userInfo->type}}" name="type"/>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label for="address" class="form-label">Alamat</label>
                                                <textarea required class="form-control" id="address" aria-describedby="address"
                                                          name="address">{{ $user->userInfo->address }}</textarea>
                                                    <div class="invalid-feedback">Field cannot be blank.</div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3">
                                                @if($user->userInfo->type == 1)
                                                  <label for="duty_id" class="form-label">
                                                      {{$user->userInfo->type == 1 ? 'Jabatan' : 'Perusahaan'}}
                                                  </label>
                                                  <select class="form-control" id="duty_id" aria-describedby="duty_text"
                                                          name="duty_id" value="{{ $duty }}" disabled>
                                                      <option value="{{ $duty }}">{{ $duty }}</option>
                                                  </select>
                                                  <input type="hidden" value="{{$user->userInfo->duty_id}}" name="duty_id"/>
                                                @elseif($user->userInfo->type == 2)
                                                  <label for="duty_id" class="form-label">
                                                     Perusahaan
                                                  </label>
                                                  <input type="text" class="form-control" value="{{$user->company->name}}" name="company_id" disabled/>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label for="division_id" class="form-label">Divisi</label>
                                                <select class="form-control" id="division_id"
                                                        aria-describedby="division_id" name="division_text"
                                                        value="{{ $division }}" disabled>
                                                    <option
                                                        value="{{ $division }}">{{ $division }}</option>
                                                </select>
                                                <input type="hidden" value="{{$user->userInfo->division_id}}" name="division_id"/>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label for="department_id" class="form-label">Departemen</label>
                                                <select class="form-control" id="department_id"
                                                        aria-describedby="department_id" name="department_text"
                                                        value="{{ $department }}" disabled>
                                                    <option
                                                        value="{{ $department }}">{{ $department }}</option>
                                                </select>
                                                <input type="hidden" value="{{$user->userInfo->department_id}}" name="department_id"/>
                                            </div>
                                        </div>

                                        @if($user->userInfo->type != 2)
                                            <div class="col-6">
                                                <div class="mb-3">
                                                    <label for="signature" class="form-label">Tandatangan</label>
                                                    <br/>
                                                    @if($user->signature != null) 
                                                        <img style="cursor: pointer; width: 25%" id="img_signature" class="signatureEvent" src="{{asset('storage/signature/'.$user->signature)}}" />
                                                        <input type="file" class="form-control d-none" id="signature"
                                                        aria-describedby="signature" name="signature" accept=".jpg,.jpeg,.png">
                                                    @else 
                                                        <img style="cursor: pointer; width: 25%" id="img_signature" class="signatureEvent d-none"/>
                                                        <input type="file" class="form-control" id="signature" aria-describedby="signature" name="signature" accept=".jpg,.jpeg,.png">
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card mt-5">
                            <div class="card-content collapse show" aria-expanded="true">
                                <div class="card-body">
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" class="btn btn-info">Simpan</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                    <form class="mt-4" action="{{ route('account.update_password') }}" method="post" id="storeSupplyProjection" enctype="multipart/form-data">
                        @csrf
                        <div class="card mx-5">
                            <div class="card-content collapse show" aria-expanded="true">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label for="email" class="form-label">Email Pengguna</label>
                                                <input type="text" class="form-control" id="email"
                                                       aria-describedby="email" name="email" value="{{ $user->email }}"
                                                       disabled>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label for="exampleInputEmail1" class="form-label">Password</label>
                                                <br/>
                                                <button
                                                    type="button"
                                                    class="btn btn-info"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modal-change-password"
                                                >
                                                    Ganti Password
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    <div class="modal fade" id="modal-change-password" tabindex="-1" aria-hidden="true">
                        <form class="mt-4 needs-validation" action="{{ route('account.update_password') }}" method="post" enctype="multipart/form-data"
                            novalidate
                        >
                            @csrf
                            <div class="modal-dialog">
                                <div class="modal-content" style="margin-top: 20%">
                                    <div class="modal-header">
                                        <h2 class="modal-title">Ganti Password</h2>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="old_password" class="form-label" for="old_password">Password Lama</label>
                                            <input type="password" class="form-control" id="old_password"
                                                   aria-describedby="old_password" name="old_password" required />
                                            <div class="invalid-feedback">Please enter your old password.</div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="password" class="form-label">Password Baru</label>
                                            <input type="password" class="form-control" id="password"
                                                   aria-describedby="password" name="password" required>
                                            <div class="invalid-feedback">Please enter your new password.</div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="confirmation_password" class="form-label">Konfirmasi Password
                                                Baru</label>
                                            <input type="password" class="form-control" id="confirmation_password"
                                                   aria-describedby="confirmation_password"
                                                   name="confirmation_password" required>
                                            <div class="invalid-feedback">Please enter the confirmation password.</div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            Batakan
                                        </button>
                                        <button type="submit" class="btn btn-info">Simpan</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(function() {
            $(".changePhoto").click(function() {
                $("#photo").trigger('click')
            })

            $(".signatureEvent").click(function() {
                $("#signature").trigger('click')
            })

            $("#photo").change(function(){
                var input = this;
                var url = $(this).val();
                var ext = url.substring(url.lastIndexOf('.') + 1).toLowerCase();
                if (input.files && input.files[0]&& (ext == "png" || ext == "jpeg" || ext == "jpg")) 
                {
                    var reader = new FileReader();

                    reader.onload = function (e) {
                    $('#img_profile_photo').attr('src', e.target.result);
                    }
                reader.readAsDataURL(input.files[0]);
                }
            })

            $("#signature").change(function(){
                var input = this;
                var url = $(this).val();
                var ext = url.substring(url.lastIndexOf('.') + 1).toLowerCase();
                if (input.files && input.files[0]&& (ext == "png" || ext == "jpeg" || ext == "jpg")) 
                {
                    var reader = new FileReader();

                    reader.onload = function (e) {
                    $('#img_signature').attr('src', e.target.result)
                    $('#img_signature').removeClass('d-none')
                    $('#signature').addClass('d-none')
                    }
                reader.readAsDataURL(input.files[0]);
                }
            })

            $("#btnclose").click(function() {
                window.location = `/dashboard`
            });
            
        });
        
    </script>
@endsection


