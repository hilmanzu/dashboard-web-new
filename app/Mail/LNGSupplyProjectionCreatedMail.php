<?php

namespace App\Mail;

use App\Models\LNGSupplyProjection;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;

class LNGSupplyProjectionCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public LNGSupplyProjection $LNGSupplyProjection;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(LNGSupplyProjection $LNGSupplyProjection)
    {
        $this->LNGSupplyProjection = $LNGSupplyProjection;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $user = Auth::user();
        $isExternal = $user->userInfo->type == 2;
        $division = $user->userInfo->division->name ?? 'Admin';
        
        $client = $isExternal ? $this->LNGSupplyProjection->cargo_owner : $division;
        return $this->view('email.lng_supply_projection.submit', [
            'client_name' => $client,
            'module_link' => route('lngSupplyProjection.index'),
        ])
            ->subject('Proyeksi Supply LNG');
    }
}
