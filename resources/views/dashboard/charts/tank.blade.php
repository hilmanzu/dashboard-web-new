<div class="row mb-4">
    <style>
        main {
            width: 100%;
            display: flex;
            flex-flow: wrap;
            justify-content: center;
            align-items: end;
            z-index: 5;
        }

        .desc {
            display: flex;
            flex-flow: column;
            justify-content: center;
            align-items: center;
        }

        .desc::after {
          content: '';
          position: absolute;
          top: 0;
          left: 0;
          width: 100%;
          height: 100%;
          background-color: #3b46d3;
          mix-blend-mode: color-dodge;
          border-radius: 50%;
        }

        .desc p {
            color: white !important;
            mix-blend-mode: difference;
            font-size: 1em;
        }

        .desc h2 {
            color: white !important;
            mix-blend-mode: difference;
            font-size: 1em;
        }

        .desc * {
            margin: 0;
        }

        .circle-container {
            position: relative;
            width: 150px;
            height: 150px;
            margin: 2em;
        }

        .circle-container>* {
            position: absolute;
            top: -10px;
            left: -10px;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 10px solid #e7e8e9;
        }

        .circle {
            background: white;
        }

        .wave {
            background: url({{ asset('images/wave.svg') }}) repeat-x;
            opacity: 0.8;
        }

        .wave-below {
            background-color: #3b46d3;
        }

        @keyframes fill-wave {
            from {
                background-position: -300px 110%;
            }
        }

        @keyframes fill-below {
            from {
                clip-path: polygon(0% 100%, 0% 100%, 100% 100%, 100% 100%);
            }
        }

        :root {
            --ease-in: cubic-bezier(0.58, 0.42, 1, 1);
            --ease-out: cubic-bezier(0, 0, 0.42, 0.58);
        }

        .wave {
            animation-duration: 5s, 6s;
            animation-delay: 0s, 5s;
            animation-fill-mode: forwards, none;
            animation-iteration-count: 1, infinite;
            animation-timing-function: linear, linear;
            /* animation-property: none, alternate; */
        }

        .wave:nth-child(2) {
            animation-duration: 5s, 11s;
        }

        .wave:nth-child(3) {
            animation-duration: 5s, 13s;
        }

        @keyframes rise-up {
            from {
                transform: translateY(100px);
                opacity: 0;
            }

            70% {
                transform: translateY(-10px);
            }
        }

        .desc * {
            animation: 1s 6s both rise-up;
        }

        .desc p {
            color: white;
        }

        @foreach ($tanks as $key => $tank)
            @php
              $percentage = round(110 - $tank['value'] / $tank['max'] * 100);
            @endphp
            @keyframes wave-{{ $key }} {
                0% {
                  background-position: -300px {{ $percentage }}%;
                }
                100% {
                  background-position: 300px {{ $percentage }}%;
                }
            }

            .wave._{{ $key }} {
                border: 0;
                background-position: 300px {{ $percentage }}%;
                animation-name: fill-wave, wave-{{ $key }};
            }

            .wave-below._{{ $key }} {
                animation: 5s linear fill-below;
                clip-path: polygon(0% 110%, 0% {{ $percentage + 100 / ($percentage) }}%, 110% {{ $percentage + 100 / ($percentage) }}%, 110% 110%);
            }
        @endforeach

        .hull {
          position: absolute;
          width: calc(100% - 3rem);
          height: 100%;
          background-image: url({{ asset('images/hull.svg') }});
          background-size: 100%;
          background-repeat: no-repeat;
          background-position: bottom;
          /*  */
        }
    </style>
    <style>
        @keyframes sway {
            0%,
            100% {
                transform: rotate(-2deg);
            }
            50% {
                transform: rotate(2deg);
            }
        }

        .sway {
            animation: sway 8s infinite;
        }

        .ship {
            position: absolute;
            width: 100%;
            height: 300px;
            -webkit-transform-origin: bottom;
            -moz-transform-origin: bottom;
            transform-origin: bottom;
            display: flex;
        }

        .superstructure {
            position: absolute;
            width: 210px;
            height: 150px;
            margin-left: 10%;
        }

        .deck {
            position: absolute;
            width: 100px;
            height: 150px;
        }

        .lower-deck {
            position: absolute;
            bottom: 0;
            width: 100px;
            height: 100px;
            background-color: white;
            clip-path: polygon(0% 100%, 20% 0%, 100% 0%, 100% 100%);
        }

        .funnel {
            position: absolute;
            left: 60%;
            top: 0;
            margin-left: -20px;
            width: 40px;
            height: 50px;
        }

        .lower-funnel {
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 50%;
            background-color: #222222;
        }

        .smoker {
            position: absolute;
            top: 0;
            width: 50%;
            height: 50%;
            background-color: #58575c;
            left: 50%;
            margin-left: -25%;
            clip-path: polygon(0% 100%, 0% 40%, 100% 0%, 100% 100%);
        }

        .lower-line {
            position: absolute;
            bottom: 0;
            background-color: #58575c;
            width: 100%;
            height: 5px;
        }

        .bridge {
            position: absolute;
            right: 0;
            bottom: 0;
            width: 100px;
            height: 120px;
            background-color: white;
            clip-path: polygon(
                0% 100%,
                0% 30%,
                50% 30%,
                50% 10%,
                45% 10%,
                45% 0%,
                90% 0%,
                90% 10%,
                100% 10%,
                90% 20%,
                90% 100%
            );
        }

        .window {
            background-color: #003f5f;
            width: 10px;
            height: 10px;
        }

        .door {
            background-color: #003f5f;
            width: 10px;
            height: 20px;
            border-radius: 5px 5px 0 0;
        }

        .windows {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .windows-row {
            display: flex;
            flex-direction: row;
            justify-content: space-between;
        }

        .ship-hull {
            position: absolute;
            width: 100%;
            height: calc(100% - 150px);
            bottom: 0;
        }

        .upper-hull {
            width: 100%;
            height: 50%;
            background-color: #ae3b20;
            clip-path: polygon(0% 100%, 0% 30%, 5% 30%, 5% 10%, 8% 0%, 80% 0%, 80% 100%);
            border-radius: 20px;
        }

        .front-hull {
            position: absolute;
            width: 300px;
            height: 60%;
            background: #ae3b20;
            /* skew */
            transform: skewX(-47deg);
            border-radius: 14px 10px 0px 18px;
            top: -10%;
            right: 7.5%;
        }

        .bulbous-bow {
            width: 200px;
            height: calc(50% + 1px);
            background-color: #591814;
            border-radius: 0 100% 100% 0;
            position: absolute;
            right: 5%;
            bottom: 0;
            z-index: 3;
        }

        .propeller {
            position: absolute;
            width: 100px;
            height: 40px;
            background-color: #591814;
            border-radius: 100% 0 0 100%;
            bottom: 0;
            left: 75px;
        }

        .lower-hull {
            margin-top: -1px;
            height: calc(50% + 1px);
            width: 100%;
            background-color: #591814;
            clip-path: polygon(12px 0%, 15% 40%, 15% 100%, 85% 100%, 85% 0%);
            z-index: 5;
            position: absolute;
        }
    </style>
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Kapasitas Tank - {{ $date }}</h4>
            </div>
            <div
                class="card-body"
            >
                <div class="container-fluid">
                    <main>
                        @php
                            $i = 0;
                        @endphp

                        @foreach ($tanks as $key => $tank)
                            @php
                                $i++;
                            @endphp

                            <div class="circle-container">
                                <div class="circle"></div>
                                <div class="wave _{{ $key }}"></div>
                                <div class="wave _{{ $key }}"></div>
                                <div class="wave _{{ $key }}"></div>
                                <div class="wave-below _{{ $key }}"></div>
                                <div class="desc _{{ $key }}">
                                    <h2>Tank {{ $i }}</h2>
                                    <p>
                                        {{ number_format($tank['value'], 2, ',', '.') }} M
                                        <sup style="margin-left: -5px">3</sup>
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </main>
                </div>
            </div>
        </div>
    </div>
</div>
