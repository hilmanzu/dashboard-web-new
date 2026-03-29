<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LNGNominationDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'start_time'=>$this->start_time,
            'end_time'=>$this->end_time,
            'tua'=>$this->tua,
            'total'=>$this->total,
            'pli_availability'=>$this->pli_availability,
            'is_revisioin'=>$this->is_revision,
            'status'=>'-',
        ];
    }
}
