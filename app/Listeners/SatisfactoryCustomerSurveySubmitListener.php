<?php

namespace App\Listeners;

use App\Events\SatisfactoryCustomerSurveySubmitEvent;
use App\Mail\CustomerComplainSubmit;
use App\Mail\CustomerSatisfactorySubmit;
use App\Models\SurveyResponse;
use App\Models\User;
use App\Models\UserInfo;
use App\Models\Division;
use App\Notifications\SatisfactoryCustomerSurveySubmittedNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

class SatisfactoryCustomerSurveySubmitListener
{
  public SurveyResponse $survey;

  /**
   * Create the event listener.
   *
   * @return void
   */
  public function __construct(SurveyResponse $survey)
  {
    $this->survey = $survey;
  }

  /**
   * Handle the event.
   *
   * @param \App\Events\SatisfactoryCustomerSurveySubmitEvent $event
   * @return void
   */
  public function handle(SatisfactoryCustomerSurveySubmitEvent $event)
  {
    $users = User::with('userInfo.division')->whereHas('userInfo.division', function ($query) {
      $query->whereIn('division_id', Division::getIdsFromName('Komersial'));
    })->get();
    $pengisi = User::find($event->survey->user_id);
    // External submitters may not have a company / userInfo / external_attributes
    // populated. Guard every hop so a missing department never aborts the survey
    // submission (previously threw "Attempt to read property department on null").
    $perusahaan = $pengisi?->company?->name ?? '';
    $ext_attr = json_decode($pengisi?->userInfo?->external_attributes ?? '');
    $dept_pengisi = $ext_attr?->department ?? '';

    Notification::send($users, new SatisfactoryCustomerSurveySubmittedNotification($event->survey));

    $email = 'komersial@pgnlng.co.id';
    $systemName = $dept_pengisi !== '' ? $perusahaan . " departemen " . $dept_pengisi : $perusahaan;
    $payload = [
      'system_name' => $systemName,
      'module_link' => route('survey.index'),
      'send_to' => $email
    ];
    Mail::to($email)->send(new CustomerSatisfactorySubmit($payload));
  }
  // public function handle(SatisfactoryCustomerSurveySubmitEvent $event)
  // {

  //     // all internal users
  //     $users = User::with('userInfo.division')->whereHas('userInfo.division', function($query) {
  //         $query->whereIn('division_id', Division::getIdsFromName('Komersial'));
  //     })->get();

  //     $pengisi = User::find($event->survey->user_id);
  //     $perusahaan = $pengisi->company->name;
  //     $ext_attr = json_decode($pengisi->userInfo->external_attributes);
  //     $dept_pengisi = $ext_attr->department;


  //     Notification::send($users, new SatisfactoryCustomerSurveySubmittedNotification($event->survey));

  //     foreach ($users as $user) {
  //         // $email = 'test@gmail.com';
  //         $payload = [
  //             'system_name' => $perusahaan." departemen ".$dept_pengisi,
  //             'module_link' => route('survey.index'),
  //             'send_to' => $user->email
  //         ];
  //         Mail::to($user->email)->send(new CustomerSatisfactorySubmit($payload));
  //     }

  // }
}
