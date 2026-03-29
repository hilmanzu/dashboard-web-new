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
  let oldDocsArr = {!!json_encode($addendum->documents) !!};
</script>
<div class="layout-page">
  {{-- @include('include.flash-message') --}}
  <div class="content-wrapper">
    <div class="col">
      <div class="d-flex justify-content-between align-items-center px-4 pb-2 pt-3 mb-1" style="background-color: white">
        <h5>Adendum</h5>
        <button id="btncancel" type="button" class="btn-close"></button>
      </div>
      <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Ajax Sourced Server-side -->
        <div class="card mb-4">
          <h5 class="card-header">Adendum Kontrak</h5>
          <form action="{{ route('administration.updateAddendum', $addendum->id) }}" method="post" id="createForm" enctype="multipart/form-data" class="card-body needs-validation" novalidate>
            @csrf
            <div class="row g-3">
              <div class="col-md-12">
                <div class="form-group">
                  <input type="hidden" class="form-control" id="administrationId" name="administrationId" autocomplete="off" required value="{{$addendum->administration_id}}" />
                  <label class="form-label" for="addendumDate">Tanggal Adendum*</label>
                  <div class="input-group input-group-merge">
                    <input value="{{$addendum->addendum_date}}" type="text" class="form-control flatpickr-validation" placeholder="YYYY-MM-DD" id="addendumDate" name="addendumDate" autocomplete="off" required />
                    <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                    <div class="invalid-feedback">Wajib isi Tanggal Mulai.</div>
                  </div>
                </div>
              </div>
              <div class="col-md-12">
                <div class="form-group">
                  <label class="form-label" for="descriptionAddendum">Deskripsi Adendum*</label>
                  <div class="input-group">
                    <textarea class="form-control" id="descriptionAddendum" name="descriptionAddendum" rows="3" required>{{$addendum->description}}</textarea>
                    <div class="invalid-feedback">Wajib isi Deskripsi.</div>
                  </div>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group">
                  <label>Dokumen</label>
                  <input type="file" name="document[]" class="form-control" multiple accept="application/pdf">

                  <ul class="list-group">
                    <input type="hidden" class="form-control oldDocs" id="oldDocs" name="oldDocs" autocomplete="off"  />
                    @foreach ($addendum->documents as $item)
                      <div  class="col-md-8 docs" data-id="{{$item->id}}">
                        <a style="--bs-bg-opacity: .1;" class="list-group-item bg-secondary d-flex align-items-center justify-content-between">
                          <i class="ti ti-download text-primary" id="{{$item->url}}"></i>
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
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-sortablejs@latest/jquery-sortable.js"></script>
<script src="{{ asset('vendor/libs/toastr/toastr.js') }}"></script>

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