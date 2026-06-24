<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdministrationContractController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DatabaseOperationController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\LNGNominationController;
use App\Http\Controllers\LaytimeDemurrageController;
use App\Http\Controllers\KeluhanController;
use App\Http\Controllers\LaytimeFormulaController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PermissionsController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\SimulationController;
use App\Http\Controllers\SimulationTemplatesController;
use App\Http\Controllers\ShipNominationController;
use App\Http\Controllers\SurveyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LNGSupplyProjectionController;
use App\Http\Controllers\MasterSheetDatabaseController;
use App\Http\Controllers\MaterialMenuController;
use App\Http\Controllers\WorkReferenceDocumentController;

// use Illuminate\Http\File;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['namespace' => 'App\Http\Controllers'], function () {
  Route::group(
    ['middleware' => ['guest']],
    function () {
      Route::get(
        '/forms-validation',
        function () {
          return view('forms.forms-validation');
        }
      );

      Route::get('/email', [EmailController::class, 'index']);
      /**
       * Register Routes
       */
      // Route::get('/register', 'RegisterController@show')->name('register.show');
      // Route::post('/register', 'RegisterController@register')->name('register.perform');
      /**
       * Login Routes
       */
      Route::get('/login', 'LoginController@show')->name('login.show');
      Route::post('/login', 'LoginController@login')->name('login.perform');

      /**
       * Logout Routes
       */
      Route::get('/logout', 'LogoutController@perform')->name('logout.perform');

      /**
       * Forgot Password Routes
       */

      Route::get('/forget-password', [ForgotPasswordController::class, 'showForgetPasswordForm'])->name('forget.password.get');
      Route::get('/forget-password/email', [ForgotPasswordController::class, 'email'])->name('forget.password.email');
      Route::post('/forget-password', [ForgotPasswordController::class, 'submitForgetPasswordForm'])->name('forget.password.post');
      Route::get('/reset-password/{token}/{email}', [ForgotPasswordController::class, 'showResetPasswordForm'])->name('reset.password.get');
      Route::post('/reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])->name('reset.password.post');

      //Route::get('/change-password/{token}', [ForgotPasswordController::class, 'changePasswordView'])->name('password.reset');


      /**
       * Home Routes
       */
      Route::get('/', 'LoginController@show')->name('home.index');

      // Route::get('/phpinfo', function () {
      //   phpinfo();
      // });

      Route::get('/email', [\App\Http\Controllers\EmailController::class, 'index']);

      Route::get('/login', 'LoginController@show')->name('login.show');
      Route::post('/login', 'LoginController@login')->name('login.perform');

      Route::get('/forgotPassword', 'ForgotPasswordController@show')->name('forgotPassword.show');
      Route::post('/forgotPassword', 'ForgotPasswordController@submit')->name('forgotPassword.perform');

      Route::get('/logout', 'LogoutController@perform')->name('logout.perform');
      Route::get('/test', 'LogoutController@perform')->name('test.perform');
    }
  );

  Route::group(
    ['middleware' => ['auth', 'permission']],
    function () {


      Route::get('storage/{filename}', function ($filename) {
        $path = storage_path('app/public/' . $filename);
        error_log($path);
        if (!File::exists($path)) {
          abort(404);
        }

        $file = File::get($path);
        $type = File::mimeType($path);

        $response = Response::make($file, 200);
        $response->header("Content-Type", $type);

        return $response;
      })->where('filename', '[\w\s\-_\/\:. ]+');;



      /**
       * Dashboard
       * Dashboard - account
       * Dashboard - notification
       * Dashboard - notification - mark as read selected notification
       * Dashboard - notification - marks all notification
       */

      Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
      Route::get('/dashboard/bog', [DashboardController::class, 'get_data_bog'])->name('dashboard.bog');
      Route::post('/dashboard/send-out-chart', [DashboardController::class, 'get_send_out_chart'])->name('dashboard.send_out_chart');
      Route::post('/dashboard/bog-chart', [DashboardController::class, 'get_bog_chart'])->name('dashboard.bog_chart');
      Route::post('/dashboard/energy-chart', [DashboardController::class, 'get_energy_chart'])->name('dashboard.energy_chart');
      Route::post('/dashboard/lng-supply-chart', [DashboardController::class, 'get_lng_projection_chart'])->name('dashboard.lng_supply_chart');
      Route::post('/dashboard/update-year', [DashboardController::class, 'updateYear'])->name('dashboard.updateYear');
      Route::post('/dashboard/', [DashboardController::class, 'get_sts_chart'])->name('dashboard.get_sts_chart_root');
      Route::post('/dashboard/sts-chart', [DashboardController::class, 'get_sts_chart'])->name('dashboard.get_sts_chart');
      Route::get('/dashboard/energy-delivery', [DashboardController::class, 'get_energy_delivery'])->name('dashboard.energy_delivery');
      Route::get('/dashboard/keluhan_pelanggan', [DashboardController::class, 'get_keluhan_data'])->name('dashboard.keluhan_pelanggan');
      Route::get('/dashboard/lng-supply', [DashboardController::class, 'get_lng_projection'])->name('dashboard.lng_supply');

      Route::get('/dashboard/lng-supply-report', [DashboardController::class, 'lng_projection_report'])->name('dashboard.lng_supply_report');
      Route::get('/dashboard/laytime-report', [DashboardController::class, 'laytime_report'])->name('dashboard.laytime_report');
      Route::get('/dashboard/lng-nomination-report', [DashboardController::class, 'lng_nomination_report'])->name('dashboard.lng_nomination_report');
      Route::get('/dashboard/keluhan-report', [DashboardController::class, 'keluhan_report'])->name('dashboard.keluhan_report');
      Route::get('/dashboard/administrasi-kontrak-report', [DashboardController::class, 'administrasi_kontrak_report'])->name('dashboard.administrasi_kontrak_report');


      Route::prefix('account')->group(
        function () {
          Route::get('/', [AccountController::class, 'index'])->name('account.index');
          Route::post('/change-password', [AccountController::class, 'updatePassword'])->name('account.update_password');
          Route::post('/update-info', [AccountController::class, 'updateInfo'])->name('account.update_info');
        }
      );

      Route::get('/notification', [NotificationController::class, 'index'])->name('notification.index');
      Route::get('/open-link/{id}', [NotificationController::class, 'openLink'])->name('notification.openLink');
      Route::post('/mark-as-read/{id}', [NotificationController::class, 'markAsRead'])->name('notification.read');
      Route::post('/mark-as-unread/{id}', [NotificationController::class, 'markAsUnread'])->name('<notificatio></notificatio>n.unread');
      Route::post('/marks-as-read', [NotificationController::class, 'markAllAsRead'])->name('notification.reads');
      Route::post('/marks-as-unread', [NotificationController::class, 'markAllAsUnread'])->name('notification.unreads');


      /**
       * LNG Supply projection
       */
      Route::prefix('lng-supply-projection')->group(
        function () {
          Route::get('/', [LNGSupplyProjectionController::class, 'index'])->name('lngSupplyProjection.index');
          Route::get('/export', [LNGSupplyProjectionController::class, 'export'])->name('lngSupplyProjection.export');
          Route::get('/detail', [LNGSupplyProjectionController::class, 'detail'])->name('lngSupplyProjection.detail');
          Route::get('/create', [LNGSupplyProjectionController::class, 'create'])->name('lngSupplyProjection.create');
          Route::post('/store', [LNGSupplyProjectionController::class, 'store'])->name('lngSupplyProjection.store');
          Route::get('/{id}', [LNGSupplyProjectionController::class, 'show'])->name('lngSupplyProjection.show');
          Route::put('/update/{id}', [LNGSupplyProjectionController::class, 'update'])->name('lngSupplyProjection.update');
          Route::post('/updateAdministrationStatus', [LNGSupplyProjectionController::class, 'updateAdministrationStatus'])->name('lngSupplyProjection.updateAdministrationStatus');
          Route::post('/updateOperationalStatus', [LNGSupplyProjectionController::class, 'updateOperationalStatus'])->name('lngSupplyProjection.updateOperationalStatus');
          Route::get('/edit/{id}', [LNGSupplyProjectionController::class, 'edit'])->name('lngSupplyProjection.edit');
          Route::get('/download/{id}', [LNGSupplyProjectionController::class, 'download'])->name('lngSupplyProjection.download');
          Route::post('/delete/{id}', [LNGSupplyProjectionController::class, 'destroy'])->name('lngSupplyProjection.destroy');
        }
      );

      Route::prefix('laytime-demurrage')->group(
        function () {
          Route::prefix('laytime-formula')->group(
            function () {
              Route::get('/', [LaytimeFormulaController::class, 'index'])->name('laytimeFormula.index');
              Route::get('/create', [LaytimeFormulaController::class, 'create'])->name('laytimeFormula.create');
              Route::post('/store', [LaytimeFormulaController::class, 'store'])->name('laytimeFormula.store');
              Route::get('/edit/{id}', [LaytimeFormulaController::class, 'edit'])->name('laytimeFormula.edit');
              Route::post('/update/{id}', [LaytimeFormulaController::class, 'update'])->name('laytimeFormula.update');
              Route::post('/delete/{id}', [LaytimeFormulaController::class, 'delete'])->name('laytimeFormula.delete');
              Route::get('/{id}', [LaytimeFormulaController::class, 'show'])->name('laytimeFormula.show');
            }
          );

          Route::get('/', [LaytimeDemurrageController::class, 'index'])->name('laytimeDemurrage.index');
          Route::get('/export', [LaytimeDemurrageController::class, 'export'])->name('laytimeDemurrage.export');
          Route::get('/detail', [LaytimeDemurrageController::class, 'detail'])->name('laytimeDemurrage.detail');
          Route::get('/create/{id}', [LaytimeDemurrageController::class, 'create'])->name('laytimeDemurrage.create');
          Route::post('/store', [LaytimeDemurrageController::class, 'store'])->name('laytimeDemurrage.store');
          Route::get('/create-sts/{id}', [LaytimeDemurrageController::class, 'createSts'])->name('laytimeDemurrage.createSts');
          Route::post('/storeSts', [LaytimeDemurrageController::class, 'storeSts'])->name('laytimeDemurrage.storeSts');
          Route::get('/create-additional/{id}', [LaytimeDemurrageController::class, 'createAdditional'])->name('laytimeDemurrage.createAdditional');
          Route::post('/storeAdditional', [LaytimeDemurrageController::class, 'storeAdditional'])->name('laytimeDemurrage.storeAdditional');
          Route::get('/create-actual-time/{id}', [LaytimeDemurrageController::class, 'createActualTime'])->name('laytimeDemurrage.createActualTime');
          Route::post('/storeActualTime', [LaytimeDemurrageController::class, 'storeActualTime'])->name('laytimeDemurrage.storeActualTime');
          Route::get('/{id}', [LaytimeDemurrageController::class, 'show'])->name('laytimeDemurrage.show');
          Route::get('/show/{id}', [LaytimeDemurrageController::class, 'show'])->name('laytimeDemurrage.show_alias');
          Route::get('/edit/{id}', [LaytimeDemurrageController::class, 'edit'])->name('laytimeDemurrage.edit');
          Route::put('/update/{id}', [LaytimeDemurrageController::class, 'update'])->name('laytimeDemurrage.update');
          Route::get('/edit/sts/{id}', [LaytimeDemurrageController::class, 'editSts'])->name('laytimeDemurrage.editSts');
          Route::put('/update/sts/{id}', [LaytimeDemurrageController::class, 'updateSts'])->name('laytimeDemurrage.updateSts');
          Route::get('/edit/additional/{id}', [LaytimeDemurrageController::class, 'editAdditional'])->name('laytimeDemurrage.editAdditional');
          Route::put('/update/additional/{id}', [LaytimeDemurrageController::class, 'updateAdditional'])->name('laytimeDemurrage.updateAdditional');
          Route::get('/edit/actual-time/{id}', [LaytimeDemurrageController::class, 'editActualTime'])->name('laytimeDemurrage.editActualTime');
          Route::put('/update/actual-time/{id}', [LaytimeDemurrageController::class, 'updateActualTime'])->name('laytimeDemurrage.updateActualTime');
          Route::get('/download/{id}', [LaytimeDemurrageController::class, 'download'])->name('laytimeDemurrage.download');
          Route::post('/deleteFile', [LaytimeDemurrageController::class, 'deleteFile'])->name('laytimeDemurrage.deleteFile');
          Route::post('/delete/{id}', [LaytimeDemurrageController::class, 'destroy'])->name('laytimeDemurrage.destroy');
        }
      );

      /**
       * LNG Nomination
       */
      Route::prefix('lng-nomination')->group(
        function () {
          Route::get('/', [LNGNominationController::class, 'index'])->name('lngNomination.index');
          Route::get('/download/{id}', [LNGNominationController::class, 'download'])->name('lngNomination.download');
          Route::get('/export', [LNGNominationController::class, 'exportData'])->name('lngNomination.export');
          Route::get('/create', [LNGNominationController::class, 'create'])->name('lngNomination.create');
          Route::get('/create-confirmation/{id}', [LNGNominationController::class, 'createConfirmation'])->name('lngNomination.createConfirmation');
          Route::post('/store', [LNGNominationController::class, 'store'])->name('lngNomination.store');
          Route::get('/{id}', [LNGNominationController::class, 'show'])->name('lngNomination.show');
          Route::get('/confirmed-ghv/{id}', [LNGNominationController::class, 'confirmedGhv'])->name('lngNomination.confirmedGhv');
          Route::get('/input/{id}', [LNGNominationController::class, 'input'])->name('lngNomination.input');
          Route::get('/revision/{id}', [LNGNominationController::class, 'revision'])->name('lngNomination.revision');
          Route::put('/update/{id}', [LNGNominationController::class, 'update'])->name('lngNomination.update');
          Route::put('/update-ghv/{id}', [LNGNominationController::class, 'updateGhv'])->name('lngNomination.updateGhv');
          Route::put('/update-revision/{id}', [LNGNominationController::class, 'update'])->name('lngNomination.updateRevision');
          Route::put('/update-confirmation/{id}', [LNGNominationController::class, 'updateConfirmation'])->name('lngNomination.updateConfirmation');
          Route::get('/edit/{id}', [LNGNominationController::class, 'edit'])->name('lngNomination.edit');
          Route::delete('/delete/{id}', [LNGNominationController::class, 'destroy'])->name('lngNomination.destroy');
        }
      );

      Route::prefix('ship-nomination')->group(
        function () {
          Route::get('/', [ShipNominationController::class, 'index'])->name('shipNomination.index');
          Route::post('/', [ShipNominationController::class, 'index'])->name('shipNomination.index_post');
          Route::get('/export', [ShipNominationController::class, 'export'])->name('shipNomination.export');
          Route::get('/create', [ShipNominationController::class, 'create'])->name('shipNomination.create');
          Route::post('/store', [ShipNominationController::class, 'store'])->name('shipNomination.store');
          Route::get('/create-lng-supply-projection', [ShipNominationController::class, 'createSupplyProjection'])->name('shipNomination.createSupplyProjection');
          Route::post('/store-lng-supply-projection', [ShipNominationController::class, 'storeSupplyProjection'])->name('shipNomination.storeSupplyProjection');
          Route::post('/store-request-information', [ShipNominationController::class, 'storeRequestInformation'])->name('shipNomination.storeRequestInformation');
          Route::get('/create-ship-information/{id}', [ShipNominationController::class, 'createShipInformation'])->name('shipNomination.createShipInformation');
          Route::post('/store-ship-information', [ShipNominationController::class, 'storeShipInformation'])->name('shipNomination.storeShipInformation');
          Route::get('/create-ship-owner-information/{id}', [ShipNominationController::class, 'createShipOwnerInformation'])->name('shipNomination.createShipOwnerInformation');
          Route::post('/store-ship-owner-information', [ShipNominationController::class, 'storeShipOwnerInformation'])->name('shipNomination.storeShipOwnerInformation');
          Route::get('/create-ship-operator-information/{id}', [ShipNominationController::class, 'createShipOperatorInformation'])->name('shipNomination.createShipOperatorInformation');
          Route::post('/store-ship-operator-information', [ShipNominationController::class, 'storeShipOperatorInformation'])->name('shipNomination.storeShipOperatorInformation');
          Route::get('/create-ship-management-engineer-information/{id}', [ShipNominationController::class, 'createShipMEInformation'])->name('shipNomination.createShipMEInformation');
          Route::post('/store-ship-management-engineer-information', [ShipNominationController::class, 'storeShipMEInformation'])->name('shipNomination.storeShipMEInformation');
          Route::get('/create-cargo-information/{id}', [ShipNominationController::class, 'createCargoInformation'])->name('shipNomination.createCargoInformation');
          Route::post('/store-cargo-information', [ShipNominationController::class, 'storeCargoInformation'])->name('shipNomination.storeCargoInformation');
          Route::get('/create-confirmation/{id}', [ShipNominationController::class, 'createConfirmation'])->name('shipNomination.createConfirmation');
          Route::post('/store-information', [ShipNominationController::class, 'storeConfirmation'])->name('shipNomination.storeConfirmation');
          Route::get('/download-survey-form', [ShipNominationController::class, 'downloadSurveyForm'])->name('shipNomination.downloadSurveyForm');
          Route::get('/{id}', [ShipNominationController::class, 'show'])->name('shipNomination.show');
          Route::put('/update-request-type/{id}', [ShipNominationController::class, 'updateRequestType'])->name('shipNomination.updateRequestType');
          Route::put('/update-lng-supply-projection/{id}', [ShipNominationController::class, 'updateLNGSupplyProjection'])->name('shipNomination.updateLNGSupplyProjection');
          Route::get('/edit/{id}', [ShipNominationController::class, 'edit'])->name('shipNomination.edit');
          Route::get('/edit-lng-supply-projection/{id}', [ShipNominationController::class, 'editLngSupplyProjection'])->name('shipNomination.editLngSupplyProjection');
          Route::get('/edit-request-type/{id}', [ShipNominationController::class, 'editRequestType'])->name('shipNomination.editRequestType');
          Route::put('/update/{id}', [ShipNominationController::class, 'update'])->name('shipNomination.update');
          Route::get('/edit-ship/{id}', [ShipNominationController::class, 'editShip'])->name('shipNomination.editShip');
          Route::put('/update-ship/{id}', [ShipNominationController::class, 'updateShip'])->name('shipNomination.updateShip');
          Route::get('/edit-ship-owner/{id}', [ShipNominationController::class, 'editShipOwner'])->name('shipNomination.editShipOwner');
          Route::put('/update-ship-owner/{id}', [ShipNominationController::class, 'updateShipOwner'])->name('shipNomination.updateShipOwner');
          Route::get('/edit-ship-operator/{id}', [ShipNominationController::class, 'editShipOperator'])->name('shipNomination.editShipOperator');
          Route::put('/update-ship-operator/{id}', [ShipNominationController::class, 'updateShipOperator'])->name('shipNomination.updateShipOperator');
          Route::get('/edit-ship-me/{id}', [ShipNominationController::class, 'editShipME'])->name('shipNomination.editShipME');
          Route::put('/update-ship-me/{id}', [ShipNominationController::class, 'updateShipME'])->name('shipNomination.updateShipME');
          Route::get('/edit-cargo/{id}', [ShipNominationController::class, 'editCargo'])->name('shipNomination.editCargo');
          Route::put('/update-cargo/{id}', [ShipNominationController::class, 'updateCargo'])->name('shipNomination.updateCargo');
          Route::get('/edit-confirmation/{id}', [ShipNominationController::class, 'editConfirmation'])->name('shipNomination.editConfirmation');
          Route::put('/update-confirmation/{id}', [ShipNominationController::class, 'updateConfirmation'])->name('shipNomination.updateConfirmation');
          Route::post('/updateAdministrationStatus', [ShipNominationController::class, 'updateAdministrationStatus'])->name('shipNomination.updateAdministrationStatus');
          Route::post('/sendAssignment', [ShipNominationController::class, 'sendAssignment'])->name('shipNomination.sendAssignment');
          Route::get('/download/{id}', [ShipNominationController::class, 'download'])->name('shipNomination.download');

          Route::post('/nominate/{id}', [ShipNominationController::class, 'storeNominateProjection'])->name('shipNomination.nominateProjection');
          Route::get('/nominate/{id}', [ShipNominationController::class, 'nominateProjection'])->name('shipNomination.nominate');

          Route::post('/delete/{id}', [ShipNominationController::class, 'destroy'])->name('shipNomination.destroy');
        }
      );

      Route::prefix('survey')->group(
        function () {
          // internal
          Route::get('/', [SurveyController::class, 'index'])->name('survey.index');
          Route::get('/create', [SurveyController::class, 'create'])->name('survey.create');
          Route::get('/test-create', [SurveyController::class, 'performCreate'])->name('survey.testCreate');
          Route::post('/create', [SurveyController::class, 'performCreate'])->name('survey.performCreate');
          Route::post('/create/datapelanggan', [SurveyController::class, 'datapelanggan'])->name('survey.datapelanggan');
          Route::post('/create/pertanyaansurvey', [SurveyController::class, 'pertanyaansurvey'])->name('survey.pertanyaansurvey');
          Route::get('/detail/{id}', [SurveyController::class, 'detail'])->name('survey.detail');
          Route::get('/edit', [SurveyController::class, 'edit'])->name('survey.edit');
          Route::post('/edit', [SurveyController::class, 'savetostore'])->name('survey.savetostore');
          Route::get('/test-edit/{id}', [SurveyController::class, 'performEdit'])->name('survey.testEdit');
          Route::post('/edit/{id}', [SurveyController::class, 'performEdit'])->name('survey.performEdit');
          Route::post('/set-target-score', [SurveyController::class, 'setTargetScore'])->name('survey.setTarget');
          Route::get('/download-summary', [SurveyController::class, 'downloadSurveySummary'])->name('survey.downloadSurveySummary');
          Route::get('/delete/{id}', [SurveyController::class, 'delete'])->name('survey.delete');
          Route::get('/editSurvey/{surveyId}', [SurveyController::class, 'editSurvey'])->name('survey.editSurvey');
          Route::post('/delete-responses-by-name', [SurveyController::class, 'deleteSurveyResponsesByName'])->name('survey.deleteSurveyResponsesByName');
          Route::post('/notify', [SurveyController::class, 'notify'])->name('survey.notify');
          // external
          Route::get('/response2', [SurveyController::class, 'responseIndex'])->name('survey.responseIndex');
          Route::get('/response-done', [SurveyController::class, 'responseAnsweredIndex'])->name('survey.responseAnsweredIndex');
          Route::get('/test-response-answer/{surveyId}', [SurveyController::class, 'performResponseAnswer'])->name('survey.testResponseAnswer');
          //Route::post('/response-answer/{surveyId}', [SurveyController::class, 'performResponseAnswer'])->name('survey.performResponseAnswer');
          Route::get('/response-confirmation/{id}', [SurveyController::class, 'responseConfirmation'])->name('survey.responseConfirmation');
          Route::post('/response-confirmation/{id}', [SurveyController::class, 'performResponseConfirmation'])->name('survey.performResponseConfirmation');
          Route::get('/download-response-survey/{surveyId}', [SurveyController::class, 'downloadFormSurvey'])->name('survey.downloadFormSurvey');
          Route::get('/generate-answered-survey/{surveyResponseId}', [SurveyController::class, 'generateFormSurvey'])->name('survey.generateFormSurvey');
          Route::get('/response/export-answered-list', [SurveyController::class, 'exportResponseAnsweredList'])->name('survey.exportResponseAnsweredList');
          Route::get('/response/delete-survey/{surveyResponseId}', [SurveyController::class, 'deleteSurveyResponse'])->name('survey.deleteSurveyResponse');
          //update for insert year and semester (update for internal user to add)
          // NOTE: this shares the same URI as the (now removed) duplicate route above named
          // 'survey.responseAnswer' — Laravel only keeps the last route registered for a given
          // method+URI, so that name was silently dropped and route('survey.responseAnswer', ...)
          // threw RouteNotFoundException. This route is the one that actually handles the URI,
          // so it now carries the canonical name.
          Route::get('/response-answer/{surveyId}', [SurveyController::class, 'internalresponseAnswer'])->name('survey.responseAnswer');
          Route::get('/test-response-answer/{surveyId}', [SurveyController::class, 'performResponseAnswer'])->name('survey.internalTestResponseAnswer');
          Route::post('/response/{surveyId}', [SurveyController::class, 'performResponseAnswer'])->name('survey.internalPerformResponseAnswer');
          Route::get('/response', [SurveyController::class, 'unifiedSurveyIndex'])->name('survey.unifiedResponseIndex');
        }
      );

      Route::prefix('administration')->group(
        function () {
          Route::get('/', [AdministrationContractController::class, 'index'])->name('administration.index');
          Route::get('/export', [AdministrationContractController::class, 'export'])->name('administration.export');
          Route::get('/create', [AdministrationContractController::class, 'create'])->name('administration.create');
          Route::get('/{id}', [AdministrationContractController::class, 'show'])->name('administration.show');
          Route::post('/store', [AdministrationContractController::class, 'store'])->name('administration.store');
          Route::post('/update/{id}', [AdministrationContractController::class, 'update'])->name('administration.updatePost');
          Route::get('/edit/{id}', [AdministrationContractController::class, 'edit'])->name('administration.edit');
          Route::put('/update/{id}', [AdministrationContractController::class, 'update'])->name('administration.update');
          Route::post('/delete/{id}', [AdministrationContractController::class, 'delete'])->name('administration.delete');

          Route::get('/addendum-create/{id}', [AdministrationContractController::class, 'createAddendum'])->name('administration.createAddendum');
          Route::get('/addendum/{id}', [AdministrationContractController::class, 'addendum'])->name('administration.showAddendum');
          Route::get('/addendum/edit/{id}', [AdministrationContractController::class, 'editAddendum'])->name('administration.editAddendum');
          Route::post('/addendum/store', [AdministrationContractController::class, 'storeAddendum'])->name('administration.storeAddendum');
          Route::post('/addendum-update/{id}', [AdministrationContractController::class, 'updateAddendum'])->name('administration.updateAddendum');
          Route::post('/deleteAddendum/{id}', [AdministrationContractController::class, 'deleteAddendum'])->name('administration.deleteAddendum');
        }
      );

      Route::prefix('work-reference')->group(
        function () {
          Route::get('/', [WorkReferenceDocumentController::class, 'index'])->name('workReference.index');
          Route::get('/export', [WorkReferenceDocumentController::class, 'export'])->name('workReference.export');
          Route::get('/create', [WorkReferenceDocumentController::class, 'create'])->name('workReference.create');
          Route::post('/store', [WorkReferenceDocumentController::class, 'store'])->name('workReference.store');
          Route::get('/edit/{id}', [WorkReferenceDocumentController::class, 'edit'])->name('workReference.edit');
          Route::post('/update/{id}', [WorkReferenceDocumentController::class, 'update'])->name('workReference.update');
          Route::post('/delete/{id}', [WorkReferenceDocumentController::class, 'delete'])->name('workReference.delete');
          Route::post('/revise/store', [WorkReferenceDocumentController::class, 'reviseStore'])->name('workReference.revise.store');
          Route::post('/revise/delete/{id}', [WorkReferenceDocumentController::class, 'reviseDelete'])->name('workReference.revise.delete');
          Route::get('/revise/{id}', [WorkReferenceDocumentController::class, 'revise'])->name('workReference.revise');
          Route::get('/{id}', [WorkReferenceDocumentController::class, 'show'])->name('workReference.show');
        }
      );

      Route::prefix('database-operation')->group(
        function () {
          Route::get('/', [DatabaseOperationController::class, 'index'])->name('databaseOperation.index');
          Route::get('/fsru', [DatabaseOperationController::class, 'get_fsru'])->name('databaseOperation.get_fsru');
          Route::get('/orf', [DatabaseOperationController::class, 'get_orf'])->name('databaseOperation.get_orf');
          Route::get('/ots', [DatabaseOperationController::class, 'get_ots'])->name('databaseOperation.get_ots');

          Route::get('/export/{type}', [DatabaseOperationController::class, 'export'])->name('databaseOperation.export');
        }
      );

      Route::prefix('database-master-sheet')->group(
        function () {
          Route::get('/', [MasterSheetDatabaseController::class, 'index'])->name('databaseMasterSheet.index');
          Route::get('/export', [MasterSheetDatabaseController::class, 'export'])->name('databaseMasterSheet.export');
          Route::get('/import', [MasterSheetDatabaseController::class, 'import'])->name('databaseMasterSheet.import');
          Route::post('/performImport', [MasterSheetDatabaseController::class, 'performImport'])->name('databaseMasterSheet.performImport');
          Route::get('/import/status', [MasterSheetDatabaseController::class, 'importStatus'])->name('databaseMasterSheet.importStatus');
          Route::get('/mapping', [MasterSheetDatabaseController::class, 'mapping'])->name('databaseMasterSheet.mapping');
          Route::post('/mapping', [MasterSheetDatabaseController::class, 'mappingPerform'])->name('databaseMasterSheet.mappingPerform');
          Route::get('/choose', [MasterSheetDatabaseController::class, 'choose'])->name('databaseMasterSheet.choose');
        }
      );

      Route::prefix('keluhan')->group(
        function () {
          Route::get('/', [KeluhanController::class, 'index'])->name('keluhan.index');
          Route::get('/edit-form/{type}', [KeluhanController::class, 'edit_form'])->name('keluhan.edit_form');
          Route::post('/edit-form/{type}', [KeluhanController::class, 'edit_form'])->name('keluhan.edit_form_post');
          Route::get('/create', [KeluhanController::class, 'create'])->name('keluhan.create');
          Route::post('/create', [KeluhanController::class, 'store'])->name('keluhan.create_post');
          Route::post('/tangani-keluhan/{id}', [KeluhanController::class, 'tangani_keluhan'])->name('keluhan.tangani_keluhan');
          Route::post('/revisi-keluhan/{id}', [KeluhanController::class, 'set_revisi_keluhan'])->name('keluhan.set_revisi_keluhan');
          Route::post('/delete/{id}', [KeluhanController::class, 'delete'])->name('keluhan.delete_post');
          Route::get('/download/{id}', [KeluhanController::class, 'download'])->name('keluhan.download');
          Route::delete('/delete/{id}', [KeluhanController::class, 'delete'])->name('keluhan.delete');
          Route::get('/{id}', [KeluhanController::class, 'detail'])->name('keluhan.detail');
        }
      );

      Route::prefix('simulation')->group(
        function () {
          Route::prefix('simulation-templates')->group(
            function () {
              Route::get('/', [SimulationTemplatesController::class, 'index'])->name('simulationTemplates.index');
              Route::get('/create', [SimulationTemplatesController::class, 'create'])->name('simulationTemplates.create');
              Route::post('/store', [SimulationTemplatesController::class, 'store'])->name('simulationTemplates.store');
              Route::get('/edit/{id}', [SimulationTemplatesController::class, 'edit'])->name('simulationTemplates.edit');
              Route::post('/update/{id}', [SimulationTemplatesController::class, 'update'])->name('simulationTemplates.update');
              Route::post('/delete/{id}', [SimulationTemplatesController::class, 'delete'])->name('simulationTemplates.delete');
              Route::get('/{id}', [SimulationTemplatesController::class, 'show'])->name('simulationTemplates.show');
            }
          );
          Route::get('/', [SimulationController::class, 'index'])->name('simulation.index');
          Route::get('/lookup-excel/{simulationId}', [SimulationController::class, 'lookupExcel'])->name('simulation.lookupExcel');
          Route::get('/get-azure-auth-code', [SimulationController::class, 'getAzureAuthCode'])->name('simulation.getAzureAuthCode');
          Route::get('/create', [SimulationController::class, 'create'])->name('simulation.create');
          Route::post('/create', [SimulationController::class, 'performCreate'])->name('simulation.performCreate');
          Route::get('/{simulationId}/show', [SimulationController::class, 'show'])->name('simulation.show');
          Route::get('/{simulationId}/edit', [SimulationController::class, 'edit'])->name('simulation.edit');
          Route::post('/{simulationId}/edit', [SimulationController::class, 'performEdit'])->name('simulation.performEdit');
          Route::post('/{simulationId}/delete', [SimulationController::class, 'delete'])->name('simulation.delete');
        }
      );

      /**
       * User Routes
       */
      Route::group(
        ['prefix' => 'users'],
        function () {
          Route::get('/', 'UsersController@index')->name('users.index');
          Route::get('/import', 'UsersController@import')->name('users.import');
          Route::post('/import', 'UsersController@performImport')->name('users.performImport');
          Route::get('/import-template', 'UsersController@downloadTemplate')->name('users.downloadTemplate');
          Route::get('/create', 'UsersController@create')->name('users.create');
          Route::post('/create', 'UsersController@performCreate')->name('users.performCreate');
          Route::get('/test-create', 'UsersController@performCreate')->name('users.testCreate');
          Route::get('/{user}/show', 'UsersController@show')->name('users.show');
          Route::get('/{user}/edit', 'UsersController@edit')->name('users.edit');
          Route::post('/{user}/edit-password', 'UsersController@changePassword')->name('users.changePassword');
          Route::post('/{user}/edit-status', 'UsersController@changeUserStatus')->name('users.editStatus');
          Route::post('/{user}/edit-info', 'UsersController@performEditUserInfo')->name('users.editInfo');
          Route::post('/{user}/edit-account', 'UsersController@performEditUserAccount')->name('users.editInfoAccount');
          Route::put('/{user}/update', 'UsersController@update')->name('users.update');
          Route::post('/{user}/delete', 'UsersController@destroy')->name('users.destroy');
          Route::get('/export-user-management', 'UsersController@exportUser')->name('users.exportUser');
        }
      );

      Route::prefix('material-menu')->group(
        function () {
          Route::get('/', [MaterialMenuController::class, 'index'])->name('materialmenu.index');
          Route::post('/import', [MaterialMenuController::class, 'import'])->name('materialmenu.import');
          Route::post('/store', [MaterialMenuController::class, 'store'])->name('materialmenu.store');
          Route::post('/delete/{id}', [MaterialMenuController::class, 'delete'])->name('materialmenu.delete_post');
          Route::delete('/delete/{id}', [MaterialMenuController::class, 'delete'])->name('materialmenu.delete');
          Route::get('edit/{id}', [MaterialMenuController::class, 'edit'])->name('materialmenu.edit');
          Route::post('/{Id}/edit', [MaterialMenuController::class, 'performEdit'])->name('materialmenu.performEdit');
          Route::get('/download-template', [MaterialMenuController::class, 'downloadTemplate'])->name('materialmenu.downloadTemplate');
          Route::get('/create', [MaterialMenuController::class, 'create'])->name('materialmenu.create');
          Route::get('/export', [MaterialMenuController::class, 'export'])->name('materialmenu.export');
        }
      );
    }
  );
});
