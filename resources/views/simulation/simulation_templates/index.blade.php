@extends('include/admin-header', ['activePage' => $activePage])
@section('container')
    <style>
        table tr th,
        table tr td {
            white-space: nowrap;
        }

        .dropdown-toggle::after {
            display: none;
        }
    </style>
    <div class="layout-page">
        @include('layouts/partials/top_navbar', ['module' => 'Simulation Template'])
        @include('include.flash-message')

        <!-- Content wrapper -->
        <div style="margin-top: 30px">
          <div class="card mx-4">
              <div class="d-flex justify-content-between m-2 align-items-center">
                  <div class="d-flex align-items-center">
                    <div class="d-flex m-3 align-items-center">
                      <a href="{{ route('simulation.index') }}" class="btn btn-info"
                          style="height: 38px;max-width: 222px;">
                          Kembali</p>
                      </a>
                  </div>
                  </div>
                  <div class="d-flex m-3 align-items-center">
                      <a href="{{ route('simulationTemplates.create') }}" class="btn btn-info"
                          style="height: 38px;max-width: 222px;">
                          Tambah Template<p class="my-1" style="font-size: 28px;margin-left: 8px">+</p>
                      </a>
                  </div>
              </div>
          </div>
          <div class="card mx-4 my-4">
              <div class="card-datatable rounded mx-3 my-4"
                  style="background-color: white; width: 98%; height: 100% ; min-height: 80vh">
                  <table id="template-table" class="table table-striped">
                      <thead>
                          <tr>
                              <th>NO</th>
                              <th>NAMA</th>
                              <th>WAKTU DIBUAT</th>
                              <th>TINDAKAN</th>
                          </tr>
                      </thead>
                  </table>
              </div>
          </div>
      </div>
  </div>

   <!--/ Content -->
   <div class="modal fade" id="deleteDocument" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="margin-top: 20%">
            <div class="modal-header">
                <h2 class="modal-title mx-auto">Konfirmasi Hapus</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="deleteForm" action="" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus Template ini?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                    <button type="submit" class="btn btn-danger">Iya, Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

  <!--/ Content -->
@endsection

@section('javascript')
<script type="text/javascript" src="{{ asset('vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.js') }}">
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    var dataTable;


  // JavaScript section for AJAX DataTables integration
      moment.locale('id');
      dataTable = $('#template-table').DataTable({
            scrollX: true,
            scrollCollapse: true,
            fixedColumns: {
                right: 1
            },
            searching: true,
            paging: true,
            processing: true,
            serverSide: true,
            autoWidth: false,
            scrollY:'500px',
          ajax: "{!! route('simulationTemplates.index') !!}",
          columns: [{
                  data: null,
                  sortable: false,
                  render: function(data, type, row, meta) {
                      return meta.row + meta.settings._iDisplayStart + 1
                  }
              },
              { data: 'name', name: 'name' },
              { data: 'created_at', name: 'created_at'},
              {
                    data: function(data) {
                        var encodedDataName = btoa(data.name);
                        let button =
                            `<a class='view btn btn-default' href='{{ route('simulationTemplates.show', '') }}/${encodedDataName}'><i class='ti ti-download'></i></a>`;
                        button += `<div class='btn-group'>
                        <button type='button' class='btn btn-default dropdown-toggle' data-bs-toggle='dropdown' aria-expanded='false'>
                            <i class='ti ti-dots-vertical'></i>
                        </button>
                        <ul class='dropdown-menu dropdown-pgn'>
                            <li><a class='dropdown-item edit' href='{{ route('simulationTemplates.edit', '') }}/${encodedDataName}'>Edit</a></li>
                            <li><a class='dropdown-item delete' id='${encodedDataName}'>Hapus</a></li>
                        </ul>
                    </div>`;

                        return button;
                    },
                    name: 'aksi',
                    width: "20%"
                },
          ],
      });

      dataTable.on('draw', function() {
            regDropdown();
        });

        function regDropdown() {
            $('.dropdown-menu').parent().on('shown.bs.dropdown', function() {
                var $menu = $("ul", this);
                offset = $menu.offset();
                position = $menu.position();
                $('body').append($menu);
                $menu.show();
                $menu.css('position', 'absolute');
                $menu.css('top', (offset.top) + 'px');
                $menu.css('left', (offset.left) + 'px');
                $(this).data("myDropdownMenu", $menu);
                $(this).find('.dropdown-toggle').removeClass('dropdown-toggle');
            });
            $('.dropdown-menu').parent().on('hide.bs.dropdown', function() {
                $(this).append($(this).data("myDropdownMenu"));
                $(this).data("myDropdownMenu").removeAttr('style');

            });
        }

        $(document).on('click', '.delete', function() {
            const id = $(this).attr('id');
            const deleteFormElem = document.getElementById('deleteForm');
            deleteFormElem.action = `{{ route('simulationTemplates.delete', '') }}/${id}`;

            $('#deleteDocument').modal('show');
        });

</script>
@endsection
