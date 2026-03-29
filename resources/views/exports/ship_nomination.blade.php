<style>
  :root, :host, body {
    font-size: 10pt;
  }

  table, td {
    border: 1px solid black;
    border-collapse: collapse;
  }
  .no-border{
    border: none;
  }
  table td {
    padding: .5rem;
  }
  table td.no-padding {
    padding: 0;
  }
</style>
<table style="width: 100%" >
  <tr>
    <td style="width: 30%">
      <img src="{{asset('images/shipNominasi/logo.png')}}" style="width: 200px" />
    </td>
    <td style="width: 30%; text-align: center">
      <b>Ship Nomination <br> and <br> Request for Approval
    </td>
    <td style="width: 30%">
      <ul style="list-style: none; padding-inline-start: 0px;">
        <li>Owner: {{!is_null($data->ship) && !is_null($data->ship->shipOwner) ? $data->ship->shipOwner->name : ""}}</li>
        <li>Approver: {{!is_null($data->approvedBy)? $data->approvedBy->name : ""}}</li>
        <li>Date: {{!is_null($data->approved_date) ? date('d F Y', strtotime($data->approved_date)) : ""}}</li>
      </ul>
    </td>
  </tr>
</table>

<p style="padding-left: 2%">Completed form to be submitted to Hoegh LNG Operation by e-mail: <a href="mailto:operation@hoeghlng.com">operation@hoeghlng.com</a></p>

<table  style="width: 100%">
  <tr>
    <td class="no-padding" style="width: calc(100%/12)"></td>
    <td class="no-padding" style="width: calc(100%/12)"></td>
    <td class="no-padding" style="width: calc(100%/12)"></td>
    <td class="no-padding" style="width: calc(100%/12)"></td>
    <td class="no-padding" style="width: calc(100%/12)"></td>
    <td class="no-padding" style="width: calc(100%/12)"></td>
    <td class="no-padding" style="width: calc(100%/12)"></td>
    <td class="no-padding" style="width: calc(100%/12)"></td>
    <td class="no-padding" style="width: calc(100%/12)"></td>
    <td class="no-padding" style="width: calc(100%/12)"></td>
    <td class="no-padding" style="width: calc(100%/12)"></td>
    <td class="no-padding" style="width: calc(100%/12)"></td>
  </tr>
  <tr>
    <td style="text-align: center" colspan="12"><b>Request type (please tick one box only)</b></td>
  </tr>
  <tr>
    <td colspan="9">New Vessel – Compatibility study:</td>
    <td colspan="3" style="text-align: center">{{$data->request_type == "new_vessel_compatibility_study" ? "✓" : ""}}</td>
  </tr>
  <tr>
    <td colspan="9">Registered/Approved Vessel – Safety screening (vetting):</td>
    <td colspan="3" style="text-align: center">{{$data->request_type == "new_vessel_compatibility_study" ? "" : "✓"}}</td>
  </tr>
  <tr>
    <td style="text-align: center" colspan="12"><b>Requesting Company Information</b></td>
  </tr>
  <tr>
    <td colspan="2" style="height: 5vh">Requesting <br> Company Name</td>
    <td colspan="4">{{!is_null($data->client) ? $data->client->name : ""}}</td>
    <td colspan="2">Contact details</td>
    <td colspan="4">{{$data->contact_info}}</td>
  </tr>
  <tr>
    <td style="text-align: center" colspan="12"><b>Ship Information</b></td>
  </tr>
  <tr>
    <td colspan="2" style="height: 5vh">Ship name:</td>
    <td colspan="4">{{!is_null($data->ship) ? $data->ship->name : ""}}</td>
    <td colspan="2">IMO No.:</td>
    <td colspan="4">{{!is_null($data->ship) ? $data->ship->imo_number : ""}}</td>
  </tr>
  <tr>
    <td colspan="2" style="height: 5vh">Scheduled<br>lifting<br>(loading) date:</td>
    <td colspan="4">{{date('d F Y', strtotime($data->scheduled_loading))}}</td>
    <td colspan="2">Scheduled unloading date:</td>
    <td colspan="4">{{date('d F Y', strtotime($data->scheduled_unloading))}}</td>
  </tr>
  <tr>
    <td colspan="2" style="height: 5vh">Ship Owner:</td>
    <td colspan="4">{{!is_null($data->ship) && !is_null($data->ship->shipOwner) ? $data->ship->shipOwner->contact_name : ""}}</td>
    <td colspan="2">Contact<br>details:</td>
    <td colspan="4">
      <ul style="list-style: none; padding-inline-start: 0px;">
        <li>Name : {{!is_null($data->ship) && !is_null($data->ship->shipOwner) ? $data->ship->shipOwner->contact_name : ""}}</li>
        <li>Tel : {{!is_null($data->ship) && !is_null($data->ship->shipOwner) ? $data->ship->shipOwner->telephone : ""}}</li>
        <li>Mobile: {{!is_null($data->ship) && !is_null($data->ship->shipOwner) ? $data->ship->shipOwner->handphone : ""}}</li>
        <li>Fax : {{!is_null($data->ship) && !is_null($data->ship->shipOwner) ? $data->ship->shipOwner->fax : ""}}</li>
        <li>Email: {{!is_null($data->ship) && !is_null($data->ship->shipOwner) ? $data->ship->shipOwner->email : ""}}</li>
      </ul>
    </td>
  </tr>
  <tr>
    <td colspan="2" style="height: 5vh">Ship Operator:</td>
    <td colspan="4">{{!is_null($data->shipOperator) ? $data->shipOperator->name : ""}}</td>
    <td colspan="2">Contact<br>details:</td>
    <td colspan="4">
      <ul style="list-style: none; padding-inline-start: 0px;">
        <li>Name : {{!is_null($data->shipOperator) ? $data->shipOperator->contact_name : ""}}</li>
        <li>Tel : {{!is_null($data->shipOperator) ? $data->shipOperator->telephone : ""}}</li>
        <li>Mobile: {{!is_null($data->shipOperator) ? $data->shipOperator->handphone : ""}}</li>
        <li>Fax : {{!is_null($data->shipOperator) ? $data->shipOperator->fax : ""}}</li>
        <li>Email: {{!is_null($data->shipOperator) ? $data->shipOperator->email : ""}}</li>
      </ul>
    </td>
  </tr>
  <tr>
    <td colspan="2" style="height: 5vh">Ship Technical Management:</td>
    <td colspan="4">{{!is_null($data->shipManagementEngineer) ? $data->shipManagementEngineer->name : ""}}</td>
    <td colspan="2">Contact<br>details:</td>
    <td colspan="4">
      <ul style="list-style: none; padding-inline-start: 0px;">
        <li>Name : {{!is_null($data->shipManagementEngineer) ? $data->shipManagementEngineer->contact_name : ""}}</li>
        <li>Tel : {{!is_null($data->shipManagementEngineer) ? $data->shipManagementEngineer->telephone : ""}}</li>
        <li>Mobile: {{!is_null($data->shipManagementEngineer) ? $data->shipManagementEngineer->handphone : ""}}</li>
        <li>Fax : {{!is_null($data->shipManagementEngineer) ? $data->shipManagementEngineer->fax : ""}}</li>
        <li>Email: {{!is_null($data->shipManagementEngineer) ? $data->shipManagementEngineer->email : ""}}</li>
      </ul>
    </td>
  </tr>
</table>
<hr>
<b style="padding-left: 2%; margin-bottom: 1vh">Cargo Information</b>
<table style="width: 100%; margin-top: 10px; margin-bottom: 10px;">
  <tr>
    <td style="width: 25%">Quantity:</td>
    <td style="width: 25%">{{$data->quantity}} m<sup>3</sup></td>
    <td style="width: 25%">Density:</td>
    <td style="width: 25%">~ {{$data->density}} kg/m<sup>3</sup></td>
  </tr>
</table>
<b style="padding-left: 2%">Additional Info & Remarks (if any):</b>
<table style="width: 100%; margin-top: 10px;">
  <tr>
    <td style="height: 5vh">{{$data->additional_info}}</td>
  </tr>
</table>
<p style="padding-left: 2%;">Attachment Cargo Data Sheet</p>
<table style="width: 100%; margin-top: 10px; margin-bottom: 10px;">
  <tr>
    <td style="width: 30%">Place: Jakarta</td>
    <td style="width: 30%">Date: {{date('d F Y', strtotime($data->created_at))}}</td>
    <td style="width: 30%;height: 100px; text-align: center; vertical-align: bottom">
      @if($data->signature_type == 'digital')
        <img src="{{asset('storage/'.$data->signature_url)}}" style="width: 100px"/>
      @endif
      <p style="text-decoration: underline;margin-bottom: 0">{{$data->signatory_name}}</p>
      <p style="margin-top: 0">{{$data->signatory_position}}</p>
    </td>
  </tr>
</table>