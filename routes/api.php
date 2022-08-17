<?php

use App\Http\Controllers\AdminroleController;
use App\Http\Controllers\AllowenceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChemistController;
use App\Http\Controllers\CipController;
use App\Http\Controllers\CommonController;
use App\Http\Controllers\DeesignationApiController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\EmployeeApiController;
use App\Http\Controllers\EmployeeRoleApiController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\LocationApiController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleApiController;
use App\Http\Controllers\SfcController;
use App\Http\Controllers\UserApiController;
use App\Http\Controllers\VisitableController;
use App\Http\Controllers\WorkController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });


Route ::group(['middleware'=>['auth:sanctum', 'type.user']],function(){
    Route::prefix("admin")->group(function(){
        //  USER ROUTES
        Route::prefix("user")->group(function(){
            Route::get('/{user?}',[UserApiController::class,'showUser'])->name("admin.user.show");

            //FOR STORING NEW USER AND UPDATING STORING USER
            Route::post('/store/{user?}',[UserApiController::class,'storeUser'])->name("admin.user.store");
            Route::get('/{user}/status',[UserApiController::class,'statusUser'])->name("admin.user.status");
        });
        Route::prefix("admin")->group(function(){
               Route::post('/changePassword',[UserApiController::class,'changePasswordAdmin'])->name("admin.admin.changePassword");

        });

        //LOCATION ROUTES
        Route::prefix("location")->group(function(){
            Route::get('/{location?}',[LocationApiController::class,'showLocation'])->name("admin.location.show");
            Route::get('/{type}/parent',[LocationApiController::class,'getParentLocations'])->name("admin.location.getparents");
            Route::get("/employee/{employee}",[LocationApiController::class, "getEmployeeLocation"])->name("admin.employee.location");

            //FOR STORING NEW LOCATION AND UPDATING STORING LOCATION
            Route::post('/store/{location?}',[LocationApiController::class,'storeLocation'])->name("admin.location.store");
        });

        //EMPLOYEE ROLE ROUTES
        Route::prefix("employeerole")->group(function(){
            Route::get('/{employeerole?}',[EmployeeRoleApiController::class,'showEmployeerole'])->name("admin.employeerole.show");

            //FOR STORING NEW EMPLOYEE ROLE AND UPDATING STORING EMPLOYEE ROLE
            Route::post('/store/{employeerole?}',[EmployeeRoleApiController::class,'storeEmployeerole'])->name("admin.employeerole.store");
        });

        //ROLE ROUTES
        Route::prefix("role")->group(function(){
            Route::get('/{role?}',[AdminroleController::class,'showrole'])->name("admin.role.show");

            //FOR STORING NEW EMPLOYEE ROLE AND UPDATING STORING EMPLOYEE ROLE
            Route::post('/store/{role?}',[AdminroleController::class,'storerole'])->name("admin.role.store");
        });

        //SFC ROUTES
        Route::prefix("sfc")->group(function(){
            Route::get('/{sfc?}',[SfcController::class,'showsfc'])->name("admin.sfc.show");
            Route::get('getDistance/{l1?}/{l2?}',[SfcController::class,'getDistance'])->name("admin.sfc.distance");

            //FOR STORING NEW EMPLOYEE ROLE AND UPDATING STORING EMPLOYEE ROLE
            Route::post('/store/{sfc?}',[SfcController::class,'storesfc'])->name("admin.sfc.store");
        });

        //DESIGNATION ROLE ROUTES
        Route::prefix("designation")->group(function(){
            Route::get('/{deesignation?}',[DeesignationApiController::class,'showDesignation'])->name("admin.deesignation.show");

            //FOR STORING NEW EMPLOYEE ROLE AND UPDATING STORING EMPLOYEE ROLE
            Route::post('/store/{deesignation?}',[DeesignationApiController::class,'storeDesignation'])->name("admin.deesignation.store");

            Route::delete('/{deesignation}/delete',[DeesignationApiController::class,'destroyDesignation'])->name("admin.deesignation.destroy");

        });
         //ALLOWENCE ROLE ROUTES
         Route::prefix("designation")->group(function(){
            Route::get('/{allowence?}',[AllowenceController::class,'showAllowence'])->name("admin.allowence.show");

            //FOR STORING NEW EMPLOYEE ROLE AND UPDATING STORING EMPLOYEE ROLE
            Route::post('/store/{allowence?}',[AllowenceController::class,'storeAllowence'])->name("admin.allowence.store");


        });

        //  EMPLOYEE ROUTES
        Route::prefix("employee")->group(function(){
            Route::get('/{employee?}',[EmployeeApiController::class,'showEmployee'])->name("admin.employee.show");

            //FOR STORING NEW USER AND UPDATING STORING USER
            Route::post('/store/{employee?}',[EmployeeApiController::class,'storeEmployee'])->name("admin.employee.store");
            Route::get('/{employee}/status',[EmployeeApiController::class,'statusEmployee'])->name("admin.employee.status");
            Route::get('/deesignationValuation/{id}',[EmployeeApiController::class,'deesignationValuation'])->name("admin.employee.deesignationValuation");

        });


         //WORK ROLE ROUTES
         Route::prefix("work")->group(function(){
            Route::get('/{work?}',[WorkController::class,'showWork'])->name("admin.work.show");

            //FOR STORING NEW EMPLOYEE ROLE AND UPDATING STORING EMPLOYEE ROLE
            Route::post('/store/{work?}',[WorkController::class,'storeWork'])->name("admin.work.store");

            Route::delete('/{work}/delete',[WorkController::class,'destroyWork'])->name("admin.work.destroy");
            Route::post('/field/{work}',[WorkController::class,'getWorkDetails'])->name("admin.work.field");


        });

        //DOCTOR ROUTES
        Route::prefix("doctor")->group(function(){
            Route::get('/{doctor?}',[DoctorController::class,'showDoctor'])->name("admin.doctor.show");

            //FOR STORING NEW USER AND UPDATING STORING USER
            Route::post('/store/{doctor?}',[DoctorController::class,'storeDoctor'])->name("admin.doctor.store");
            Route::get('/{visitable}/status',[VisitableController::class,'status'])->name("admin.doctor.status");
        });

        //CIP ROUTES
        Route::prefix("cip")->group(function(){
            Route::get('/{cip?}',[CipController::class,'showCip'])->name("admin.cip.show");

            //FOR STORING NEW USER AND UPDATING STORING USER
            Route::post('/store/{cip?}',[CipController::class,'storeCip'])->name("admin.cip.store");
            Route::get('/{visitable}/status',[VisitableController::class,'status'])->name("admin.cip.status");
        });

        //MEDICINE ROUTES
        Route::prefix("medicine")->group(function(){
            Route::get('/{medicine?}',[MedicineController::class,'showMedicine'])->name("admin.medicine.show");

            //FOR STORING NEW EMPLOYEE ROLE AND UPDATING STORING EMPLOYEE ROLE
            Route::post('/store/{medicine?}',[MedicineController::class,'storeMedicine'])->name("admin.medicine.store");

        });
        //holiday
        Route::prefix("holiday")->group(function(){
            Route::get('/{holiday?}',[HolidayController::class,'showDay'])->name("admin.holiday.show");

            //FOR STORING NEW EMPLOYEE ROLE AND UPDATING STORING EMPLOYEE ROLE
            Route::post('/store/{holiday?}',[HolidayController::class,'storeDay'])->name("admin.holiday.store");

        });

        //REPORT ROUTES
        Route::prefix("report")->group(function(){
            Route::get('/',[ReportController::class,'showReport'])->name("admin.report.show");
            Route::get('employee/{employee}/{date}',[ReportController::class,'showDateReport'])->name("admin.report.showDateReport");
            Route::get('showReport/{report}',[ReportController::class,'showMonthReport'])->name("admin.report.showMonthReport");
            Route::post('/{report}/status/{value?}',[ReportController::class,'statusReport'])->name("admin.report.status");
        });

        //PLAN ROUTES
        Route::prefix("plan")->group(function(){
            // Route::get('/{employee?}',[PlanController::class,'showPlan'])->name("admin.plan.show");
            Route::get('/',[PlanController::class,'showAllPlan'])->name("admin.plan.show");
            Route::get('showPlan/{plan}',[PlanController::class,'showPlan'])->name("admin.plan.showMonthPlan");
            Route::post('/{plan}/status/{value?}',[PlanController::class,'statusPlan'])->name("admin.plan.status");
        });

        Route::prefix("chemist")->group(function(){
            Route::get('/{chemist?}',[ChemistController::class,'showChemist'])->name("admin.chemist.show");

            //FOR STORING NEW USER AND UPDATING STORING USER
            Route::post('/store/{chemist?}',[ChemistController::class,'storeChemist'])->name("admin.chemist.store");
            Route::get('/{chemist}/status',[ChemistController::class,'statusChemist'])->name("admin.chemist.status");
        });

        Route::prefix("permission")->group(function(){
            Route::get('/{permission?}',[PermissionController::class,'showPermission'])->name("admin.permission.show");

            //FOR STORING NEW USER AND UPDATING STORING USER
            Route::post('/store/{permission?}',[PermissionController::class,'storePermission'])->name("admin.permission.store");
            Route::get('/{permission}/status',[PermissionController::class,'statusPermission'])->name("admin.permission.status");
        });
        //LOGOUT
        Route::post('logout',[UserApiController::class,'logout'])->name("admin.logout");
        Route::get("dashboard", [UserApiController::class,'dashboard'])->name("admin.dashboard");

        Route::get("sidebar", [UserApiController::class,'sidebar'])->name("admin.sidebar");
    });
});



Route ::group(['middleware'=>['auth:sanctum', 'type.employee']],function(){

    Route::prefix("employee")->group(function(){

        //  EMPLOYEE ROUTES
        Route::prefix("employee")->group(function(){
            Route::get('/{employee}',[EmployeeApiController::class,'myProfile'])->name("employee.employee.show");
            Route::post('/store/{employee?}',[EmployeeApiController::class,'storeEmployee'])->name("employee.employee.store");
            Route::post('/changePassword',[EmployeeApiController::class,'changePasswordEmployee'])->name("employee.employee.changePassword");

        });

        Route::get('showAllCategories',[VisitableController::class,'showAllCategories'])->name("employee.showAllCategories");
        // EMPLOYEE LOGOUT
        Route::post('logout',[EmployeeApiController::class,'logout'])->name("employee.logout");
        Route::get("dashboard/{date?}", [EmployeeApiController::class,'dashboard'])->name("employee.dashboard");

        Route::get('dashboardpreCalender/{monthYear}',[EmployeeApiController::class,'showPreviousCalender'])->name("employee.dashboard.showPreviousCalender");

        Route::get('dashboardnextCalender/{monthYear}',[EmployeeApiController::class,'showNextCalender'])->name("employee.dashboard.showNextCalender");

        Route::get("sidebar", [EmployeeApiController::class,'sidebar'])->name("employee.sidebar");
         Route::prefix("subordinate")->group(function(){
            Route::get("/{employee?}", [EmployeeApiController::class,'subordinate'])->name("employee.subordinate");
            // Route::post('/store/{employee?}',[EmployeeApiController::class,'storeEmployee'])->name("employee.subordinate.store");
        });
        //LOCATION ROUTES
        Route::prefix("location")->group(function(){
            Route::get('/{location?}',[LocationApiController::class,'showLocation'])->name("employee.location.show");

            Route::get('getLocationDoctors/{location?}',[LocationApiController::class,'getLocationDoctors'])->name("employee.location.getLocationDoctors");
        });


        //DOCTOR ROUTES
        Route::prefix("doctor")->group(function(){
            Route::get('/{doctor?}',[DoctorController::class,'showDoctor'])->name("employee.doctor.show");

            //FOR STORING NEW USER AND UPDATING STORING USER
            Route::post('/store/{doctor?}',[DoctorController::class,'storeDoctor'])->name("employee.doctor.store");
            Route::get('/{visitable}/status',[VisitableController::class,'status'])->name("employee.doctor.status");
            Route::post("/tagLocation/{visitable}/{location}", [VisitableController::class, "tagLocation"])->name("employee.doctor.tagLocation");
        });

        //CIP ROUTES
        Route::prefix("cip")->group(function(){
            Route::get('/{cip?}',[CipController::class,'showCip'])->name("employee.cip.show");

            //FOR STORING NEW USER AND UPDATING STORING USER
            Route::post('/store/{cip?}',[CipController::class,'storeCip'])->name("employee.cip.store");
            Route::get('/{visitable}/status',[VisitableController::class,'status'])->name("employee.cip.status");
            Route::post("/tagLocation/{visitable}/{location}", [VisitableController::class, "tagLocation"])->name("employee.cip.tagLocation");
        });
        Route::get('visitables/showAvailableLocation',[VisitableController::class,'showAvailableLocation'])->name("employee.visitable.showAvailableLocation");

        //REPORT ROUTES
        Route::prefix("report")->group(function(){
            Route::get('/',[ReportController::class,'showReport'])->name("employee.report.show");
            Route::get('calender/',[ReportController::class,'nextMonthReport'])->name("employee.report.nextMonthReport");
            Route::get('previouscalender/{monthYear}',[ReportController::class,'showPreviousCalender'])->name("employee.report.showPreviousCalender");
            Route::get('nextcalender/{monthYear}',[ReportController::class,'showNextCalender'])->name("employee.report.showNextCalender");
            Route::get('showReport/{report}',[ReportController::class,'showMonthReport'])->name("employee.report.showMonthReport");
            // Route::get('employee/{employee}/{date}',[ReportController::class,'showDateReport'])->name("employee.report.showDateReport");

            //FOR STORING NEW EMPLOYEE ROLE AND UPDATING STORING EMPLOYEE ROLE
            Route::post('/store/{report?}',[ReportController::class,'storeReport'])->name("employee.report.store");
            Route::get('/{report}/status/{value?}',[ReportController::class,'statusReport'])->name("employee.report.status");

        });
        Route::prefix("chemist")->group(function(){
            Route::get('/{chemist?}',[ChemistController::class,'showChemist'])->name("employee.chemist.show");

            //FOR STORING NEW USER AND UPDATING STORING USER
            Route::post('/store/{chemist?}',[ChemistController::class,'storeChemist'])->name("employee.chemist.store");
            Route::get('/{chemist}/status',[ChemistController::class,'statusChemist'])->name("employee.chemist.status");
        });
         //WORK ROLE ROUTES
         Route::prefix("work")->group(function(){
            // Route::get('/{work?}',[WorkController::class,'showWork'])->name("employee.work.show");


            Route::get('/fieldForReport/{work}',[WorkController::class,'getWorkDetailsReport'])->name("employee.work.fieldForReport");

            Route::get('/field/{work}',[WorkController::class,'getWorkDetails'])->name("employee.work.field");
             Route::post('/store/{work?}',[WorkController::class,"storeWork"])->name("employee.work.store");


        });
        Route::prefix("sfc")->group(function(){
            Route::get('getDistance/{l1?}/{l2?}',[SfcController::class,'getDistance'])->name("employee.sfc.distance");
        });
         //PLAN ROUTES
         Route::prefix("plan")->group(function(){
            Route::get('/',[PlanController::class,'nextMonthPlan'])->name("employee.plan.nextMonthPlan");

            Route::get('/showAllPlan/',[PlanController::class,'showAllPlan'])->name("employee.plan.showAllPlan");
            // Route::get('showPlan/{plan}',[PlanController::class,'showPlan'])->name("employee.plan.showMonthPlan");


            Route::get('/{plan}',[PlanController::class,'showPlan'])->name("employee.plan.show");
            Route::get('showPlanReport/{plan}',[PlanController::class,'showPlanReport'])->name("employee.plan.showPlanReport");

            Route::post('/{plan}/status/{value?}',[PlanController::class,'statusPlan'])->name("employee.plan.status");
            Route::get('showMonthReport/{plan}',[PlanController::class,'showMonthReport'])->name("employee.plan.showMonthReport");
            Route::get('previouscalender/{monthYear}',[PlanController::class,'showPreviousCalender'])->name("employee.plan.showPreviousCalender");
            Route::get('nextcalender/{monthYear}',[PlanController::class,'showNextCalender'])->name("employee.plan.showNextCalender");
            // Route::get('employee/{employee}/{date}',[ReportController::class,'showDateReport']);

             //FOR STORING NEW EMPLOYEE ROLE AND UPDATING STORING EMPLOYEE ROLE
             Route::post('/store/{plan?}',[PlanController::class,'storePlan'])->name("employee.plan.store");

        });

    });

});


Route::get("/",[CommonController::class,"checkForLogin"])->name("commonUrl");

//post api for login
Route::post('admin/login',[UserApiController::class,"login"])->name("admin.login");
//post api for login
Route::post('employee/login',[EmployeeApiController::class,'login'])->name("employee.login");
//post api for forgotPassword
Route::post('admin/forgotPassword',[UserApiController::class,"forgotPassword"])->name("admin.forgotPassword");
//post api for forgotPassword
Route::post('employee/forgotPassword',[EmployeeApiController::class,'forgotPassword'])->name("employee.forgotPassword");
