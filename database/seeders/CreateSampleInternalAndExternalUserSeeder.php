<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\User;
use App\Models\UserInfo;
use Illuminate\Database\Seeder;
use Illuminate\Http\Request;
use App\Models\Company;


class CreateSampleInternalAndExternalUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->inputExternal();
    }

    private function inputExternal()
    {
        $request = new Request();
        $request->setMethod('POST');

        $company = Company::create(['name' => 'Dummy Company', 'phone' => "+622129073267", 'email' => 'dummy@company.co.id']);

        $input = [];
        $input['first_name'] = "External 2";
        $input['last_name'] = "";
        $input['email'] = "testexternal2@gmail.com";
        $input['password'] = "testing123";
        $input['phone_number'] = "08122331445";
        $input['address'] = "Jl.Jalan No.34 RT01 RW11";
        $input['type'] = UserInfo::TYPE_EXTERNAL;
        $input['duty'] = "Kepala Bagian";
        $input['division'] = "Divisi 2";
        $input['department'] = "Security & Law Enforcement";
        $input['company_id'] = $company->id;

        $menu = Menu::where('only_internal', 0)->pluck('id')->toArray();
        $input['menu'] = $menu;;

        $request->request->add($input);
        $userModel = new User();
        $userModel->createWholeUser($request);

    }
}
