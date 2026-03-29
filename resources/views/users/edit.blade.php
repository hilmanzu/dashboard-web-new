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

      .hidden {
        display: none !important;
      }
    </style>
    <div class="content-wrapper" style="justify-content: flex-start">
      <div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
        <h5>Edit Manajemen Pengguna</h5>
      </div>
      <ul class="nav nav-tabs" id="myTab" role="tablist" style="justify-content: center">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true">Informasi Pengguna</button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">Akun Pengguna</button>
        </li>
      </ul>
      <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
          <form action="/users/{{ $user->id }}/edit-info" method="post" enctype="multipart/form-data" class="mt-4 needs-validation" novalidate style="margin-bottom: 200px">
            @csrf
            <input type="hidden" class="form-control" id="id" aria-describedby="id" name="id" required value="{{ $user->id }}">
            <div class="card mx-5">
              <div class="card-content collapse show" aria-expanded="true">
                <div class="card-body">
                  <div class="row step-1">
                    <div class="col-6">
                      <div class="mb-3">
                        <label for="first_name" class="form-label">Nama Depan <span class="required">*</span></label>
                        <input type="text" class="form-control" id="first_name" aria-describedby="first_name" name="first_name" required value="{{ $user->first_name }}">
                        <div class="invalid-feedback">Harus diisi.</div>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="mb-3">
                        <label for="last_name" class="form-label">Nama Belakang <span class="required">*</span></label>
                        <input type="text" class="form-control" id="last_name" aria-describedby="last_name" name="last_name" required value="{{ $user->last_name }}">
                        <div class="invalid-feedback">Harus diisi.</div>
                      </div>
                    </div>
                  </div>
                  <div class="row step-1">
                    <div class="col-12">
                      <div class="mb-3">
                        <label for="phone_number" class="form-label">Nomor Telepon<span class="required">*</span></label>
                        <input required type="text" class="form-control" id="phone_number" aria-describedby="phone_number" name="phone_number" value="{{ $user->userInfo->phone_number }}">
                        <div class="invalid-feedback">Harus diisi.</div>
                      </div>
                    </div>
                  </div>
                  <div class="row step-1">
                    <div class="col-12">
                      <div class="mb-3">
                        <label for="address" class="form-label">Alamat<span class="required">*</span></label>
                        <textarea required class="form-control" id="address" aria-describedby="address" name="address">{{ $user->userInfo->address }}</textarea>
                        <div class="invalid-feedback">Harus diisi.</div>
                      </div>
                    </div>
                  </div>
                  <div class="row step-1">
                    <div class="col-12">
                      <div class="mb-3">
                        <label for="type" class="form-label">Tipe Pengguna <span class="required">*</span></label>
                        <br />
                        <div class="form-check form-check-inline">
                          <input class="form-check-input" type="radio" name="type" id="type1" value="1" {{ $user->userInfo->type == 1 ? 'checked' : '' }} required>
                          <label class="form-check-label" for="type1">
                            Internal
                          </label>
                          <div class="invalid-feedback">Harus diisi.</div>
                        </div>
                        <div class="form-check form-check-inline">
                          <input class="form-check-input" type="radio" name="type" id="type2" value="2" {{ $user->userInfo->type == 2 ? 'checked' : '' }} required>
                          <label class="form-check-label" for="type2">
                            External
                          </label>
                          <div class="invalid-feedback">Harus diisi.</div>
                        </div>
                      </div>
                    </div>
                    <div class="row step-1">
                      <div class="col-12 col-md-4">
                        <div class="mb-3">
                          <label for="duty" class="form-label"><span id="label_duty">Jabatan</span> <span class="required">*</span></label>
                          @if ($user->userInfo->type == 2)
                            <input type="text" class="form-control" id="duty-input" aria-describedby="duty" name="duty" value="{{ $user->company->name }}" disabled>
                            <select required class="form-control" id="duty-select" aria-describedby="duty" name="duty_id">
                              @foreach ($duties as $duty)
                                <option value="{{ $duty->id }}">{{ $duty->name }}</option>
                              @endforeach
                            </select>
                          @else
                            <input type="text" class="form-control" id="duty-input" aria-describedby="duty" name="duty" value="{{ $duty ?? '' }}">
                            <select required class="form-control" id="duty-select" aria-describedby="duty" name="duty_id">
                              @foreach ($duties as $duty)
                                <option {{ $duty->id == $user->userInfo->duty_id ? 'selected' : '' }} value="{{ $duty->id }}">{{ $duty->name }}</option>
                              @endforeach
                            </select>
                          @endif
                          <div class="invalid-feedback">Harus diisi.</div>
                        </div>
                      </div>
                      <div class="col-12 col-md-4">
                        <div class="mb-3">
                          <label for="division" class="form-label">Divisi</label>
                          @if ($user->userInfo->type == 2)
                            <input type="text" class="form-control" id="division-input" aria-describedby="division" name="division" value="{{ $division }}">
                            <select class="form-control " id="division-select" aria-describedby="division" name="division_id">
                              @foreach ($divisions as $division)
                                <option value="{{ $division->id }}">{{ $division->name }}</option>
                              @endforeach
                            </select>
                          @else
                            <input type="text" class="form-control" id="division-input" aria-describedby="division" name="division" value="{{ $division ?? '' }}">
                            <select class="form-control " id="division-select" aria-describedby="division" name="division_id">
                              <option value="">-</option>
                              @foreach ($divisions as $division)
                                <option {{ $division->id == $user->userInfo->division_id ? 'selected' : '' }} value="{{ $division->id }}">{{ $division->name }}</option>
                              @endforeach
                            </select>
                          @endif
                          <div class="invalid-feedback">Harus diisi.</div>
                        </div>
                      </div>
                      <div class="col-12 col-md-4">
                        <div class="mb-3">
                          <label for="department" class="form-label">Departemen</label>
                          @if ($user->userInfo->type == 2)
                            <input type="text" class="form-control" id="department-input" aria-describedby="department" name="department" value="{{ $department }}">
                            <select class="form-control" id="department-select" aria-describedby="department" name="department_id">
                              @foreach ($departments as $department)
                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                              @endforeach
                            </select>
                          @else
                            <input type="text" class="form-control" id="department-input" aria-describedby="department" name="department">
                            <select class="form-control" id="department-select" aria-describedby="department" name="department_id" value="{{ $department ?? '' }}">
                              <option value="">-</option>
                              @foreach ($departments as $department)
                                <option {{ $department->id == $user->userInfo->department_id ? 'selected' : '' }} value="{{ $department->id }}">{{ $department->name }}</option>
                              @endforeach
                            </select>
                          @endif
                          <div class="invalid-feedback">Harus diisi.</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="card mt-5" style="position: fixed;bottom:0; left: 0; right: 0;">
              <div class="card-content collapse show" aria-expanded="true">
                <div class="card-body">
                  <div class="d-flex justify-content-end">
                    <button type="button" class="btn btn-secondary btn-cancel" style="margin-right: 24px">Batalkan</button>
                    <button type="submit" class="btn btn-info">
                      Simpan
                      <i class="ti ti-device-floppy"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
          <form action="/users/{{ $user->id }}/edit-account" method="post" enctype="multipart/form-data" class="mt-4 needs-validation" novalidate style="margin-bottom: 200px">
            @csrf
            <div class="card mx-5">
              <div class="card-content collapse show" aria-expanded="true">
                <div class="card-body">
                  <div class="row">
                    <div class="col-6">
                      <div class="mb-3">
                        <label for="email" class="form-label">Email Pengguna <span class="required">*</span></label>
                        <input type="text" class="form-control" id="email" aria-describedby="email" name="email" required value="{{ $user->email }}">
                        <div class="invalid-feedback">Harus diisi.</div>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Password</label>
                        <br />
                        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#modal-change-password">
                          Ganti Password
                        </button>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-12 col-md-6">
                      <div class="mb-3">
                        <label for="menu" class="form-label">Hak akses <span class="required">*</span></label>
                        @if ($user->userInfo->type == 1)
                          <div id="menu-internal">
                            @foreach ($menu_internal as $menu)
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="menu[]" id="internal-{{ $menu->id }}" value="{{ $menu->id }}" {{ in_array($menu->id,$user->userMenu()->pluck('menu_id')->toArray())? 'checked': '' }}>
                                <label class="form-check-label" for="internal-{{ $menu->id }}">
                                  {{ $menu->name }}
                                </label>
                              </div>
                            @endforeach
                            <div class="invalid-feedback">Harus diisi.</div>
                          </div>
                        @else
                          <div id="menu-external">
                            @foreach ($menu_external as $menu)
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="menu[]" id="internal-{{ $menu->id }}" value="{{ $menu->id }}" {{ in_array($menu->id,$user->userMenu()->pluck('menu_id')->toArray())? 'checked': '' }}>
                                <label class="form-check-label" for="internal-{{ $menu->id }}">
                                  {{ $menu->name }}
                                </label>
                              </div>
                            @endforeach
                            <div class="invalid-feedback">Harus diisi.</div>
                          </div>
                        @endif
                      </div>
                    </div>
                    <div class="col-12 col-md-6">
                      <div class="mb-3">
                        <label for="dashboard" class="form-label">Akses Dashboard Main Page</label>
                        <div id="dashboard">
                          <?php $keys = array_keys($dashboardAccess);?>
                          @for ($i = 0; $i < count($dashboardAccess); $i++)
                            <ul class="list-unstyled">
                              <li>
                                <span class="fw-bold">{{ucwords($keys[$i])}}</span>
                                <ul class="mx-4 list-unstyled">
                                  @for ($j = 0; $j < count($dashboardAccess[$keys[$i]]); $j++)
                                    <div class="form-check">
                                      <input class="form-check-input" type="checkbox" name="dashboardAccess[]" id="dashboardAccess-{{ $dashboardAccess[$keys[$i]][$j]['name'] }}" value="{{ $dashboardAccess[$keys[$i]][$j]['name'] }}" {{ in_array($dashboardAccess[$keys[$i]][$j]['name'], $userDashboardAccess)? 'checked': '' }}>
                                      <label class="form-check-label" for="dashboardAccess-{{ $dashboardAccess[$keys[$i]][$j]['name'] }}">
                                        {{ $dashboardAccess[$keys[$i]][$j]['label'] }}
                                      </label>
                                    </div>
                                  @endfor
                                </ul>
                              </li>
                            </ul>
                          @endfor
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="card mt-5" style="position: fixed;bottom:0; left: 0; right: 0;">
              <div class="card-content collapse show" aria-expanded="true">
                <div class="card-body">
                  <div class="d-flex justify-content-end">
                    <button type="button" class="btn btn-secondary btn-cancel" style="margin-right: 24px">Batalkan</button>
                    <button type="submit" class="btn btn-info">
                      Simpan
                      <i class="ti ti-device-floppy"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </form>
          <div class="modal fade" id="modal-change-password" tabindex="-1" aria-hidden="true">
            <form id="form-update-password">
              @csrf
              <div class="modal-dialog">
                <div class="modal-content" style="margin-top: 20%">
                  <div class="modal-header">
                    <h2 class="modal-title">Ganti Password</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <div class="mb-3">
                      <label for="password" class="form-label">Password Baru</label>
                      <input type="password" class="form-control" id="password" aria-describedby="password" name="password" required>
                      <div class="invalid-feedback" data-id="#password"></div>
                    </div>
                    <div class="mb-3">
                      <label for="confirmation_password" class="form-label">Konfirmasi Password
                        Baru</label>
                      <input type="password" class="form-control" id="confirmation_password" aria-describedby="confirmation_password" name="confirmation_password" required>
                      <div class="invalid-feedback" data-id="#confirmation_password"></div>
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
@endsection

@section('javascript')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script type="text/javascript">
    $(function() {
      let type = <?php echo $user->userInfo->type; ?>;

      $('.js-example-basic-multiple').select2();


      $("#form-update-password").on('submit', function(e) {
        e.preventDefault();
        $(`#password`).removeClass('is-invalid');
        $(`.invalid-feedback[data-id="#password"]`).html('');
        $(`#confirmation_password`).removeClass('is-invalid');
        $(`.invalid-feedback[data-id="#confirmation_password"]`).html('');


        $.ajax({
          url: `{{ route('users.changePassword', ['user' => $user->id]) }}`,
          type: 'post',
          data: {
            "_token": `{{ csrf_token() }}`,
            "password": $("#password").val(),
            "confirmation_password": $("#confirmation_password").val(),
          },
          success: function() {
            $("#modal-change-password").modal('hide');
            return Swal.fire('Berhasil', 'Password berhasil di reset', 'success')
          },
          error: function(err) {
            if (err.status == 422) {
              let html = ``
              $.each(err.responseJSON.errors, function(key, value) {
                $(`#${key}`).addClass('is-invalid');
                $(`.invalid-feedback[data-id="#${key}"]`).html(value[0]);
              });
            } else {
              $("#modal-change-password").modal('hide');
              return Swal.fire('Gagal', 'Password gagal di reset, hubungi webadmin', 'error')
            }
          }
        })

      });

      function triggerType(type) {
        console.log(type)
        if (type == 1) {
          document.getElementById('label_duty').innerHTML = "Jabatan";
          const dutyInput = document.getElementById('duty-input');
          dutyInput.classList.add('hidden');

          const dutySelect = document.getElementById('duty-select');
          dutySelect.classList.remove('hidden');

          const divisionInput = document.getElementById('division-input');
          divisionInput.classList.add('hidden');

          const divisionSelect = document.getElementById('division-select');
          divisionSelect.classList.remove('hidden');

          const departmentInput = document.getElementById('department-input');
          departmentInput.classList.add('hidden');

          const departmentSelect = document.getElementById('department-select');
          departmentSelect.classList.remove('hidden');
        } else {
          document.getElementById('label_duty').innerHTML = "Perusahaan";
          const dutyInput = document.getElementById('duty-input');
          dutyInput.classList.remove('hidden');

          const dutySelect = document.getElementById('duty-select');
          dutySelect.classList.add('hidden');

          const divisionInput = document.getElementById('division-input');
          divisionInput.classList.remove('hidden');

          const divisionSelect = document.getElementById('division-select');
          divisionSelect.classList.add('hidden');

          const departmentInput = document.getElementById('department-input');
          departmentInput.classList.remove('hidden');

          const departmentSelect = document.getElementById('department-select');
          departmentSelect.classList.add('hidden');
        }
      }

      triggerType(type);

      $('#type1').click((event) => {
        console.log("type 1")
        triggerType(event.target.value);
      });

      $('#type2').click((event) => {
        console.log("type 2")
        triggerType(event.target.value);
      });

      $('.btn-cancel').click(function() {
        window.location = `/users`
      });
    });
  </script>
@endsection
