@extends('include/admin-header', ['activePage' => 'laytimeDemurrage'])
@section('container')
    <div class="layout-page">
        <!-- Content wrapper -->
        <div class="content-wrapper">
            <div class="py-4 px-4" style="background-color: white;border-bottom-width: 1">
                <h5>Laytime & Demurrage</h5>
            </div>
            <div class="d-flex row mt-2 justify-content-around mx-2">
                <div style="height: 12px;width: 24%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 24%;background-color: #00CFE8;border-radius: 12px"></div>
                <div style="height: 12px;width: 24%;background-color: #A8AAAE;border-radius: 12px"></div>
                <div style="height: 12px;width: 24%;background-color: #A8AAAE;border-radius: 12px"></div>
            </div>
            <div class="d-flex justify-content-center align-item-center" style="margin: 5%;height: 100%;">
                <!-- Ajax Sourced Server-side -->
                <div class="card">
                    <div class="col-12 p-4">
                        <div class="content-header mb-3">
                            <h5 class="mb-0">Informasi STS</h5>
                        </div>
                        <hr />
                        <form action="{{ route('laytimeDemurrage.updateSts', $laytimeDemurrage->id) }}" method="post"
                            id="storeRequestInformation" enctype="multipart/form-data" class="needs-validation" novalidate>
                            {{ method_field('PUT') }}
                            @csrf
                            <div class="row g-3">
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="scheduledSts">Vessel Arrived*</label>
                                    <div class="input-group date" id="scheduledSts" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="scheduledSts" data-target="#scheduledSts" name="scheduledSts"
                                            value="{{ !is_null($laytimeDemurrage->scheduled_sts) ? \Carbon\Carbon::parse($laytimeDemurrage->scheduled_sts)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#scheduledSts"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                    <input type="hidden" class="form-control" name="laytimeDemurrageId"
                                        value="{{ $laytimeDemurrage->id }}" required />
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="norTendered">N.O.R Tendered*</label>
                                    <div class="input-group date" id="norTendered" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="norTendered" data-target="#norTendered" name="norTendered"
                                            value="{{ !is_null($laytimeDemurrage->nor_tendered) ? \Carbon\Carbon::parse($laytimeDemurrage->nor_tendered)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#norTendered"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="pilotOnBoard">Pilot on Board*</label>
                                    <div class="input-group date" id="pilotOnBoard" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="pilotOnBoard" data-target="#pilotOnBoard" name="pilotOnBoard"
                                            value="{{ !is_null($laytimeDemurrage->pilot_on_board) ? \Carbon\Carbon::parse($laytimeDemurrage->pilot_on_board)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#pilotOnBoard"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="fistLine">Fist Line*</label>
                                    <div class="input-group date" id="fistLine" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="fistLine" data-target="#fistLine" name="fistLine"
                                            value="{{ !is_null($laytimeDemurrage->fist_line) ? \Carbon\Carbon::parse($laytimeDemurrage->fist_line)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#fistLine"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="allFast">All Fast*</label>
                                    <div class="input-group date" id="allFast" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="allFast" data-target="#allFast" name="allFast"
                                            value="{{ !is_null($laytimeDemurrage->all_fast) ? \Carbon\Carbon::parse($laytimeDemurrage->all_fast)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#allFast"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="surveyorOnBoard">Surveyor on Board*</label>
                                    <div class="input-group date" id="surveyorOnBoard" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="surveyorOnBoard" data-target="#surveyorOnBoard" name="surveyorOnBoard"
                                            value="{{ !is_null($laytimeDemurrage->surveyor_on_board) ? \Carbon\Carbon::parse($laytimeDemurrage->surveyor_on_board)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#surveyorOnBoard"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="norAccepted">N.O.R Accepted*</label>
                                    <div class="input-group date" id="norAccepted" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="norAccepted" data-target="#norAccepted" name="norAccepted"
                                            value="{{ !is_null($laytimeDemurrage->nor_accepted) ? \Carbon\Carbon::parse($laytimeDemurrage->nor_accepted)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#norAccepted"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="commandConnectionForVaporHose">Commanced
                                        Connection of Vapor Hose*</label>
                                    <div class="input-group date" id="commandConnectionForVaporHose"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="commandConnectionForVaporHose"
                                            data-target="#commandConnectionForVaporHose"
                                            name="commandConnectionForVaporHose"
                                            value="{{ !is_null($laytimeDemurrage->command_connection_of_vapor_hose) ? \Carbon\Carbon::parse($laytimeDemurrage->command_connection_of_vapor_hose)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#commandConnectionForVaporHose"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="completedConnectionOfVaporHose">Completed
                                        Connection of Vapor Hose*</label>
                                    <div class="input-group date" id="completedConnectionOfVaporHose"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="completedConnectionOfVaporHose"
                                            data-target="#completedConnectionOfVaporHose"
                                            name="completedConnectionOfVaporHose"
                                            value="{{ !is_null($laytimeDemurrage->completed_connection_of_vapor_hose) ? \Carbon\Carbon::parse($laytimeDemurrage->completed_connection_of_vapor_hose)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#completedConnectionOfVaporHose"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="commencedConnectionOfLiquidHose">Commenced
                                        Connection of Liquid Hose*</label>
                                    <div class="input-group date" id="commencedConnectionOfLiquidHose"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="commencedConnectionOfLiquidHose"
                                            data-target="#commencedConnectionOfLiquidHose"
                                            name="commencedConnectionOfLiquidHose"
                                            value="{{ !is_null($laytimeDemurrage->commenced_connection_of_liquid_hose) ? \Carbon\Carbon::parse($laytimeDemurrage->commenced_connection_of_liquid_hose)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#commencedConnectionOfLiquidHose"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="completedConnectionOfLiquidHose">Completed
                                        Connection of Liquid Hose*</label>
                                    <div class="input-group date" id="completedConnectionOfLiquidHose"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="completedConnectionOfLiquidHose"
                                            data-target="#completedConnectionOfLiquidHose"
                                            name="completedConnectionOfLiquidHose"
                                            value="{{ !is_null($laytimeDemurrage->completed_connection_of_liquid_hose) ? \Carbon\Carbon::parse($laytimeDemurrage->completed_connection_of_liquid_hose)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#completedConnectionOfLiquidHose"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="openingCustodyTransferInspection">Opening
                                        Custody Transfer Inspection*</label>
                                    <div class="input-group date" id="openingCustodyTransferInspection"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="openingCustodyTransferInspection"
                                            data-target="#openingCustodyTransferInspection"
                                            name="openingCustodyTransferInspection"
                                            value="{{ !is_null($laytimeDemurrage->opening_custody_transfer_inspection) ? \Carbon\Carbon::parse($laytimeDemurrage->opening_custody_transfer_inspection)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#openingCustodyTransferInspection"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="commencedCooldownStsHose">Commenced Cool Down
                                        STS Hoses*</label>
                                    <div class="input-group date" id="commencedCooldownStsHose"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="commencedCooldownStsHose" data-target="#commencedCooldownStsHose"
                                            name="commencedCooldownStsHose"
                                            value="{{ !is_null($laytimeDemurrage->commenced_cool_down_sts_hoses) ? \Carbon\Carbon::parse($laytimeDemurrage->commenced_cool_down_sts_hoses)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#commencedCooldownStsHose"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>

                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="completedCooldownStsHose">Completed Cool Down
                                        STS Hoses*</label>
                                    <div class="input-group date" id="completedCooldownStsHose"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="completedCooldownStsHose" data-target="#completedCooldownStsHose"
                                            name="completedCooldownStsHose"
                                            value="{{ !is_null($laytimeDemurrage->completed_cooldown_sts_hose) ? \Carbon\Carbon::parse($laytimeDemurrage->completed_cooldown_sts_hose)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#completedCooldownStsHose"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>

                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="commencedFsruTankCooldown">Commenced FSRU Tank
                                        Cooldown</label>
                                    <div class="input-group date" id="commencedFsruTankCooldown"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input"
                                            id="commencedFsruTankCooldown" data-target="#commencedFsruTankCooldown"
                                            name="commencedFsruTankCooldown"
                                            value="{{ !is_null($laytimeDemurrage->commenced_fsru_tank_cooldown) ? \Carbon\Carbon::parse($laytimeDemurrage->commenced_fsru_tank_cooldown)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#commencedFsruTankCooldown"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="completedFsruTankOthers">Completed FSRU Tank
                                        Cooldown (Tank #2, #3, #4)</label>
                                    <div class="input-group date" id="completedFsruTankOthers"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input"
                                            id="completedFsruTankOthers" data-target="#completedFsruTankOthers"
                                            name="completedFsruTankOthers"
                                            value="{{ !is_null($laytimeDemurrage->completed_fsru_tank_cooldown_others) ? \Carbon\Carbon::parse($laytimeDemurrage->completed_fsru_tank_cooldown_others)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#completedFsruTankOthers"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="commencedDischargeOfCargo">Commenced Discharge
                                        of Cargo*</label>
                                    <div class="input-group date" id="commencedDischargeOfCargo"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="commencedDischargeOfCargo" data-target="#commencedDischargeOfCargo"
                                            name="commencedDischargeOfCargo"
                                            value="{{ !is_null($laytimeDemurrage->commenced_discharge_of_cargo) ? \Carbon\Carbon::parse($laytimeDemurrage->commenced_discharge_of_cargo)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#commencedDischargeOfCargo"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="maximumRate">Maximum Rate*</label>
                                    <div class="input-group date" id="maximumRate" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="maximumRate" data-target="#maximumRate" name="maximumRate"
                                            value="{{ !is_null($laytimeDemurrage->maximum_rate) ? \Carbon\Carbon::parse($laytimeDemurrage->maximum_rate)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#maximumRate"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="rateDown">Rate Down*</label>
                                    <div class="input-group date" id="rateDown" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="rateDown" data-target="#rateDown" name="rateDown"
                                            value="{{ !is_null($laytimeDemurrage->rate_down) ? \Carbon\Carbon::parse($laytimeDemurrage->rate_down)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#rateDown"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="completedDischargeOfCargo">Completed Discharge
                                        of Cargo*</label>
                                    <div class="input-group date" id="completedDischargeOfCargo"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="completedDischargeOfCargo" data-target="#completedDischargeOfCargo"
                                            name="completedDischargeOfCargo"
                                            value="{{ !is_null($laytimeDemurrage->completed_discharge_of_cargo) ? \Carbon\Carbon::parse($laytimeDemurrage->completed_discharge_of_cargo)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#completedDischargeOfCargo"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="commencedDisconnectionOfLiquidHose">Commenced
                                        Disconnection of Liquid Hose*</label>
                                    <div class="input-group date" id="commencedDisconnectionOfLiquidHose"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="commencedDisconnectionOfLiquidHose"
                                            data-target="#commencedDisconnectionOfLiquidHose"
                                            name="commencedDisconnectionOfLiquidHose"
                                            value="{{ !is_null($laytimeDemurrage->commenced_disconnection_of_liquid_hose) ? \Carbon\Carbon::parse($laytimeDemurrage->commenced_disconnection_of_liquid_hose)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#commencedDisconnectionOfLiquidHose"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="completedDisconnectionOfLiquidHose">Completed
                                        Disconnection of Liquid Hose*</label>
                                    <div class="input-group date" id="completedDisconnectionOfLiquidHose"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="completedDisconnectionOfLiquidHose"
                                            data-target="#completedDisconnectionOfLiquidHose"
                                            name="completedDisconnectionOfLiquidHose"
                                            value="{{ !is_null($laytimeDemurrage->completed_disconnection_of_liquid_hose) ? \Carbon\Carbon::parse($laytimeDemurrage->completed_disconnection_of_liquid_hose)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#completedDisconnectionOfLiquidHose"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="commencedDisconnectionOfVaporHose">Commenced
                                        Disconnection of Vapor Hose*</label>
                                    <div class="input-group date" id="commencedDisconnectionOfVaporHose"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="commencedDisconnectionOfVaporHose"
                                            data-target="#commencedDisconnectionOfVaporHose"
                                            name="commencedDisconnectionOfVaporHose"
                                            value="{{ !is_null($laytimeDemurrage->commenced_disconnection_of_vapor_hose) ? \Carbon\Carbon::parse($laytimeDemurrage->commenced_disconnection_of_vapor_hose)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#commencedDisconnectionOfVaporHose"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="completedDisconnectionOfVaporHose">Completed
                                        Disconnection of Vapor Hose*</label>
                                    <div class="input-group date" id="completedDisconnectionOfVaporHose"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="completedDisconnectionOfVaporHose"
                                            data-target="#completedDisconnectionOfVaporHose"
                                            name="completedDisconnectionOfVaporHose"
                                            value="{{ !is_null($laytimeDemurrage->completed_disconnection_of_vapor_hose) ? \Carbon\Carbon::parse($laytimeDemurrage->completed_disconnection_of_vapor_hose)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#completedDisconnectionOfVaporHose"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="closingCustodyTransferInspection">Closing
                                        Custody Transfer Inspection*</label>
                                    <div class="input-group date" id="closingCustodyTransferInspection"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="closingCustodyTransferInspection"
                                            data-target="#closingCustodyTransferInspection"
                                            name="closingCustodyTransferInspection"
                                            value="{{ !is_null($laytimeDemurrage->closing_custody_transfer_inspection) ? \Carbon\Carbon::parse($laytimeDemurrage->closing_custody_transfer_inspection)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#closingCustodyTransferInspection"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="documentOnBoard">Document on Board*</label>
                                    <div class="input-group date" id="documentOnBoard" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="documentOnBoard" data-target="#documentOnBoard" name="documentOnBoard"
                                            value="{{ !is_null($laytimeDemurrage->document_on_board) ? \Carbon\Carbon::parse($laytimeDemurrage->document_on_board)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#documentOnBoard"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="closingMeetingAtShipSide">Closing Meeting at
                                        Ship's Side*</label>
                                    <div class="input-group date" id="closingMeetingAtShipSide"
                                        data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="closingMeetingAtShipSide" data-target="#closingMeetingAtShipSide"
                                            name="closingMeetingAtShipSide"
                                            value="{{ !is_null($laytimeDemurrage->closing_meeting_at_ship_side) ? \Carbon\Carbon::parse($laytimeDemurrage->closing_meeting_at_ship_side)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#closingMeetingAtShipSide"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="surveyorLeftVessel">Surveyor Left
                                        Vessel*</label>
                                    <div class="input-group date" id="surveyorLeftVessel" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="surveyorLeftVessel" data-target="#surveyorLeftVessel"
                                            name="surveyorLeftVessel"
                                            value="{{ !is_null($laytimeDemurrage->surveyor_left_vessel) ? \Carbon\Carbon::parse($laytimeDemurrage->surveyor_left_vessel)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#surveyorLeftVessel"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="vesselSailed">Vessel Sailed*</label>
                                    <div class="input-group date" id="vesselSailed" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" required
                                            id="vesselSailed" data-target="#vesselSailed" name="vesselSailed"
                                            value="{{ !is_null($laytimeDemurrage->vessel_sailed) ? \Carbon\Carbon::parse($laytimeDemurrage->vessel_sailed)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#vesselSailed"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="d-block form-label" for="etaNextPort">E.T.A Next Port (TLNG)</label>
                                    <div class="input-group date" id="etaNextPort" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" id="etaNextPort"
                                            data-target="#etaNextPort" name="etaNextPort"
                                            value="{{ !is_null($laytimeDemurrage->eta_next_port_tlng) ? \Carbon\Carbon::parse($laytimeDemurrage->eta_next_port_tlng)->format('d-m-Y H:i') : '' }}" />
                                        <div class="input-group-append" data-target="#etaNextPort"
                                            data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                        <div class="invalid-feedback">Form ini tidak boleh kosong.</div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between m-2 align-items-center">
                                    <a href="{{ route('laytimeDemurrage.edit', $laytimeDemurrage->id) }}"
                                        class="btn btn-secondary mx-2" id="back">
                                        <i class="ti ti-arrow-left"></i>
                                        Kembali
                                    </a>
                                    <button class="btn btn-primary btn-next" type="submit">
                                        <span class="align-middle d-sm-inline-block d-none me-sm-1">Lanjut</span>
                                        <i class="ti ti-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- /Default Icons Wizard -->
                </div>
            </div>
        </div>
    </div>
@endsection


@section('javascript')
    <script type="text/javascript">
        $('#flatpickr-date').on('focus', ({
            currentTarget
        }) => $(currentTarget).blur())
        $("#flatpickr-date").prop('readonly', false)
        $('#flatpickr-date2').on('focus', ({
            currentTarget
        }) => $(currentTarget).blur())
        $("#flatpickr-date2").prop('readonly', false)
        $(document).ready(function() {
            //Date and time picker
            $('#scheduledSts').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#norTendered').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#pilotOnBoard').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#fistLine').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#allFast').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#surveyorOnBoard').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#norAccepted').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#commandConnectionForVaporHose').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#completedConnectionOfVaporHose').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#commencedConnectionOfLiquidHose').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#completedDisconnectionOfVaporHose').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#openingCustodyTransferInspection').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#commencedCooldownStsHose').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#commencedFsruTankCooldown').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#completedFsruTankOthers').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#commencedDischargeOfCargo').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#maximumRate').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#rateDown').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#completedDischargeOfCargo').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#commencedDisconnectionOfLiquidHose').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#completedConnectionOfLiquidHose').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#completedDisconnectionOfLiquidHose').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#commencedDisconnectionOfVaporHose').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#closingCustodyTransferInspection').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#documentOnBoard').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#closingMeetingAtShipSide').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#surveyorLeftVessel').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#vesselSailed').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#closingMeetingAtShipSide').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#etaNextPort').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });

            $('#completedCooldownStsHose').datetimepicker({
                icons: {
                    time: 'far fa-clock'
                },
                format: 'DD-MM-YYYY HH:mm',
                locale: "id",
                pick12HourFormat: true
            });
        });
    </script>
@endsection
