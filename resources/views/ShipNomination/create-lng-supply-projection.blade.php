@extends('include/admin-header', ['activePage' => 'shipNomination'])
@section('container')
<div class="layout-page">
    <!-- Content wrapper -->
    <div class="content-wrapper">
        <div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
            <h5>Add Ship Nomination</h5>
        </div>
        <div class="d-flex row mt-2 justify-content-around mx-2">
            <div style="height: 12px;width: 12%;background-color: #00CFE8;border-radius: 12px"></div>
            <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
            <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
            <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
            <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
            <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
            <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
            <div style="height: 12px;width: 12%;background-color: #A8AAAE;border-radius: 12px"></div>
        </div>
        <div class="d-flex justify-content-center align-item-center" style="margin: 10%;height: 100%;">
            <!-- Ajax Sourced Server-side -->
            <div class="card">
                <div class="col-12 p-4">
                    <div class="content-header mb-3">
                        <h5 class="mb-0">Supply Projection</h5>
                    </div>
                    <hr />
                    <div class="card-datatable rounded mt-4" style="background-color: white; width: 100%">
                        <table id="LNGSupplyProjection" class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Cargo Owner</th>
                                    <th>ETD</th>
                                    <th>ETA</th>
                                    <th>Nominasi LNG</th>
                                    <th>Terminal</th>
                                    <th>LNG Carrier</th>
                                    <th>Pilih</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <footer class="text-center text-white" style="background-color: white">
        <div class="d-flex justify-content-end text-center p-3">
            <button type="button" class="btn btn-primary" id="next">Next</button>
        </div>
        <form action="{{ route('shipNomination.storeSupplyProjection') }}" method="post" id="storeSupplyProjection" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="LNGId" class="form-control" name="LNGId" />
        </form>
    </footer>
</div>
@endsection

@section('javascript')
<script type="text/javascript">
    $(document).ready(function() {
        $(function() {
            var table = $('#LNGSupplyProjection').DataTable({
                searching: true,
                paging: true,
                processing: true,
                serverSide: true,
                ajax: "{!! route('shipNomination.createSupplyProjection') !!}",
                columns: [{
                        data: null,
                        sortable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1
                        }
                    },
                    {
                        data: 'cargo_owner',
                        name: 'cargo_owner',
                    },
                    {
                        data: 'est_departure',
                        name: 'est_departure'
                    },
                    {
                        data: 'est_arrival',
                        name: 'est_arrival'
                    },
                    {
                        data: 'lng_nominated',
                        name: 'lng_nominated'
                    },
                    {
                        data: 'terminal',
                        name: 'terminal'
                    },
                    {
                        data: 'lng_carrier',
                        name: 'lng_carrier'
                    },
                    {
                        data: 'pilih',
                        name: 'pilih'
                    }
                ]
            })

            $('#next').click(function() {
                let LNGIdRadio = document.getElementsByName('lngIdRadio');
                let LNGIdSelected = ''

                for (let i = 0; i < LNGIdRadio.length; i++) {
                    if (LNGIdRadio[i].checked) {
                        LNGIdSelected = LNGIdRadio[i].value
                        break;
                    }
                }

                const form = document.getElementById('storeSupplyProjection')
                let lngId = document.getElementById('LNGId')
                lngId.value = LNGIdSelected

                form.submit()
            });
        });
    });
</script>
@endsection