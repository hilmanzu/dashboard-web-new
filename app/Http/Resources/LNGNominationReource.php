<?php

namespace App\Http\Resources;

use App\Models\LNGNomination;
use Illuminate\Http\Resources\Json\JsonResource;

class LNGNominationReource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'operation_day' => $this->operation_day,
            'operation_date' => $this->operation_date,
            'nomination_date' => $this->nomination_date,
            'received_date' => $this->received_date,
            'effective_date_start' => $this->effective_date_start,
            'distribution_date' => $this->distribution_date,
            'tua_total' => $this->tua_total,
            'pgn_total' => $this->pgn_total,
            'bbtud_total' => $this->bbtud_total,
            'pli_availability_total' => $this->pli_availability_total,
            'conversion_unit' => $this->conversion_unit,
            'ghv' => $this->ghv,
            'status' => $this->status,
            'internal_status' => LNGNomination::internalStatus($this->status),
            'external_status' => LNGNomination::externalStatus($this->status),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'days' => LNGNominationDayResource::collection($this->whenLoaded('days')),
            'user' => new UserResource($this->whenLoaded('user')),
        ];
    }
}
