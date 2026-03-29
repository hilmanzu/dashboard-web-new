@extends('include/admin-header', ['activePage' => 'shipNomination'])
@section('container')
<div class="layout-page">
    @include('include.flash-message')
    <div class="content-wrapper position-relative">
        <div class="col">
            <div class="d-flex justify-content-between align-items-center p-4 mb-1" style="background-color: white">
                <h5>Detail Ship Nomination</h5>
                <button id="btnclose" type="button" class="btn-close"></button>
            </div>
            <div class="mb-3">
                <div class="d-flex justify-content-center align-items-center " style="background-color: white;padding-top: 20px;">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#general-information" role="tab" aria-selected="true">
                                General Information
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#ship-information" role="tab" aria-selected="false">
                                Ship Information
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="tab-content" style="margin: 0px 20%">
                    <!-- Personal Info -->
                    <div class="tab-pane fade active show" id="general-information" role="tabpanel">
                        <div class="row mx-1" style="background-color: white;border-radius: 8px">
                            <div class="d-flex flex-column p-4" style="width: 33.33%;">
                                <h6 class="mb-3">SUPPLY REALIZATION</h6>
                                <p class="card-text">-</p>
                            </div>
                            <div class="d-flex flex-column p-4" style="width: 33.33%;">
                                <h6 class="mb-3">ADMINISTRATION STATUS</h6>
                                <div class="d-flex flex-row  align-items-center">
                                    @if ($shipNomination->status == "info")
                                        <span class='badge bg-secondary' style='width:150px'>Info</span>
                                    @elseif ($shipNomination->status == "nominated")
                                        <span class='badge bg-warning' style='width:150px'>Nominated</span>
                                    @elseif ($shipNomination->status == "sscs_in_progress")
                                        <span class='badge bg-primary' style='width:150px'>SSCS (Progress)</span>
                                    @elseif ($shipNomination->status == "sscs_completed")
                                        <span class='badge bg-info' style='width:150px'>SSCS (Completed)</span>
                                    @elseif ($shipNomination->status == "completed")
                                        <span class='badge bg-success' style='width:150px'>Completed</span>
                                    @elseif ($shipNomination->status == "cancelled")
                                        <span class='badge bg-danger' style='width:150px'>Cancelled</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        {{-- col 2 --}}
                        <div class="col-md-12 my-3">
                            <div class="accordion" id="requestInformation">
                                <div class="card accordion-item">
                                    <h2 class="accordion-header" id="headingRequestInformation">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRequestInformation" aria-expanded="true" aria-controls="collapseRequestInformation">
                                            Request Information
                                        </button>
                                    </h2>
                                    <div id="collapseRequestInformation" class="accordion-collapse collapse show" aria-labelledby="headingRequestInformation" data-bs-parent="#requestInformation">
                                        <div class="accordion-body">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label>Request Type</label>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="ml-3">
                                                        @if ($shipNomination->request_type == "new_vessel_compatibility_study")
                                                        New Vessel-Compatibility Study
                                                        @elseif ($shipNomination->request_type == "registered_approved_vessel_safety_screening")
                                                        Registered/Approved Vessel-Safety Screening
                                                        @else
                                                        Belum Diisi
                                                        @endif
                                                    </label>
                                                </div>
                                                <div class="col-md-6">
                                                    <label>Company Name</label>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="ml-3">{{ $shipNomination->client->name ?? 'Belum diisi' }}</label>
                                                </div>
                                                <div class="col-md-6">
                                                    <label>Company Contact</label>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="ml-3">{{ $shipNomination->contact_info ?? 'Belum diisi' }}</label>
                                                </div>
                                                <div class="col-md-6">
                                                    <label>Approver</label>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="ml-3">-</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- col 3 --}}
                        <?php if ($shipNomination->LNGSupplyProjection) { ?>
                            <div class="col-md-12 my-3">
                                <div class="accordion" id="lngSupplyProjection">
                                    <div class="card accordion-item">
                                        <h2 class="accordion-header" id="headingLNGSupplyProjection">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLNGSupplyProjection" aria-expanded="false" aria-controls="collapseLNGSupplyProjection">
                                                Informasi Supply Projection
                                            </button>
                                        </h2>
                                        <div id="collapseLNGSupplyProjection" class="accordion-collapse collapse" aria-labelledby="headingLNGSupplyProjection" data-bs-parent="#lngSupplyProjection">
                                            <div class="accordion-body">
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label>Cargo Number</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="ml-3">{{$shipNomination->LNGSupplyProjection->cargo_number}}</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Remaining Time</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="ml-3">-</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>ETD</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="ml-3">{{$shipNomination->LNGSupplyProjection->est_departure}}</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>ETA</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="ml-3">{{$shipNomination->LNGSupplyProjection->est_arrival}}</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Cargo Owner</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="ml-3">{{$shipNomination->LNGSupplyProjection->cargo_owner}}</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>LNG Source</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="ml-3">{{$shipNomination->LNGSupplyProjection->lng_source}}</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>LNG Carrier</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="ml-3">{{$shipNomination->LNGSupplyProjection->lng_carrier}}</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Terminal</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="ml-3">{{$shipNomination->LNGSupplyProjection->terminal}}</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Nominasi LNG</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="ml-3">{{$shipNomination->LNGSupplyProjection->lng_nominated}}</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                        {{-- col 4 --}}
                        <div class="col-md-12 my-3">
                            <div class="accordion" id="additionalInformation">
                                <div class="card accordion-item">
                                    <h2 class="accordion-header" id="headingAdditionalInformation">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAdditionalInformation" aria-expanded="true" aria-controls="collapseAdditionalInformation">
                                            Additional Information
                                        </button>
                                    </h2>
                                    <div id="collapseAdditionalInformation" class="accordion-collapse collapse show" aria-labelledby="headingAdditionalInformation" data-bs-parent="#additionalInformation">
                                        <div class="accordion-body">
                                            <div class="row g-3">
                                                <div class="col-md-12">
                                                    <label class="ml-3">{{ $shipNomination->additional_info }}</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="ship-information" role="tabpanel" style="margin: 0px 20%">
                    <div class="col-md-12">
                        <div class="accordion" id="shipInformation">
                            <div class="card accordion-item">
                                <h2 class="accordion-header" id="headingShipInformation">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseShipInformation" aria-expanded="true" aria-controls="collapseShipInformation">
                                        Ship Information
                                    </button>
                                </h2>
                                <div id="collapseShipInformation" class="accordion-collapse collapse show" aria-labelledby="headingShipInformation" data-bs-parent="#shipInformation">
                                    <div class="accordion-body">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label>Ship Name</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->ship->name ?? 'Belum diisi' }}</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Company Name</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->ship->imo_number ?? 'Belum diisi' }}</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Scheduled Lifting (Loading)</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->scheduled_loading ?? 'Belum diisi' }}</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Scheduled Unloading</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->scheduled_unloading ?? 'Belum diisi' }}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- SHIP OWNER INFORMATION --}}
                    <div class="col-md-12 my-3">
                        <div class="accordion" id="shipOwnerInformation">
                            <div class="card accordion-item">
                                <h2 class="accordion-header" id="headingShipOwnerInformation">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseShipOwnerInformation" aria-expanded="true" aria-controls="collapseShipOwnerInformation">
                                        Ship Owner Information
                                    </button>
                                </h2>
                                <div id="collapseShipOwnerInformation" class="accordion-collapse collapse show" aria-labelledby="headingShipOwnerInformation" data-bs-parent="#shipOwnerInformation">
                                    <div class="accordion-body">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label>Ship Owner</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->ship->shipOwner->name ?? 'Belum diisi' }}</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Name</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->ship->shipOwner->contact_name ?? 'Belum diisi' }}</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Phone Number</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->ship->shipOwner->telephone ?? 'Belum diisi' }}</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Handphone Number</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->ship->shipOwner->handphone ?? 'Belum diisi' }}</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Fax</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->ship->shipOwner->fax ?? 'Belum diisi' }}</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Email</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->ship->shipOwner->email ?? 'Belum diisi' }}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- END SHIP OWNER INFORMATION --}}
                    {{-- SHIP OPERATOR INFORMATION --}}
                    <div class="col-md-12 my-3">
                        <div class="accordion" id="shipOwnerInformation">
                            <div class="card accordion-item">
                                <h2 class="accordion-header" id="headingShipOwnerInformation">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseShipOwnerInformation" aria-expanded="true" aria-controls="collapseShipOwnerInformation">
                                        Ship Operator Information
                                    </button>
                                </h2>
                                <div id="collapseShipOwnerInformation" class="accordion-collapse collapse show" aria-labelledby="headingShipOwnerInformation" data-bs-parent="#shipOwnerInformation">
                                    <div class="accordion-body">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label>Ship Operator</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->shipOperator->name ?? 'Belum diisi' }}</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Name</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->shipOperator->contact_name ?? 'Belum diisi' }}</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Phone Number</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->shipOperator->telephone ?? 'Belum diisi' }}</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Handphone Number</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->shipOperator->handphone ?? 'Belum diisi' }}</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Fax</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->shipOperator->fax ?? 'Belum diisi' }}</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Email</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->shipOperator->email ?? 'Belum diisi' }}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- END SHIP OPERATOR INFORMATION --}}
                    {{-- SHIP TECHNICAL MANAGEMENT INFORMATION --}}
                    <div class="col-md-12 my-3">
                        <div class="accordion" id="shipOwnerInformation">
                            <div class="card accordion-item">
                                <h2 class="accordion-header" id="headingShipOwnerInformation">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseShipOwnerInformation" aria-expanded="true" aria-controls="collapseShipOwnerInformation">
                                        Ship Technical Management Information
                                    </button>
                                </h2>
                                <div id="collapseShipOwnerInformation" class="accordion-collapse collapse show" aria-labelledby="headingShipOwnerInformation" data-bs-parent="#shipOwnerInformation">
                                    <div class="accordion-body">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label>Ship Technical Management</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->shipManagementEngineer->name ?? 'Belum diisi' }}</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Name</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->shipManagementEngineer->contact_name ?? 'Belum diisi' }}</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Phone Number</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->shipManagementEngineer->telephone ?? 'Belum diisi' }}</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Handphone Number</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->shipManagementEngineer->handphone ?? 'Belum diisi' }}</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Fax</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->shipManagementEngineer->fax ?? 'Belum diisi' }}</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Email</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->shipManagementEngineer->email ?? 'Belum diisi' }}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- END SHIP TECHNICAL MANAGEMENT INFORMATION --}}
                    <div class="col-md-12 my-3">
                        <div class="accordion" id="cargoInformation">
                            <div class="card accordion-item">
                                <h2 class="accordion-header" id="headingCargoInformation">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCargoInformation" aria-expanded="true" aria-controls="collapseCargoInformation">
                                        Cargo Information
                                    </button>
                                </h2>
                                <div id="collapseCargoInformation" class="accordion-collapse collapse show" aria-labelledby="headingCargoInformation" data-bs-parent="#cargoInformation">
                                    <div class="accordion-body">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label>Quantity (m3)</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->quantity ?? 'Belum diisi' }}</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label>Density</label>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="ml-3">{{ $shipNomination->density ?? 'Belum diisi' }}</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{--
                Modal Action Send Assignment --}}

        <div class="modal fade" id="modalassignment" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" style="margin-top: 20%">
                    <div class="modal-header">
                        <h2 class="modal-title">Assignment Confirmation</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('shipNomination.sendAssignment') }}" method="post" id="sendAssignment" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <input type="hidden" name="shipNominationId" value="{{$shipNomination->id}}" />
                            {{-- menu --}}
                            <p>Are you sure want to send assignment this ship nomination?</p>
                            {{-- end menu  --}}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-link" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Yes, Send</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="changeAdministrationStatus" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" style="margin-top: 20%">
                    <div class="modal-header">
                        <h2 class="modal-title mx-auto">Ubah Status Administrasi</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('shipNomination.updateAdministrationStatus') }}" method="post" id="updateAdministrationStatus" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-sm-12">
                                    @csrf
                                    <input type="hidden" value="{{ $shipNomination->id}}" name="shipNominationId" id="shipNominationId" />
                                    <label class="form-label" for="administrationStatus">Status</label>
                                    <select class="select2" id="administrationStatus" name="administrationStatus">
                                        <option value="sscs_in_progress">SSCS (Progress)</option>
                                        <option value="sscs_in_progress">SSCS (Completed)</option>
                                        <option value="completed">Completed</option>
                                        <option value="cancelled">Cancelled</option>
                                    </select>
                                </div>
                            </div>
                            {{-- end menu  --}}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batalkan</button>
                            <button type="submit" class="btn btn-primary">Ubah</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
        <footer class="text-center text-white" style="background-color: white; position: sticky;bottom: 0;width: 100%;">
            <div class="d-flex justify-content-end text-center p-3">
                <?php
                
                $editUrl = "";

                if(is_null($shipNomination->ship)){
                  $editUrl = "/ship-nomination/edit-ship/".$shipNomination->id;
                }
                else if(is_null($shipNomination->ship->shipOwner)){
                  $editUrl = "/ship-nomination/edit-ship-owner/".$shipNomination->id;
                }
                else if(is_null($shipNomination->shipOperator)){
                  $editUrl = "/ship-nomination/edit-ship-operator/".$shipNomination->id;
                }
                else if(is_null($shipNomination->shipManagementEngineer)){
                  $editUrl = "/ship-nomination/edit-ship-me/".$shipNomination->id;
                }
                else if(is_null($shipNomination->quantity) && is_null($shipNomination->density)){
                  $editUrl = "/ship-nomination/edit-cargo/".$shipNomination->id;
                }
                else if((is_null($shipNomination->approved_by) && is_null($shipNomination->signature_type)) || ($shipNomination->signature_type == "wet" && is_null($shipNomination->signature_url) )){
                  $editUrl = "/ship-nomination/edit-confirmation/".$shipNomination->id;
                }else{
                  $editUrl = "/ship-nomination/edit/".$shipNomination->id;
                }
                ?>

                @if($shipNomination->status != 'sscs_completed' && $shipNomination->status != 'completed'){
                  <a href="{{$editUrl}}" class="btn btn-secondary mx-2">
                      Edit
                      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil" viewBox="0 0 20 20" style="margin-left: 8px">
                          <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z" />
                      </svg>
                  </a>
                @endif
                @if (auth()->user()->userInfo->type != 2 && $shipNomination->status == 'nominated' && !is_null($shipNomination->lng_supply_projection_id))
                  <button type="button" class="btn btn-info mx-2" data-bs-toggle="modal" data-bs-target="#modalassignment">
                      Send Assignment
                      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="white" class="bi bi-arrow-right" viewBox="0 0 16 16" style="margin-left: 8px">
                          <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z" />
                      </svg>
                  </button>
                @elseif($shipNomination->status == 'nominated' && is_null($shipNomination->lng_supply_projection_id))
                  <a href="{{route('shipNomination.nominate', ["id" => $shipNomination->id])}}" class="btn btn-info mx-2">
                      Assign Projection
                      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="white" class="bi bi-arrow-right" viewBox="0 0 16 16" style="margin-left: 8px">
                          <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z" />
                      </svg>
                  </a>
                @endif
                <div class="mr-2">
                    <button type="button" class="btn btn-light" data-bs-toggle="dropdown">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-three-dots-vertical" viewBox="0 0 16 16">
                            <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z" />
                        </svg>
                    </button>
                    <ul class="dropdown-menu" style="margin-bottom: 100px">
                        @if (auth()->user()->userInfo->type != 2)
                        <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#changeAdministrationStatus">Change Administration Status</a></li>
                        @endif
                        <li><a class="dropdown-item" href="{{ route('shipNomination.download', $shipNomination->id)}}">Download</a></li>
                    </ul>
                </div>
            </div>
        </footer>
    </div>
</div>
<!--/ Content -->
@endsection

@section('javascript')
<script type="text/javascript">
    $("#btnclose").click(function() {
        window.location = `/ship-nomination/`
    });
</script>
@endsection