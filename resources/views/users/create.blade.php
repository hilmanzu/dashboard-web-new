@extends('include/admin-header', ['activePage' => 'users'])
@section('container')
    <div class="layout-page">
        <style>
            .required {
                color: #DB4437;
            }

            .step {
                height: 12px;
                width: 50%;
                background-color: #A8AAAE;
                border-radius: 12px;
            }

            .step-active {
                background-color: #00CFE8 !important;
            }

            .hidden {
                display: none !important;
            }
        </style>
        <form class="needs-validation" action="{{ route('users.performCreate') }}" method="post" id="storeSupplyProjection"
            enctype="multipart/form-data" novalidate>
            @csrf
            <!-- Content wrapper -->
            <div class="content-wrapper">
                <div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
                    <h5>Tambah Manajemen Pengguna</h5>
                </div>
                <div class="d-flex row mt-2 justify-content-around mx-2">
                    <div id="step-progress-1" class="step step-active"></div>
                    <div id="step-progress-2" class="step"></div>
                </div>
                <div class="d-flex justify-content-center align-item-center mt-4"
                    style="height: 100%; margin-bottom: 200px">
                    <!-- Ajax Sourced Server-side -->
                    <div class="card" style="width:90%">
                        <div class="col-12 p-4">
                            <div class="content-header mb-3">
                                <h5 id="title-form" class="mb-0">Informasi Pengguna</h5>
                            </div>
                            <hr />
                            <!-- STEP 1 -->
                            <div class="row step-1">
                                <div class="col-6">
                                    <div class="mb-3">
                                        <label for="first_name" class="form-label">Nama Depan <span
                                                class="required">*</span></label>
                                        <input type="text" class="form-control" id="first_name"
                                            aria-describedby="first_name" name="first_name" required>
                                        <div class="invalid-feedback">Harus diisi.</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3">
                                        <label for="last_name" class="form-label">Nama Belakang <span
                                                class="required">*</span></label>
                                        <input type="text" class="form-control" id="last_name"
                                            aria-describedby="last_name" name="last_name" required>
                                        <div class="invalid-feedback">Harus diisi.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row step-1">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="phone_number" class="form-label">Nomor Telepon<span
                                                class="required">*</label>
                                        <input type="text" class="form-control" id="phone_number"
                                            aria-describedby="phone_number" name="phone_number" required>
                                        <div class="invalid-feedback">Harus diisi.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row step-1">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="address" class="form-label">Alamat<span class="required">*</label>
                                        <textarea required class="form-control" id="address" aria-describedby="address" name="address"></textarea>
                                        <div class="invalid-feedback">Harus diisi.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row step-1">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="type" class="form-label">Tipe Pengguna <span
                                                class="required">*</span></label>
                                        <br />
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="type" id="type1"
                                                value="1" checked required>
                                            <label class="form-check-label" for="type1">
                                                Internal
                                            </label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="type" id="type2"
                                                value="2" required>
                                            <label class="form-check-label" for="type2">
                                                External
                                            </label>
                                        </div>
                                        <div class="invalid-feedback">Harus diisi.</div>
                                    </div>
                                </div>
                                <div class="row step-1 row-company">
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label for="company" class="form-label">Perusahaan <span
                                                    class="required">*</span></label>
                                            <br />
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input select-company" type="radio"
                                                    data-type="new" checked name="select_company" value="new">
                                                <label class="form-check-label" for="type1">
                                                    Perusahaan Baru
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input select-company" type="radio"
                                                    data-type="existing" name="select_company" value="existing">
                                                <label class="form-check-label" for="type2">
                                                    Perusahaan Existing
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row step-1">
                                    <div class="col-12 col-md-4">
                                        <div class="mb-3">
                                            <label for="duty" class="form-label"><span id="label_duty">Jabatan</span>
                                                <span class="required">*</span></label>
                                            <input type="text" class="form-control" id="duty-input"
                                                aria-describedby="duty" name="duty">
                                            <select class="form-select" id="duty-select" aria-describedby="duty"
                                                name="duty_id">
                                                @foreach ($duties as $duty)
                                                    <option value="{{ $duty->id }}">{{ $duty->name }}</option>
                                                @endforeach
                                            </select>
                                            <select class="form-select" id="company-select" aria-describedby="duty"
                                                name="company">
                                                @foreach ($companies as $company)
                                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">Harus diisi.</div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="mb-3">
                                            <label for="division" class="form-label">Divisi</label>
                                            <input type="text" class="form-control" id="division-input"
                                                aria-describedby="division" name="division">
                                            <select class="form-select" id="division-select" aria-describedby="division"
                                                name="division_id">
                                                <option value="">-</option>
                                                @foreach ($divisions as $division)
                                                    <option value="{{ $division->id }}">{{ $division->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">Harus diisi.</div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="mb-3">
                                            <label for="department" class="form-label">Departemen</label>
                                            <input type="text" class="form-control" id="department-input"
                                                aria-describedby="department" name="department">
                                            <select class="form-select" id="department-select"
                                                aria-describedby="department" name="department_id">
                                                <option value="">-</option>
                                                @foreach ($departments as $department)
                                                    <option value="{{ $department->id }}">{{ $department->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">Harus diisi.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row step-1 row-company company-info">
                                    <div class="col-12 col-md-6">
                                        <div class="mb-3">
                                            <label for="company-phone" class="form-label">Telepon Perusahaan</label>
                                            <input type="text" class="form-control" id="company-phone"
                                                aria-describedby="company-phone" name="company_phone">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="mb-3">
                                            <label for="company-phone" class="form-label">Email Perusahaan</label>
                                            <input type="text" class="form-control" id="company-email"
                                                aria-describedby="company-email" name="company_email">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- END OF STEP 1 -->
                            <!-- STEP 2 -->
                            <div class="row step-2 hidden">
                              <div class="col-12">
                                  <div class="mb-3">
                                      <label for="email" class="form-label">Email Pengguna <span class="required">*</span></label>
                                      <input type="text" class="form-control @error('email') is-invalid @enderror" id="email"
                                          aria-describedby="email" name="email" value="{{ old('email') }}" required>
                                      @error('email')
                                          <div class="invalid-feedback">{{ $message }}</div>
                                      @else
                                          <div class="invalid-feedback">Harus diisi.</div>
                                      @enderror
                                  </div>
                              </div>
                          </div>
                            <div class="row step-2 hidden">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="password" class="form-label">Password <span
                                                class="required">*</span></label>
                                        <input type="password" class="form-control" id="password"
                                            aria-describedby="password" name="password" required>
                                        <div class="invalid-feedback">Harus diisi.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row step-2 hidden">
                                <div class="col-12 col-md-6">
                                    <div class="mb-3">
                                        <label for="menu" class="form-label">Hak akses <span
                                                class="required">*</span></label>
                                        <div id="menu-internal">
                                            @foreach ($menu_internal as $menu)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="menu[]"
                                                        id="internal-{{ $menu->id }}" value="{{ $menu->id }}">
                                                    <label class="form-check-label" for="internal-{{ $menu->id }}">
                                                        {{ $menu->name }}
                                                    </label>
                                                </div>
                                            @endforeach
                                            <div class="invalid-feedback">Harus diisi.</div>
                                        </div>
                                        <div id="menu-external">
                                            @foreach ($menu_external as $menu)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="menu[]"
                                                        id="internal-{{ $menu->id }}" value="{{ $menu->id }}">
                                                    <label class="form-check-label" for="external-{{ $menu->id }}">
                                                        {{ $menu->name }}
                                                    </label>
                                                </div>
                                            @endforeach
                                            <div class="invalid-feedback">Harus diisi.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="mb-3">
                                        <label for="dashboard" class="form-label">Akses Dashboard Main Page</label>
                                        <div id="dashboard">
                                            <?php $keys = array_keys($dashboardAccess); ?>
                                            @for ($i = 0; $i < count($dashboardAccess); $i++)
                                                <ul class="list-unstyled">
                                                    <li>
                                                        <span class="fw-bold">{{ ucwords($keys[$i]) }}</span>
                                                        <ul class="mx-4 list-unstyled">
                                                            @for ($j = 0; $j < count($dashboardAccess[$keys[$i]]); $j++)
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        name="dashboardAccess[]"
                                                                        id="dashboardAccess-{{ $dashboardAccess[$keys[$i]][$j]['name'] }}"
                                                                        value="{{ $dashboardAccess[$keys[$i]][$j]['name'] }}">
                                                                    <label class="form-check-label"
                                                                        for="dashboardAccess-{{ $dashboardAccess[$keys[$i]][$j]['name'] }}">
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
            </div>
            <footer class="text-center text-white"
                style="background-color: white;position: fixed;bottom:0; left: 0; right: 0;">
                <div id="flex-action" class="d-flex p-3">
                    <button type="button" class="btn btn-secondary" id="back">Kembali</button>
                    <div class="d-flex justify-content-end text-center">
                        <button type="button" class="btn btn-info" id="next">Selanjutnya</button>
                        <button type="submit" class="btn btn-info" id="save">Tambahkan</button>
                    </div>
                </div>
            </footer>
        </form>
    </div>
@endsection

@section('javascript')
    <script type="text/javascript">
        $(function() {
            let activeStep = 1;
            let type = 1;

            $('.js-example-basic-multiple').select2();

            function triggerType(type) {
                if (type == 1) {
                    document.getElementById('label_duty').innerHTML = "Jabatan";
                    const dutyInput = document.getElementById('duty-input');
                    dutyInput.classList.add('hidden');
                    dutyInput.removeAttribute('required');
                    dutyInput.value = "-"

                    const dutySelect = document.getElementById('duty-select');
                    dutySelect.classList.remove('hidden');
                    dutySelect.setAttribute('required', "");

                    const divisionInput = document.getElementById('division-input');
                    divisionInput.classList.add('hidden');
                    divisionInput.removeAttribute('required');
                    divisionInput.value = "-"

                    const divisionSelect = document.getElementById('division-select');
                    divisionSelect.classList.remove('hidden');

                    const departmentInput = document.getElementById('department-input');
                    departmentInput.classList.add('hidden');
                    departmentInput.removeAttribute('required');
                    departmentInput.value = "-"

                    const departmentSelect = document.getElementById('department-select');
                    departmentSelect.classList.remove('hidden');

                    const menuInternal = document.getElementById('menu-internal');
                    menuInternal.classList.remove('hidden');

                    const menuExternal = document.getElementById('menu-external');
                    menuExternal.classList.add('hidden');

                    $(".row-company").addClass('hidden');
                    $("#company-select").addClass('hidden');

                } else {
                    document.getElementById('label_duty').innerHTML = "Perusahaan";
                    const dutyInput = document.getElementById('duty-input');
                    dutyInput.classList.remove('hidden');
                    dutyInput.setAttribute('required', "");

                    const dutySelect = document.getElementById('duty-select');
                    dutySelect.classList.add('hidden');
                    dutySelect.removeAttribute('required');

                    const divisionInput = document.getElementById('division-input');
                    divisionInput.classList.remove('hidden');
                    divisionInput.setAttribute('required', "");

                    const divisionSelect = document.getElementById('division-select');
                    divisionSelect.classList.add('hidden');
                    divisionSelect.removeAttribute('required');

                    const departmentInput = document.getElementById('department-input');
                    departmentInput.classList.remove('hidden');
                    departmentInput.setAttribute('required', "");

                    const departmentSelect = document.getElementById('department-select');
                    departmentSelect.classList.add('hidden');
                    departmentSelect.removeAttribute('required');

                    const menuInternal = document.getElementById('menu-internal');
                    menuInternal.classList.add('hidden');

                    const menuExternal = document.getElementById('menu-external');
                    menuExternal.classList.remove('hidden');

                    $(".row-company").removeClass('hidden');
                    $(`.select-company[data-type="new"]`).trigger('click');
                }
            }

            triggerType(type);

            $('#type1').click((event) => {
                triggerType(event.target.value);
            });

            $('#type2').click((event) => {
                triggerType(event.target.value);
            });

            $(".select-company").on('click', function() {
                if ($(this).data('type') == "new") {
                    $(`#duty-input`).removeClass("hidden");
                    $(`#duty-input`).attr('required', "");
                    $(".company-info").removeClass("hidden");
                    $("#company-select").addClass("hidden")
                    $("#company-select").removeAttr('required');
                } else {
                    $("#duty-input").addClass("hidden");
                    $("#duty-input").removeAttr('required');
                    $(".company-info").addClass("hidden");
                    $("#company-select").removeClass("hidden")
                    $("#company-select").attr('required', "");
                }
            })

            function triggerAction() {
                if (activeStep === 1) {
                    const stepProgress1 = document.getElementById('step-progress-1');
                    stepProgress1.classList.add('step-active');

                    const stepProgress2 = document.getElementById('step-progress-2');
                    stepProgress2.classList.remove('step-active');

                    const titleForm = document.getElementById('title-form');
                    titleForm.innerHTML = "Informasi Pengguna";

                    const flexAction = document.getElementById('flex-action');
                    flexAction.classList.remove('justify-content-between');
                    flexAction.classList.add('justify-content-end');

                    const buttonBack = document.getElementById('back');
                    buttonBack.classList.add('hidden');

                    const buttonNext = document.getElementById('next');
                    buttonNext.classList.remove('hidden');

                    const buttonSave = document.getElementById('save');
                    buttonSave.classList.add('hidden');
                } else {
                    const stepProgress1 = document.getElementById('step-progress-1');
                    stepProgress1.classList.add('step-active');

                    const stepProgress2 = document.getElementById('step-progress-2');
                    stepProgress2.classList.add('step-active');

                    const titleForm = document.getElementById('title-form');
                    titleForm.innerHTML = "Akun Pengguna";

                    const flexAction = document.getElementById('flex-action');
                    flexAction.classList.add('justify-content-between');
                    flexAction.classList.remove('justify-content-end');

                    const buttonBack = document.getElementById('back');
                    buttonBack.classList.remove('hidden');

                    const buttonNext = document.getElementById('next');
                    buttonNext.classList.add('hidden');

                    const buttonSave = document.getElementById('save');
                    buttonSave.classList.remove('hidden');
                }
            }

            triggerAction();

            $('#next').click(function() {
                activeStep = 2;
                triggerAction();

                const elemStep1 = document.getElementsByClassName('step-1');

                for (elem of elemStep1) {
                    elem.classList.add('hidden');
                }

                const elemStep2 = document.getElementsByClassName('step-2');
                for (elem of elemStep2) {
                    elem.classList.remove('hidden');
                }
            });

            $('#back').click(function() {
                activeStep = 1;
                triggerAction();

                const elemStep1 = document.getElementsByClassName('step-1');

                for (elem of elemStep1) {
                    elem.classList.remove('hidden');
                }

                const elemStep2 = document.getElementsByClassName('step-2');
                for (elem of elemStep2) {
                    elem.classList.add('hidden');
                }
            });
        });
    </script>
@endsection
