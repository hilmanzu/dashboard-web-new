<!DOCTYPE html>
<html class="light-style layout-navbar-fixed layout-menu-fixed" data-assets-path="{{ asset('') }}">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  {{-- <meta
      name="viewport"
      content="width=device-width, initial-scale=0.5, user-scalable=no, minimum-scale=0.5, maximum-scale=0.5"
    /> --}}
  <title>PGN | Dashboard Apps</title>
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />

  <!-- Favicon -->
  <link href="{{ asset('vendor/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('vendor/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Icons -->
  <link rel="stylesheet" href="{{ asset('vendor/fonts/fontawesome.css')}}" />
  <link rel="stylesheet" href="{{ asset('vendor/fonts/tabler-icons.css')}}" />
  <link rel="stylesheet" href="{{ asset('vendor/fonts/flag-icons.css')}}" />

  <!-- Core CSS -->
  <link rel="stylesheet" href="{{ asset('vendor/css/rtl/core.css')}}" />
  <link rel="stylesheet" href="{{ asset('vendor/css/rtl/theme-default.css')}}" />
  <link rel="stylesheet" href="{{ asset('css/demo.css')}}" />

  <!-- Vendors CSS -->
  <link rel="stylesheet" href="{{ asset('vendor/libs/perfect-scrollbar/perfect-scrollbar.css')}}" />
  <link rel="stylesheet" href="{{ asset('vendor/libs/node-waves/node-waves.css')}}" />
  <link rel="stylesheet" href="{{ asset('vendor/libs/typeahead-js/typeahead.css')}}" />
  <link rel="stylesheet" href="{{ asset('vendor/libs/apex-charts/apex-charts.css')}}" />
  <link rel="stylesheet" href="{{ asset('vendor/libs/swiper/swiper.css')}}" />
  <link rel="stylesheet" href="{{ asset('vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}" />
  <link rel="stylesheet" href="{{ asset('vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}" />
  <link rel="stylesheet" href="{{ asset('vendor/libs/bootstrap-select/bootstrap-select.css')}}" />
  <link rel="stylesheet" href="{{ asset('vendor/libs/select2/select2.css')}}" />
  <link rel="stylesheet" href="{{ asset('vendor/libs/flatpickr/flatpickr.css')}}" />
  <link rel="stylesheet" href="{{ asset('vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css')}}" />
  <link rel="stylesheet" href="{{ asset('vendor/libs/tagify/tagify.css')}}" />
  <link rel="stylesheet" href="{{ asset('vendor/libs/formvalidation/dist/css/formValidation.min.css')}}" />
  <link rel="stylesheet" href="{{ asset('vendor/libs/bs-stepper/bs-stepper.css')}}" />
  <link rel="stylesheet" href="{{ asset('vendor/libs/daterangepicker/daterangepicker.css')}}" />
  <link rel="stylesheet" href="{{ asset('vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css')}}" />
  <link rel="stylesheet" href="{{ asset('vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.css')}}" />

  <!-- Tempusdominus Bbootstrap 5 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@eonasdan/tempus-dominus@6.2.10/dist/css/tempus-dominus.min.css" crossorigin="anonymous">

  <!-- Page CSS -->
  <link rel="stylesheet" href="{{ asset('vendor/css/pages/cards-advance.css')}}" />
  <!-- Helpers -->
  <script src="{{ asset('vendor/js/helpers.js')}}"></script>

  <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
  <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
  <script src="{{ asset('js/config.js')}}"></script>
  <style>
    body { visibility: hidden; opacity: 0; transition: opacity 0.3s ease-in; }
    body.loaded { visibility: visible; opacity: 1; }
  </style>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
        document.body.classList.add('loaded');
    });
  </script>
</head>

<body>
  <div class="layout-content-navbar">
    <div class="layout-container">
      @if(!Auth::user()->isDirekturUtama())
        @include('include.admin-aside', ['userMenu' => auth()->user()->userMenu, 'showSideMenu' => (isset($showSideMenu) ? true : false) ])
      @endif
      @yield('container')
    </div>
  </div>

  <!-- Core JS -->
  <!-- build:js assets/vendor/js/core.js -->
  <script src="{{ asset('vendor/libs/jquery/jquery.js')}}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js" integrity="sha512-rstIgDs0xPgmG6RX1Aba4KV5cWJbAMcvRCVmglpam9SoHZiUCyQVDdH2LPlxoHtrv17XWblE/V/PP+Tr04hbtA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="{{ asset('vendor/libs/popper/popper.js')}}"></script>
  <script src="{{ asset('vendor/js/bootstrap.js')}}"></script>
  <script src="{{ asset('vendor/libs/perfect-scrollbar/perfect-scrollbar.js')}}"></script>
  <script src="{{ asset('vendor/libs/node-waves/node-waves.js')}}"></script>

  <script src="{{ asset('vendor/libs/hammer/hammer.js')}}"></script>
  <script src="{{ asset('vendor/libs/i18n/i18n.js')}}"></script>
  <script src="{{ asset('vendor/libs/typeahead-js/typeahead.js')}}"></script>

  <script src="{{ asset('vendor/js/menu.js')}}"></script>
  <!-- endbuild -->

  <!-- Vendors JS -->
  <script src="{{ asset('vendor/libs/select2/select2.js')}}"></script>
  <script src="{{ asset('vendor/libs/apex-charts/apexcharts.js')}}"></script>
  <script src="{{ asset('vendor/libs/swiper/swiper.js')}}"></script>
  <script src="{{ asset('vendor/libs/datatables/jquery.dataTables.js')}}"></script>
  <script src="{{ asset('vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
  <script src="{{ asset('vendor/libs/datatables-responsive/datatables.responsive.js')}}"></script>
  <script src="{{ asset('vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js')}}"></script>
  <script src="{{ asset('vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.js')}}"></script>
  <script src="{{ asset('vendor/libs/flatpickr/flatpickr.js')}}"></script>
  <script src="{{ asset('vendor/libs/typeahead-js/typeahead.js')}}"></script>
  <script src="{{ asset('vendor/libs/tagify/tagify.js')}}"></script>
  <script src="{{ asset('vendor/libs/bs-stepper/bs-stepper.js')}}"></script>
  <script src="{{ asset('vendor/libs/formvalidation/dist/js/FormValidation.min.js')}}"></script>
  <script src="{{ asset('vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js')}}"></script>
  <script src="{{ asset('vendor/libs/formvalidation/dist/js/plugins/AutoFocus.min.js')}}"></script>

  <!-- Main JS -->
  <script src="{{ asset('js/main.js')}}"></script>

  <!-- Page JS -->
  <script src="{{ asset('js/form-validation.js')}}"></script>
  <script src="{{ asset('js/form-wizard-icons.js')}}"></script>
  <script src="{{ asset('js/forms-pickers.js')}}"></script>
  <!-- Tempusdominus Bbootstrap 4 -->
  <script src="{{ asset('vendor/libs/moment/moment.min.js')}}"></script>
  <script src="{{ asset('vendor/libs/moment/moment-with-locales.min.js')}}"></script>
  <script src="{{ asset('vendor/libs/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js')}}"></script>
  <script src="{{ asset('vendor/libs/daterangepicker/daterangepicker.js')}}"></script>
  <script src="{{ asset('vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js')}}"></script>
  <script type="text/javascript">
    $('.btn-read-all').on('click', function(){
      $.ajax({
          url: `{{route('notification.reads')}}`,
          type: 'post',
          data: {
            _token: `{{csrf_token()}}`
          },
          success: function(){
            get_notification();
            $(".badge-notifications").html("0");
            $.each($(".dropdown-notifications-item"), function(){
              $(this).attr("style", '');
            })
          },
          error: function(){
            alert('Gagal mengambil data, harap refresh halaman.');
          }
      })
    });

    function get_notification(){
      $.ajax({
          url: `{{route('notification.index')}}`,
          success: function(resp){
            $("#wrapper-notif").removeClass('d-flex align-items-center justify-content-center ').html('');
            resp.map(function(val){
              $("#wrapper-notif").append(`
                  <div class="mt-5 mx-4 flex-1">
                      <div class="card" style="${val.read_at ? "" : "background: #CCF5FA"}" data-id="${val.id}">
                          <div class="card-content collapse show" aria-expanded="true">
                              <div class="card-body">
                                  <div class="d-flex flex-row align-items-center justify-content-between">
                                      <div class="d-flex flex-grow-1 flex-column mb-2">
                                          <p class="m-0 usertype">${val.data.module}</p>
                                          <p class="text-muted m-0 division">${val.data.by}, ${val.elapsed_time}</p>
                                      </div>
                                      <div class="d-flex flex-grow-1 flex-row  align-items-center justify-content-end">
                                        <button href="javascript:void(0)" class="btn ${!val.read_at ? 'btn-primary set-read' : 'btn-light set-unread'}" data-id="${val.id}" data-id="${val.id}"><i class="ti ti-check"></i></button>
                                      </div>
                                  </div>
                                  <hr/>
                                  <p class="text-muted">
                                    ${val.data.message}
                                  </p>
                                  <a href="{{url('/open-link/')}}/${val.id}" class="float-end my-4">Lihat Halaman</a>
                              </div>
                          </div>
                      </div>
                  </div>
                `);
                console.log(val);
            })
          },
          error: function(){
            alert('Gagal mengambil data, harap refresh halaman.');
          }
      })
    }
  </script>

  <script src="{{asset('js/serializejson.js')}}"></script>
  @yield('javascript')
</body>

</html>
