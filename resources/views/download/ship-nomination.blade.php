<table>
  <tr>
    <td>Request Type</td>
    <td>{{$shipNomination->request_type}}</td>
  </tr>
  <tr>
    <td>Company Name</td>
    <td>{{$shipNomination->client->name}}</td>
  </tr>
  <tr>
    <td>Company Contact</td>
    <td>{{$shipNomination->client->contact_number}}</td>
  </tr>
</table>

<table>
  <tr>
    <td>Ship Name</td>
    <td>{{$shipNomination->ship->name}}</td>
  </tr>
  <tr>
    <td>No. IMO</td>
    <td>{{$shipNomination->ship->imo_number}}</td>
  </tr>
  <tr>
    <td>Scheduled Lifting (Loading)</td>
    <td>{{$shipNomination->scheduled_loading}}</td>
  </tr>
  <tr>
    <td>Scheduled Unloading</td>
    <td>{{$shipNomination->scheduled_unloading}}</td>
  </tr>
</table>

<table>
  <tr>
    <td>Ship Owner</td>
    <td>{{$shipNomination->ship->shipOwner->name}}</td>
  </tr>
  <tr>
    <td>Name</td>
    <td>{{$shipNomination->ship->shipOwner->contact_name}}</td>
  </tr>
  <tr>
    <td>Address</td>
    <td>{{$shipNomination->ship->shipOwner->address}}</td>
  </tr>
  <tr>
    <td>Phone Number</td>
    <td>{{$shipNomination->ship->shipOwner->address}}</td>
  </tr>
  <tr>
    <td>Handphone Number</td>
    <td>{{$shipNomination->ship->shipOwner->telephone}}</td>
  </tr>
  <tr>
    <td>Fax</td>
    <td>{{$shipNomination->ship->shipOwner->handphone}}</td>
  </tr>
  <tr>
    <td>Email</td>
    <td>{{$shipNomination->ship->shipOwner->fax}}</td>
  </tr>
</table>

<table>
  <tr>
    <td>Ship Operator</td>
    <td>{{$shipNomination->shipOperator->name}}</td>
  </tr>
  <tr>
    <td>Name</td>
    <td>{{$shipNomination->shipOperator->contact_name}}</td>
  </tr>
  <tr>
    <td>Phone Number</td>
    <td>{{$shipNomination->shipOperator->address}}</td>
  </tr>
  <tr>
    <td>Handphone Number</td>
    <td>{{$shipNomination->shipOperator->telephone}}</td>
  </tr>
  <tr>
    <td>Fax</td>
    <td>{{$shipNomination->shipOperator->handphone}}</td>
  </tr>
  <tr>
    <td>Email</td>
    <td>{{$shipNomination->shipOperator->fax}}</td>
  </tr>
</table>

<table>
  <tr>
    <td>Ship Technical Management</td>
    <td>{{$shipNomination->shipManagementEngineer->name}}</td>
  </tr>
  <tr>
    <td>Name</td>
    <td>{{$shipNomination->shipManagementEngineer->contact_name}}</td>
  </tr>
  <tr>
    <td>Phone Number</td>
    <td>{{$shipNomination->shipManagementEngineer->address}}</td>
  </tr>
  <tr>
    <td>Handphone Number</td>
    <td>{{$shipNomination->shipManagementEngineer->telephone}}</td>
  </tr>
  <tr>
    <td>Fax</td>
    <td>{{$shipNomination->shipManagementEngineer->handphone}}</td>
  </tr>
  <tr>
    <td>Email</td>
    <td>{{$shipNomination->shipManagementEngineer->fax}}</td>
  </tr>
</table>