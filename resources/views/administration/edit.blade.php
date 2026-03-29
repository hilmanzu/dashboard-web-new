@extends('include/admin-header', ['activePage' => 'administration'])
@section('container')
<style>
  /* Chrome, Safari, Edge, Opera */
  input::-webkit-outer-spin-button,
  input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }

  /* Firefox */
  input[type=number] {
    -moz-appearance: textfield;
  }
</style>
<script>
  let oldDocsArr = {!!json_encode($administration->documents) !!};
</script>
<div class="layout-page">
  {{-- @include('include.flash-message') --}}
  <div class="content-wrapper">
    <div class="col">
      <div class="d-flex justify-content-between align-items-center px-4 pb-2 pt-3 mb-1" style="background-color: white">
        <h5>Edit Kontrak</h5>
        <button id="btncancel" type="button" class="btn-close"></button>
      </div>
      <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Ajax Sourced Server-side -->
        <div class="card mb-4">
          <h5 class="card-header">Administrasi Kontrak</h5>
          <form action="{{ route('administration.update', $administration->id) }}" method="post" id="createForm" enctype="multipart/form-data" class="card-body needs-validation" novalidate>
            @csrf
            <div class="row g-3">
              <div class="col-md-12">
                <div class="form-group">
                  <label class="form-label" for="contractName">Nama Kontrak*</label>
                  <input value="{{$administration->contract_name}}" type="text" id="contractName" class="form-control" placeholder="Masukkan Nama Kontrak" name="contractName" autocomplete="off" required />
                  <div class="invalid-feedback">Wajib isi Nama Kontrak.</div>
                </div>
              </div>
              <div class="col-md-12">
                <div class="form-group">
                  <label class="form-label" for="divisionName">Divisi*</label>
                  <div class="input-group">
                    <input type="hidden" class="form-control" id="divisionId" name="divisionId" autocomplete="off" value="{{ old('divisionId') ?? $administration->divisionId ?? 1 }}" />
                    <input type="text" class="form-control" disabled id="divisionName" name="divisionName" autocomplete="off" value="{{ old('name') ?? $administration->division->name ?? 'Divisi Admin' }}" required/>
                  <div class="invalid-feedback">Wajib isi Divisi.</div>
                  </div>
                </div>
              </div>
              <div class="col-md-12">
                <div class="form-group">
                  <label class="form-label" for="mitraName">Nama Mitra*</label>
                  <div class="input-group">
                    <input value="{{$administration->mitra_name}}" type="text" class="form-control" id="mitraName" name="mitraName" autocomplete="off" placeholder="Masukkan Nama Mitra" required/>
                    <div class="invalid-feedback">Wajib isi Nama Mitra.</div>
                  </div>
                </div>
              </div>
              <div class="col-md-12">
                <div class="form-group">
                  <label class="form-label" for="categoryName">Kategori*</label>
                  <div class="input-group">
                    <input value="{{$administration->category_name}}" type="text" class="form-control" id="categoryName" name="categoryName" autocomplete="off" placeholder="Masukkan Kategori" required/>
                    <div class="invalid-feedback">Wajib isi Kategori.</div>
                  </div>
                </div>
              </div>
              <div class="col-md-12">
                <div class="form-group">
                  <label class="form-label" for="mitraName">Deskripsi Kontrak*</label>
                  <div class="input-group">
                    <textarea class="form-control" id="description" name="description" rows="3" required>{{$administration->description}}</textarea>
                    <div class="invalid-feedback">Wajib isi Deskripsi.</div>
                  </div>
                </div>
              </div>
              <div class="col-md-12">
                <div class="form-group">
                  <label class="form-label" for="startDate">Tanggal Mulai*</label>
                  <div class="input-group input-group-merge">
                    <input value={{$administration->start_date}} type="text" class="form-control flatpickr-validation" placeholder="YYYY-MM-DD" id="startDate" name="startDate" autocomplete="off" required/>
                    <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                    <div class="invalid-feedback">Wajib isi Tanggal Mulai.</div>
                  </div>
                </div>
              </div>
              <div class="col-md-12">
                <div class="form-group">
                  <label class="form-label" for="endDate">Tanggal Selesai*</label>
                  <div class="input-group input-group-merge">
                    <input value={{$administration->end_date}} type="text" class="form-control flatpickr-validation" placeholder="YYYY-MM-DD" id="endDate" name="endDate" autocomplete="off" required/>
                    <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                    <div class="invalid-feedback">Wajib isi Tanggal Selesai.</div>
                  </div>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group">
                  <label>Dokumen</label>  
                  <input type="file" name="document[]" class="form-control" multiple accept="application/pdf">
                </div>
                <ul class="list-group">
                  <input type="hidden" class="form-control oldDocs" id="oldDocs" name="oldDocs" autocomplete="off" />
                  @foreach ($administration->documents as $item)
                    <div class="col-md-8 docs" data-id="{{$item->id}}">
                      <a style="--bs-bg-opacity: .1;" class="list-group-item bg-secondary d-flex align-items-center justify-content-between">
                        <i class="ti ti-download text-primary download" id="{{$item->url}}"></i>
                        {{substr($item->url, 43)}}
                        <i class="ti ti-x text-danger border-0 delete-docs" id="{{$item->id}}" ></i>
                      </a>
                    </div>
                  @endforeach
                </ul>
              </div>  
            </div>
        </div>
      </div>
    </div>

    <footer class="text-center text-white" style="background-color: white">
      <div class="d-flex justify-content-end text-center p-3">
        <button type="submit" class="btn btn-info mx-2">
          Kirimkan
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="white" class="bi bi-arrow-right" viewBox="0 0 16 16" style="margin-left: 8px">
            <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z" />
          </svg>
        </button>
        </form>
      </div>
    </footer>
  </div>
</div>

<div class="modal fade" id="filter" tabindex="1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="margin-top: 20%">
      <div class="modal-header">
        <h2 class="modal-title">Konfirmasi Proyeksi Pasokan</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        {{-- menu --}}
        <p>Karena waktu permintaan proyeksi pasokan anda kurang dari 1 bulan, selanjutnya Anda diharapkan untuk mengisi form ship nomination</p>
      </div>
      <div class="modal-footer">
        <a class="btn btn-link" data-bs-dismiss="modal">Batalkan</a>
        <a href="{{route ('shipNomination.createSupplyProjection')}}" class="btn btn-primary">Isi Ship Nomination</a>
      </div>
    </div>
  </div>
</div>
@endsection

@section('javascript')
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>

<script type="text/javascript">
  $(document).ready(function() {
    $('.oldDocs').val(JSON.stringify(oldDocsArr));
  });

  $(document).on('click', '.delete-docs', function() {
    const docsId = $(this).attr('id');
    let clickedIndex = oldDocsArr.findIndex(({id}) => id === Number(docsId));

    if (clickedIndex > -1) {
      oldDocsArr.splice(clickedIndex, 1);
    }

    $(`.docs[data-id="${docsId}"]`).remove();

    $('.oldDocs').val(JSON.stringify(oldDocsArr));
  });
</script>
@endsection