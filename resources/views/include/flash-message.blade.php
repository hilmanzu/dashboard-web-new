<head>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

  <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.0/css/toastr.css" rel="stylesheet" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.0/js/toastr.js"></script>
</head>

{{-- <div style="margin-top:10px">
  @if(Session::has('success'))
    <div class="alert alert-success" role="alert">
      {{session("success")}}
    </div>
  @elseif(Session::has('error'))
    <div class="alert alert-danger" role="alert">
      {{session("error")}}
    </div>
  @endif
</div> --}}

<script>
  $(document).ready(function() {
    toastr.options.timeOut = 10000;
    @if (Session::has('error'))
      toastr.error('{{ session("error") }}');
    @elseif(Session::has('success'))
      toastr.success('{{ session("success") }}');
    @endif
  });

</script>