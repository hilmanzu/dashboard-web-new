<?php

namespace App\Mail;

use App\Models\LaytimeDemurrage;
use Carbon\Carbon;
use Carbon\CarbonInterval;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LaytimeDemurrageSubmitMail extends Mailable
{
    use Queueable, SerializesModels;

    public LaytimeDemurrage $laytimeDemurrage;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(LaytimeDemurrage $laytimeDemurrage)
    {
        $this->laytimeDemurrage = $laytimeDemurrage;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $allowedLaytime = $this->laytimeDemurrage->allowed_time;
        $allFast = new Carbon($this->laytimeDemurrage->all_fast);
        $pilotOnBoard = new Carbon($this->laytimeDemurrage->pilot_on_board);
        $completedDisconnectionOfLiquidHose = new Carbon($this->laytimeDemurrage->completed_disconnection_of_liquid_hose);
        $completedDisconnectionOfVaporHose = new Carbon($this->laytimeDemurrage->completed_disconnection_of_vapor_hose);
        $documentOnBoard = new Carbon($this->laytimeDemurrage->document_on_board);
        
        $berthing = $allFast->diffInMinutes($pilotOnBoard);
        $allTimeCDLH = $allFast->diffInMinutes($completedDisconnectionOfLiquidHose);
        $allTimeCDVH = $allFast->diffInMinutes($completedDisconnectionOfVaporHose);
        $allTimeDob = $allFast->diffInMinutes($documentOnBoard);

        $cascadeBerthing = CarbonInterval::minutes($berthing)->cascade();
        $cascadeAllTimeCDLH = CarbonInterval::minutes($allTimeCDLH)->cascade();
        $cascadeAllTimeCDVH = CarbonInterval::minutes($allTimeCDVH)->cascade();
        $cascadeAllTimeDOB = CarbonInterval::minutes($allTimeDob)->cascade();
        $minTimeFormat = min($allTimeCDLH, $allTimeCDVH, $allTimeDob);
        $cascadeMinTimeFormat = CarbonInterval::minutes($minTimeFormat)->cascade();

        $data['berthingFormat'] = $cascadeBerthing->d > 0 ? $cascadeBerthing->d * 24 : $cascadeBerthing->h . ':' . $cascadeBerthing->i;
        $data['allTimeCDLHFormat'] = ($cascadeAllTimeCDLH->d > 0 ? $cascadeAllTimeCDLH->d * 24 + $cascadeAllTimeCDLH->h : $cascadeAllTimeCDLH->h) . ':' . $cascadeAllTimeCDLH->i;
        $data['allTimeCDVHFormat'] = ($cascadeAllTimeCDVH->d > 0 ? $cascadeAllTimeCDVH->d * 24 + $cascadeAllTimeCDVH->h : $cascadeAllTimeCDVH->h) . ':' . $cascadeAllTimeCDVH->i;
        $data['allTimeDOBFormat'] = ($cascadeAllTimeDOB->d > 0 ? $cascadeAllTimeDOB->d * 24 + $cascadeAllTimeDOB->h : $cascadeAllTimeDOB->h) . ':' . $cascadeAllTimeDOB->i;
        $data['minTimeFormat'] = ($cascadeMinTimeFormat->d > 0 ? $cascadeMinTimeFormat->d * 24 + $cascadeMinTimeFormat->h : $cascadeMinTimeFormat->h) . ':' . $cascadeMinTimeFormat->i;

        $data['berthingHours'] = $berthing / 60;
        $data['allTimeCDLHHours'] = $allTimeCDLH / 60;
        $data['allTimeCDVHHours'] = $allTimeCDVH / 60;
        $data['allTimeDobHours'] = $allTimeDob / 60;
        $realizationTime = min($data['allTimeCDLHHours'], $data['allTimeCDVHHours'], $data['allTimeDobHours']);

        return $this->view('email.laytime_demurrage.submit', [
            'module_link' => route('laytimeDemurrage.show', $this->laytimeDemurrage->id),
            'allowed_time' => $allowedLaytime,
            'realization_time' => $realizationTime,
            'isDemurrage' => $this->laytimeDemurrage->is_demurrage,
            'companyName' => $this->laytimeDemurrage->shipNomination->client->name,
        ])
            ->subject('Laytime and Demurrage');
    }
}
