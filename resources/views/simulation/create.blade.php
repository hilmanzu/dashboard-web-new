@extends('include/admin-header', ['activePage' => 'simulation'])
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

    .select2-container--default .select2-selection--multiple:before {
        content: ' ';
        display: block;
        position: absolute;
        border-color: #888 transparent transparent transparent;
        border-style: solid;
        border-width: 5px 4px 0 4px;
        height: 0;
        right: 6px;
        margin-left: -4px;
        margin-top: -2px;top: 50%;
        width: 0;cursor: pointer
    }

    .select2-container--open .select2-selection--multiple:before {
        content: ' ';
        display: block;
        position: absolute;
        border-color: transparent transparent #888 transparent;
        border-width: 0 4px 5px 4px;
        height: 0;
        right: 6px;
        margin-left: -4px;
        margin-top: -2px;top: 50%;
        width: 0;cursor: pointer
    }

  </style>
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <form class="needs-validation" action="{{ route('simulation.performCreate') }}" method="post" id="simulationForm" enctype="multipart/form-data"
    novalidate>
    @csrf
    <!-- Content wrapper -->
      <div class="content-wrapper">
          <div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
              <h5>Tambah Simulasi</h5>
          </div>
          <div class="d-flex justify-content-center align-item-center my-4" style="height: 100%;">
              <!-- Ajax Sourced Server-side -->
              <div class="card" style="width:90%">
                  <div class="col-12 p-4">
                      <div class="content-header mb-3">
                          <h5 id="title-form" class="mb-0">Informasi Simulasi</h5>
                      </div>
                      <hr />
                      <!-- STEP 1 -->
                      <div class="row step-1">
                        <div class="col-12">
                          <div class="mb-3">
                              <label for="purpose" class="form-label">Kebutuhan Simulasi <span class="required">*</span></label>
                              <input type="text" class="form-control" id="purpose" aria-describedby="purpose" name="purpose" required>
                              <div class="invalid-feedback">Harus diisi.</div>
                          </div>
                        </div>
                        <div class="col-12">
                          <div class="mb-3">
                              <label for="pic" class="form-label">Nama PIC <span class="required">*</span></label>
                              <input type="text" class="form-control" id="pic" aria-describedby="pic" name="pic" required>
                              <div class="invalid-feedback">Harus diisi.</div>
                          </div>
                        </div>
                        <div class="col-12">
                          <div class="mb-3">
                              <label for="pic" class="form-label">Pilih Template <span class="required">*</span></label>
                              <select class="form-select" id="template" name="template" required>
                                <option value="">-</option>
                                @foreach($templateFiles as $file)
                                    <option value="{{ $file['name'] }}">{{ $file['display'] }}</option>
                                @endforeach
                              </select>
                            <div class="invalid-feedback">Harus memilih salah satu template.</div>
                          </div>
                        </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      <footer class="text-center text-white" style="background-color: white">
          <div class="d-flex justify-content-between m-2 align-items-center">
              <div class="d-flex m-3 align-items-center justify-content-center ">
                  <button type="button" class="btn btn-secondary hidden" data-bs-toggle="modal"
                      data-bs-target="#exportshipnomination" style="height: 38px;max-width: 222px">
                      Kembali  <p class="my-1" style="font-size: 14px;margin-left: 8px"><i class="fas fa-arrow-left"></i></p>
                  </button>
              </div>
              <div class="d-flex m-3 align-items-center">
                  <button id="save" type="submit" class="btn btn-info" data-bs-toggle="modal"
                      data-bs-target="#exportshipnomination" style="height: 38px;max-width: 222px">
                      Tambahkan  <p class="my-1" style="font-size: 14px;margin-left: 8px"><i class="fas fa-arrow-right"></i></p>
                  </button>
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

      function triggerType (type) {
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
          divisionSelect.setAttribute('required', "");

          const departmentInput = document.getElementById('department-input');
          departmentInput.classList.add('hidden');
          departmentInput.removeAttribute('required');
          departmentInput.value = "-"

          const departmentSelect = document.getElementById('department-select');
          departmentSelect.classList.remove('hidden');
          departmentSelect.setAttribute('required', "");

          const menuInternal = document.getElementById('menu-internal');
          menuInternal.classList.remove('hidden');

          const menuExternal = document.getElementById('menu-external');
          menuExternal.classList.add('hidden');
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
        }
      }

      triggerType(type);

      $('#type1').click((event) => {
        triggerType(event.target.value);
      });

      $('#type2').click((event) => {
        triggerType(event.target.value);
      });

      function triggerAction () {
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

        for(elem of elemStep1) {
          elem.classList.add('hidden');
        }

        const elemStep2 = document.getElementsByClassName('step-2');
        for(elem of elemStep2) {
          elem.classList.remove('hidden');
        }
      });

      $('#back').click(function() {
        activeStep = 1;
        triggerAction();

        const elemStep1 = document.getElementsByClassName('step-1');

        for(elem of elemStep1) {
          elem.classList.remove('hidden');
        }

        const elemStep2 = document.getElementsByClassName('step-2');
        for(elem of elemStep2) {
          elem.classList.add('hidden');
        }
      });
    });
  </script>
@endsection
