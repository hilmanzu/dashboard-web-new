@extends('include/admin-header', ['activePage' => 'dashboard'])
@section('container')
    <div class="layout-page">
        {{ $notification ?? '' }}

        @include('layouts/partials/top_navbar',['module'=>'Notification'])
        <div id="wrapper-notif" class="d-flex align-items-center justify-content-center min-vh-100 flex-column">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
        </div>
        
        <footer class="text-center text-white" style="background-color: white; position: sticky;bottom: 0;width: 100%;">
            <div class="d-flex justify-content-end text-center p-3">
                <div class="mr-2">
                  {{-- <button class="btn btn-primary" id="btn-unread-all">Tanda Semua Belum Dibaca</button> --}}
                  <button class="btn btn-primary btn-read-all">Tanda Semua Sudah Dibaca</button>
                </div>
            </div>
        </footer>
    </div>
@endsection

@section('javascript')
<script type="text/javascript">
  get_notification();

  $('#btn-unread-all').on('click', function(){
    $.ajax({
        url: `{{route('notification.unreads')}}`,
        type: 'post',
        data: {
          _token: `{{csrf_token()}}`
        },
        success: function(){
          get_notification();
        },
        error: function(){
          alert('Gagal mengambil data, harap refresh halaman.');
        }
    })
  });

  $(document).delegate('.set-read', 'click', function(){
    const id = $(this).data('id');
    $.ajax({
      url: `{{url('/mark-as-read/${id}')}}`,
      type: 'post',
      data: {
        _token: `{{csrf_token()}}`
      },
      success: function(){
        $(`.card[data-id="${id}"]`).attr('style', '');
        $(`.set-read[data-id="${id}"]`).addClass('btn-light set-unread');
        $(`.set-read[data-id="${id}"]`).removeClass('btn-primary set-read');
        $(`.dropdown-notifications-item[data-id="${id}"]`).attr('style', '');

        let currentNotif = $(".badge-notifications").html();
        $(".badge-notifications").html(parseInt(currentNotif) - 1);
      },
      error: function(){
        alert('Gagal mengambil data, harap refresh halaman.');
      }
    })
  })

  $(document).delegate('.set-unread', 'click', function(){
    const id = $(this).data('id');
    $.ajax({
      url: `{{url('/mark-as-unread/${id}')}}`,
      type: 'post',
      data: {
        _token: `{{csrf_token()}}`
      },
      success: function(){
        $(`.card[data-id="${id}"]`).attr('style', 'background: #CCF5FA');
        $(`.set-unread[data-id="${id}"]`).addClass('btn-primary set-read');
        $(`.set-unread[data-id="${id}"]`).removeClass('btn-light set-unread');
        $(`.dropdown-notifications-item[data-id="${id}"]`).attr('style', 'background: #CCF5FA');

        let currentNotif = $(".badge-notifications").html();
        $(".badge-notifications").html(parseInt(currentNotif) + 1);
      },
      error: function(){
        alert('Gagal mengambil data, harap refresh halaman.');
      }
    })
  })
</script>
@endsection