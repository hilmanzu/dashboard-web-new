<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $positions = array(
        array('origin_id' => '01','name' => 'Direktur Utama','direct_supervisor' => '','level' => '1','code' => 'UT'),
        array('origin_id' => '02','name' => 'Direktur Komersial','direct_supervisor' => '01','level' => '2','code' => 'KOM'),
        array('origin_id' => '03','name' => 'Direktur Keuangan & Dukungan Bisnis','direct_supervisor' => '01','level' => '2','code' => 'KEU'),
        array('origin_id' => '04','name' => 'Kepala Divisi Administrasi & Umum','direct_supervisor' => '03','level' => '3','code' => 'DAU'),
        array('origin_id' => '05','name' => 'Kepala Divisi Komersial','direct_supervisor' => '02','level' => '3','code' => 'DKO'),
        array('origin_id' => '06','name' => 'Kepala Divisi Pengembangan Bisnis','direct_supervisor' => '01','level' => '2','code' => 'DPB'),
        array('origin_id' => '07','name' => 'Kepala Divisi Keuangan','direct_supervisor' => '03','level' => '3','code' => 'DKE'),
        array('origin_id' => '10','name' => 'Kepala Biro Hukum','direct_supervisor' => '01','level' => '2','code' => 'BHK'),
        array('origin_id' => '11','name' => 'Kepala Divisi Operasi','direct_supervisor' => '02','level' => '3','code' => 'DOP'),
        array('origin_id' => '12','name' => 'Kepala Departemen K3PL','direct_supervisor' => '01','level' => '2','code' => 'K3PL'),
        array('origin_id' => '13','name' => 'Kepala Departemen Transportasi LNG','direct_supervisor' => '05','level' => '4','code' => ''),
        array('origin_id' => '14','name' => 'Kepala Departemen SDM','direct_supervisor' => '04','level' => '4','code' => 'SDM'),
        array('origin_id' => '15','name' => 'Plt Kepala Departemen Layanan Umum','direct_supervisor' => '04','level' => '4','code' => 'LUM'),
        array('origin_id' => '16','name' => 'Kepala Departemen Operasi dan Pemeliharaan','direct_supervisor' => '11','level' => '4','code' => ''),
        array('origin_id' => '17','name' => 'Kepala Departemen Perbendaharaan dan Perpajakan','direct_supervisor' => '07','level' => '4','code' => ''),
        array('origin_id' => '18','name' => 'Kepala Departemen Logistik','direct_supervisor' => '04','level' => '4','code' => 'LOG'),
        array('origin_id' => '19','name' => 'Kepala Departemen Operasi Kelautan','direct_supervisor' => '11','level' => '4','code' => ''),
        array('origin_id' => '20','name' => 'Senior Staf Administrasi Manajemen','direct_supervisor' => '12','level' => '3','code' => ''),
        array('origin_id' => '21','name' => 'Assitant Manager Hukum Korporasi','direct_supervisor' => '10','level' => '3','code' => ''),
        array('origin_id' => '22','name' => 'Supervisor Perbendaharaan dan Perpajakan','direct_supervisor' => '17','level' => '5','code' => ''),
        array('origin_id' => '23','name' => 'Assistent Manager Anggaran','direct_supervisor' => '07','level' => '4','code' => ''),
        array('origin_id' => '24','name' => 'Senior Staf Administrasi Kelogistikan','direct_supervisor' => '18','level' => '5','code' => ''),
        array('origin_id' => '25','name' => 'Senior Staf Layanan Umum','direct_supervisor' => '15','level' => '5','code' => ''),
        array('origin_id' => '26','name' => 'Supervisor Hubungan Kelembagaan','direct_supervisor' => '15','level' => '5','code' => ''),
        array('origin_id' => '27','name' => 'Supervisor Teknologi Informasi','direct_supervisor' => '15','level' => '5','code' => ''),
        array('origin_id' => '28','name' => 'Assitant Manager Hukum Kontrak','direct_supervisor' => '10','level' => '3','code' => ''),
        array('origin_id' => '29','name' => 'Assistent Manajer Akuntansi','direct_supervisor' => '07','level' => '4','code' => ''),
        array('origin_id' => '30','name' => 'Supervisor Operasi Kelautan','direct_supervisor' => '19','level' => '5','code' => ''),
        array('origin_id' => '31','name' => 'Supervisor Pengadaan','direct_supervisor' => '18','level' => '5','code' => ''),
        array('origin_id' => '32','name' => 'Supervisor Manajemen Risiko','direct_supervisor' => '06','level' => '3','code' => ''),
        array('origin_id' => '33','name' => 'Supervisor Operasi','direct_supervisor' => '16','level' => '5','code' => ''),
        array('origin_id' => '34','name' => 'Assitant Manager Shorebase','direct_supervisor' => '19','level' => '5','code' => ''),
        array('origin_id' => '35','name' => 'Assitant Manager Operasi dan Pemeliharaan','direct_supervisor' => '16','level' => '5','code' => ''),
        array('origin_id' => '36','name' => 'Supervisor Perencanaan dan Penjadwalan','direct_supervisor' => '13','level' => '4','code' => ''),
        array('origin_id' => '37','name' => 'Senior Staf Sales & Marketing Management','direct_supervisor' => '05','level' => '4','code' => ''),
        array('origin_id' => '38','name' => 'Assistant Manager K3PL','direct_supervisor' => '12','level' => '3','code' => ''),
        array('origin_id' => '39','name' => 'Supervisor Pengembangan Bisnis','direct_supervisor' => '06','level' => '3','code' => ''),
        array('origin_id' => '40','name' => 'Assitant Manager Perencanaan Bisnis','direct_supervisor' => '06','level' => '3','code' => ''),
        array('origin_id' => '41','name' => 'Kepala Terminal Khusus FSRU','direct_supervisor' => '19','level' => '5','code' => ''),
        array('origin_id' => '42','name' => 'Senior Staf Custody Transfer','direct_supervisor' => '05','level' => '4','code' => ''),
        array('origin_id' => '43','name' => 'Senior Staf Manajemen Transportasi LNG','direct_supervisor' => '05','level' => '4','code' => ''),
        array('origin_id' => '44','name' => 'Senior Staf Pengelolaan Lingkungan','direct_supervisor' => '12','level' => '3','code' => ''),
        array('origin_id' => '45','name' => 'Senior Staf Enjiniring','direct_supervisor' => '50','level' => '4','code' => ''),
        array('origin_id' => '46','name' => 'Senior Staf Pelayanan SDM','direct_supervisor' => '14','level' => '5','code' => ''),
        array('origin_id' => '47','name' => 'Assistant Manager SDM','direct_supervisor' => '14','level' => '5','code' => ''),
        array('origin_id' => '48','name' => 'Advisor Direktorat Komersial','direct_supervisor' => '02','level' => '3','code' => ''),
        array('origin_id' => '49','name' => 'Pipeline and Facility Maintenance','direct_supervisor' => '16','level' => '5','code' => ''),
        array('origin_id' => '50','name' => 'Kepala Divisi Enjiniring','direct_supervisor' => '02','level' => '3','code' => 'DEN'),
        array('origin_id' => '51','name' => 'Project Coordinator','direct_supervisor' => '50','level' => '4','code' => ''),
        array('origin_id' => '52','name' => 'Maintenance Planner','direct_supervisor' => '16','level' => '5','code' => ''),
        array('origin_id' => '53','name' => 'Business Development Analyst','direct_supervisor' => '06','level' => '3','code' => ''),
        array('origin_id' => '54','name' => 'Project Analyst','direct_supervisor' => '06','level' => '3','code' => ''),
        array('origin_id' => '55','name' => 'Project Control','direct_supervisor' => '50','level' => '4','code' => ''),
        array('origin_id' => '56','name' => 'IT Helpdesk','direct_supervisor' => '15','level' => '5','code' => ''),
        array('origin_id' => '57','name' => 'Sekretaris Direksi','direct_supervisor' => '15','level' => '5','code' => ''),
        array('origin_id' => '58','name' => 'Staf Keuangan','direct_supervisor' => '17','level' => '5','code' => ''),
        array('origin_id' => '59','name' => 'Administrasi Operasi Kelautan','direct_supervisor' => '19','level' => '5','code' => ''),
        array('origin_id' => '60','name' => 'Assistant Manager Enjiniring','direct_supervisor' => '50','level' => '4','code' => ''),
        array('origin_id' => '61','name' => 'Kepala Departemen Akuntansi & Anggaran','direct_supervisor' => '07','level' => '4','code' => ''),
        array('origin_id' => '62','name' => 'Staff Pengelola Sistem Kelogistikan','direct_supervisor' => '18','level' => '5','code' => ''),
        array('origin_id' => '64','name' => 'Staff Perpajakan','direct_supervisor' => '17','level' => '5','code' => ''),
        array('origin_id' => '65','name' => 'Senior Staff Administrasi Kontrak','direct_supervisor' => '05','level' => '4','code' => ''),
        array('origin_id' => '66','name' => 'Staff Project Engineer','direct_supervisor' => '50','level' => '4','code' => ''),
        array('origin_id' => '67','name' => 'Senior Project Enjiniring','direct_supervisor' => '50','level' => '4','code' => ''),
        array('origin_id' => '68','name' => 'Staff Sumber Daya Manusia','direct_supervisor' => '14','level' => '5','code' => ''),
        array('origin_id' => '69','name' => 'Marketing Operation Analyst','direct_supervisor' => '05','level' => '4','code' => ''),
        array('origin_id' => '70','name' => 'Senior Staff Hubungan Kelembagaan & Kemasyarakatan','direct_supervisor' => '15','level' => '5','code' => ''),
        array('origin_id' => '71','name' => 'Admin Legal','direct_supervisor' => '10','level' => '3','code' => ''),
        array('origin_id' => '72','name' => 'LNG Transportation Analyst','direct_supervisor' => '05','level' => '4','code' => '')
        );

        foreach($positions as $position) {
            $position['description'] = '';
            Position::create($position);
        }
       

    }
}
