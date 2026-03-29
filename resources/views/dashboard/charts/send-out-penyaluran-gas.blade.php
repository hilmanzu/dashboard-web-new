<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row justify-content-between">
                    <div class="col-6 d-flex align-items-center justify-content-start">
                        <h4 class="card-title">Send Out Energy</h4>
                    </div>
                    <div class="row justify-content-between">
                        <div class="col-6 d-flex align-items-center justify-content-end flex-row">
                            <label class="mx-3">Tahun</label>
                            <select id="send-out-energy-year" class="form-control form-select">
                                @for ($i = date('Y'); $i >= $energy_first_year; $i--)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-6 d-flex align-items-center justify-content-end flex-row">
                            <label class="mx-3">Tahun Perbandingan</label>
                            <select id="send-out-energy-year-comparison" class="form-control form-select">
                                <option value="" selected>-</option>
                                @for ($i = date('Y'); $i >= $energy_first_year; $i--)
                                    <option value="{{ $i }}" {{ $i == date('Y') ? 'disabled' : '' }}>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="container-fluid">
                    <div class="row align-items-center justify-content-end">
                        <div class="col-12">
                            <div id="send-out-energy-chart"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    // on document ready
    $(document).ready(function () {
        get_send_out_energy_chart(new Date().getFullYear(), null);

        $('#send-out-energy-year').on('change', function () {
            if ($('#send-out-energy-year-comparison').val() !== '') {
                compare_send_out_energy_chart();
                $('#comparison-section').removeClass('d-none').addClass('d-flex');
                $('#difference-section').removeClass('d-none').addClass('d-flex');
            } else {
                $('#comparison-section').removeClass('d-flex').addClass('d-none');
                $('#difference-section').removeClass('d-flex').addClass('d-none');
            }
            get_send_out_energy_chart(
                this.value,
                $('#send-out-energy-year-comparison').val() == '' ? null : $('#send-out-energy-year-comparison').val(),
            );
            $('#send-out-energy-year-comparison option').each(function () {
                if (this.value === $('#send-out-energy-year').val()) $(this).prop('disabled', true);
                else $(this).prop('disabled', false);
            });
        });

        $('#send-out-energy-year-comparison').on('change', function () {
            if (this.value === '') {
                $('#comparison-section').removeClass('d-flex').addClass('d-none');
                $('#difference-section').removeClass('d-flex').addClass('d-none');
            } else {
                $('#comparison-section').removeClass('d-none').addClass('d-flex');
                $('#difference-section').removeClass('d-none').addClass('d-flex');
            }
            get_send_out_energy_chart($('#send-out-energy-year').val(), this.value == '' ? null : this.value);
            $('#send-out-energy-year option').each(function () {
                if (this.value === $('#send-out-energy-year-comparison').val()) $(this).prop('disabled', true);
                else $(this).prop('disabled', false);
            });
        });

        var options = {
            yaxis: [
                {
                    labels: {
                        formatter: function (val) {
                            return new Intl.NumberFormat('id-ID').format(val.toFixed(0));
                        },
                    },
                },
            ],
            dataLabels: {
                enabled: false,
            },
            series: [],
            noData: {
                text: 'Loading...',
            },
            chart: {
                type: 'bar',
                height: 350,
                stacked: true,
                toolbar: {
                    show: true,
                },
                zoom: {
                    enabled: true,
                },
            },
            responsive: [
                {
                    breakpoint: 480,
                    options: {
                        legend: {
                            position: 'bottom',
                            offsetX: -10,
                            offsetY: 0,
                        },
                    },
                },
            ],
            plotOptions: {
                bar: {
                    horizontal: false,
                    dataLabels: {
                        total: {
                            enabled: false,
                        },
                    },
                },
            },
            legend: {
                position: 'bottom',
            },
            fill: {
                opacity: 1,
            },
            colors: ['#157bb7', '#fef208', '#2daffc', '#f7b719'],
        };

        var sendOutChart = new ApexCharts(document.querySelector('#send-out-energy-chart'), options);
        sendOutChart.render();

        function fetch_send_out_energy_data(energy_year, callback, energy_year_comparison = null) {
            $.ajax({
                url: `{{ route('dashboard.send_out_chart') }}`,
                type: 'post',
                data: {
                    _token: `{{ csrf_token() }}`,
                    year: energy_year,
                    yearComparison: energy_year_comparison,
                },
                success: function (resp) {
                    callback(resp);
                    console.log(resp);
                },
                error: function (err) {
                    alert(err.responseJSON.message);
                },
            });
        }

        function get_send_out_energy_chart(energy_year, energy_year_comparison = null) {
            if (sendOutChart)
                sendOutChart.updateSeries([
                    {
                        data: [],
                    },
                ]);

            fetch_send_out_energy_data(
                energy_year,
                function (resp) {
                    currentYearSendOutEnergyResponse = resp;
                    sendOutChart.updateOptions({
                        xaxis: {
                            categories: resp.categories,
                        },
                        series: resp.seriesData,
                    });
                },
                energy_year_comparison,
            );
        }
    });
</script>
