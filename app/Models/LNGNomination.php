<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LNGNomination extends Model
{
    use HasFactory;

    protected $table = "lng_nominations";
    const LNG_NOMINATION_STATUS_INFO = "info";
    const LNG_NOMINATION_STATUS_ON_PROGRESS = "progress";
    const LNG_NOMINATION_STATUS_REVISION = "revision";
    const LNG_NOMINATION_STATUS_NOMINATED = "nominated";
    const LNG_NOMINATION_STATUS_DONE = "done";

    protected $fillable = [
        'nomination_date',
        'time_to_receive_nomination',
        'effective_date',
        'distribution_date',
        'revision_date',
        'tua_bbtud',
        'pgn_bbtud',
        'total_bbtud',
        'confirmation_bbtud',
        'ghv',
        'conversion_unit',
        'tua_mmscfd',
        'pgn_mmscfd',
        'total_mmscfd',
        'availability_mmscfd',
        'total_revision',
        'status',
        'created_by'
    ];

    public static function booted()
    {
        static::creating(function (LNGNomination $LNGNomination) {
            $LNGNomination->status = self::LNG_NOMINATION_STATUS_INFO;
        });
    }

    public function days()
    {
        return $this->hasMany(LNGNominationDay::class, 'lng_nomination_id', 'id');
    }

    public function details()
    {
        return $this->hasManyThrough(LNGNominationDetail::class, LNGNominationDay::class, 'lng_nomination_id', 'lng_nomination_day_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public static function internalStatus($status)
    {
        $value = "-";
        switch ($status) {
            case static::LNG_NOMINATION_STATUS_INFO:
                $value = "Info";
                break;
            case static::LNG_NOMINATION_STATUS_NOMINATED:
                $value = "Nominated Accepted";
                break;
            case static::LNG_NOMINATION_STATUS_ON_PROGRESS:
                $value = "On Progress";
                break;
            case static::LNG_NOMINATION_STATUS_REVISION:
                $value = "Need Revision";
                break;
            case static::LNG_NOMINATION_STATUS_DONE:
                $value = "Done";
                break;
        }
        return $value;
    }

    public static function externalStatus($status)
    {
        $value = "-";
        switch ($status) {
            case static::LNG_NOMINATION_STATUS_INFO:
                $value = "Submitted";
                break;
            case static::LNG_NOMINATION_STATUS_NOMINATED:
                $value = "Nominated Accepted";
                break;
            case static::LNG_NOMINATION_STATUS_ON_PROGRESS:
                $value = "On Progress";
                break;
            case static::LNG_NOMINATION_STATUS_REVISION:
                $value = "Need Revision";
                break;
            case static::LNG_NOMINATION_STATUS_DONE:
                $value = "Done";
                break;
        }
        return $value;
    }

    private function decimalFormat($value, $decimals = 2)
    {
        if (isset($value)) {
            return number_format((float)$value, $decimals, '.', '');
        }
        return '-';
    }

    public function tua_bbtud_formated()
    {
        return $this->decimalFormat($this->tua_bbtud);
    }

    public function pgn_bbtud_formatted()
    {
        return $this->decimalFormat($this->pgn_bbtud);
    }

    public function total_bbtud_formatted()
    {
        return $this->decimalFormat($this->total_bbtud);
    }

    public function confirmation_formatted()
    {
        return $this->decimalFormat($this->pli_availability_total);
    }

    public function ghv_formatted()
    {
        return $this->decimalFormat($this->ghv, 5);
    }

    public function tua_mmscfd_formatted()
    {
        return $this->decimalFormat($this->tua_mmscfd);
    }

    public function pgn_mmscfd_formatted()
    {
        return $this->decimalFormat($this->pgn_mmscfd);
    }

    public function total_mmscfd_formatted()
    {
        return $this->decimalFormat($this->total_mmscfd);
    }

    public function availability_ghv_formatted()
    {
        return $this->decimalFormat($this->confirmation_ghv);
    }
    
    function company(){
        return $this->hasOne(Company::class, 'id', 'company_id');
    }

    public static function StoreLNG($payload, $id = null)
    {
        $user_id = Auth::id();
        if (isset($payload['status'])) {
            if ($payload['status'] == LNGNomination::LNG_NOMINATION_STATUS_NOMINATED) {
                $current_time = now();
                $payload['time_to_receive_nomination'] = $current_time;
                date_add($current_time, date_interval_create_from_date_string('1 day'));
                $payload['effective_date'] = $current_time;
            }

            if ($payload['status'] == LNGNomination::LNG_NOMINATION_STATUS_REVISION && $id != null) {
                $selectedData = LNGNomination::find($id);
                $total_revision = $selectedData->total_revision ?? 0;
                $payload['total_revision'] = $total_revision + 1;
            }
        }

        try {
            DB::beginTransaction();
            $LNGNomination = LNGNomination::where('id', $id)->first();
            if ($LNGNomination == null) {
                $LNGNomination = new LNGNomination();
                $LNGNomination->created_by = $user_id;
                $LNGNomination->company_id = Auth::user()->company->id;
            } else {
                if ($LNGNomination->status == LNGNomination::LNG_NOMINATION_STATUS_REVISION) {
                    $LNGNomination->status = LNGNomination::LNG_NOMINATION_STATUS_INFO;
                }
                
                if (isset($payload['ghv']) && isset($payload['isNominated'])) {
                    $LNGNomination->status = LNGNomination::LNG_NOMINATION_STATUS_NOMINATED;
                }
            }
            
            $LNGNomination->nomination_date = $payload['nomination_date'] ?? null;
            $LNGNomination->time_to_receive_nomination = $payload['received_date'] ?? null;
            $LNGNomination->effective_date = $payload['effective_date'] ?? null;
            $LNGNomination->distribution_date = $payload['distribution_date'] ?? null;
            $LNGNomination->save();

            $tua_total = 0;
            $pgn_total = 0;
            $bbtud_total = 0;
            $pli_availability = 0;
            $i = 0;
            $ghv = $payload['ghv'] ?? 0;
            $detailsLNGID = [];
            $LNGNominationDetails = array();

            foreach ($payload['days'] as $day) {
                $startTime = "00:00";
                $endTime = date('H:i', strtotime($startTime.'+1 hour'));
                
                $LNGNominationDay = LNGNominationDay::updateOrCreate(['lng_nomination_id' => $LNGNomination->id, 'operation_day' => $day['operation_day']], ['lng_nomination_id' => $LNGNomination->id, 'operation_day' => $day['operation_day'], 'operation_date' => $day['operation_date']]);
                foreach ($day['details'] as $detail) {
                    $is_revision = $detail['is_revision'] ?? false;
                    $hourly_tua_mmscfd = $ghv == 0 ? 0 : ($detail['tua'] * $ghv) / 1000;
                    $hourly_pgn_mmscfd = $ghv == 0 ? 0 : ($detail['pgn'] * $ghv) / 1000;
                    $hourly_total_mmscfd = $hourly_tua_mmscfd + $hourly_pgn_mmscfd;
                    $hourly_availability_mmscfd = $hourly_total_mmscfd;

                    $LNGNominationDetails[] = [
                        'id' => $detail['id'] ?? null,
                        'lng_nomination_day_id' => $LNGNominationDay->id ?? null,
                        'start_time' => $startTime,
                        'end_time' => $endTime,
                        'tua' => $detail['tua'],
                        'pgn' => $detail['pgn'],
                        'total' => $detail['total'],
                        'tua_mmscfd' => $hourly_tua_mmscfd,
                        'pgn_mmscfd' => $hourly_pgn_mmscfd,
                        'total_mmscfd' => $hourly_total_mmscfd,
                        'availability_mmscfd' => $hourly_availability_mmscfd,
                        'pli_availability' => $detail['pli_availability'] ?? 0,
                        'is_revision' => $is_revision == ("on" || true) ? true : false
                    ];

                    $startTime = date('H:i', strtotime($startTime.'+1 hour'));
                    $endTime = date('H:i', strtotime($endTime.'+1 hour'));

                    if (isset($detail['id'])) {
                        $detailsLNGID[] = $detail['id'];
                    }

                    $tua_total += $detail['tua'];
                    $pgn_total += $detail['pgn'];
                    $bbtud_total += $detail['total'];
                    $pli_availability += $detail['pli_availability'] ?? 0;
                    $i++;
                }
                LNGNominationDetail::where('lng_nomination_day_id', $LNGNominationDay->id)->whereNotIn('id', $detailsLNGID)->delete();
                LNGNominationDetail::upsert($LNGNominationDetails, ['lng_nomination_day_id'], ['tua', 'pgn', 'total', 'pli_availability','tua_mmscfd','pgn_mmscfd', 'total_mmscfd','availability_mmscfd', 'is_revision']);
            }
            $tua_mmscfd = $ghv == 0 ? 0 : ($tua_total * $ghv) / 1000;
            $pgn_mmscfd = $ghv == 0 ? 0 : ($pgn_total * $ghv) / 1000;
            $total_mmscfd = $tua_mmscfd + $pgn_mmscfd;

            $totalRevision = null;
            $totalRevision = $LNGNomination->total_revision;
            
            if ($payload['isRevisionFlow'] == "true") {
                $status = self::LNG_NOMINATION_STATUS_REVISION;
            }
            
            
            $LNGNomination->update([
                // 'tua_bbtud' => $tua_total,
                // 'pgn_bbtud' => $pgn_total,
                // 'total_bbtud' => $bbtud_total,
                'tua_bbtud' => $tua_total == 0 ? 0 : $tua_total / $i,
                'pgn_bbtud' => $pgn_total == 0 ? 0 : $pgn_total / $i,
                'total_bbtud' => $bbtud_total == 0 ? 0 : $bbtud_total / $i,
                'confirmation_bbtud' => $pli_availability == 0 ? 0 : $pli_availability / $i,
                'ghv' => $ghv,
                'conversion_unit' => $payload['conversion_unit'] ?? 0,
                'tua_mmscfd' => $ghv == 0 ? 0 : (($tua_total * $ghv) / 1000) / $i,
                'pgn_mmscfd' => $ghv == 0 ? 0 : (($pgn_total * $ghv) / 1000) / $i,
                'total_mmscfd' => $total_mmscfd == 0 ? 0 : $total_mmscfd / $i,
                'availability_mmscfd' => $total_mmscfd == 0 ? 0 : $total_mmscfd / $i,
                'status' => $status ?? $LNGNomination->status,
                'total_revision' => ($payload['isRevisionFlow'] && $LNGNomination->status = LNGNomination::LNG_NOMINATION_STATUS_NOMINATED == "true") ? $totalRevision + 1 : $totalRevision,
            ]);

            if ((isset($payload['isEdited']) && $payload['isEdited'] == "true")) {
              if($LNGNomination->status == LNGNomination::LNG_NOMINATION_STATUS_NOMINATED){
                $LNGNomination->update([
                  'total_revision' => $totalRevision + 1
                ]);
              }

              $LNGNomination->update([
                'status' => self::LNG_NOMINATION_STATUS_INFO,
                'ghv' => 0,
                'tua_mmscfd' => 0,
                'pgn_mmscfd' => 0,
                'total_mmscfd' => 0,
                'availability_mmscfd' => 0,
              ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
        return $LNGNomination;
    }

}
