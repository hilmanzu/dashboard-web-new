<?php

namespace App\Http\Resources;

use App\Models\LNGNomination;
use Illuminate\Http\Resources\Json\JsonResource;

class LNGNominationDayResource extends JsonResource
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
            'created_at'=>$this->created_at,
            'updated_at'=>$this->updated_at,
            'details' => LNGNominationDetailResource::collection($this->whenLoaded('details')),
        ];
    }
}
