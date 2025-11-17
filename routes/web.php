<?php

use App\Http\Controllers\CustomerCategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SimController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CRMController;
use App\Http\Controllers\GroupMaster;
use App\Http\Controllers\LedgerMaster;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\SessionMaster;
use App\Http\Controllers\EmployeeAttendanceController;
use App\Http\Controllers\HRController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\SubscriptionPlanController;
use App\Http\Controllers\InstallationController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\AppraisalController;
use App\Http\Controllers\TicketKpiController;
use App\Http\Controllers\AllowanceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerResourceController;
use App\Http\Controllers\GeneralLedgers;
use App\Http\Controllers\ForgotPasswordController;

Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::get('/', [LoginController::class, 'showlogin'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('admin.logout');

Route::get('/SignUp', function () {
    return view('auth.login');
})->name('SignUp');

Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('forgot.form');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendOtp'])->name('forgot.sendOtp');

Route::get('/verify-otp', [ForgotPasswordController::class, 'showVerifyForm'])->name('forgot.verifyForm');
Route::post('/verify-otp', [ForgotPasswordController::class, 'verifyOtp'])->name('forgot.verifyOtp');

Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('forgot.resetForm');
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('forgot.reset');


Route::middleware(['auth:employee', 'role.permission'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile-edit', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');
    Route::get('/company', [CompanyController::class, 'index'])->middleware('auth')->name('company');
    Route::any('/addcompany', [CompanyController::class, 'add'])->middleware('auth')->name('add.company');
    Route::any('/deletecompany', [CompanyController::class, 'delete'])->middleware('auth')->name('delete.company');
    Route::any('/listcompany', [CompanyController::class, 'list'])->middleware('auth')->name('list.company');
    Route::any('/editcompany', [CompanyController::class, 'edit'])->middleware('auth')->name('edit.company');
    Route::get('/admin/employees', [EmployeeController::class, 'index'])->name('admin.employees.index');

    // API endpoints for DataTable and forms
    Route::prefix('admin/employees')->group(function () {
        Route::any('/list', [EmployeeController::class, 'list'])->name('admin.employees.list');
        Route::any('/form-data', [EmployeeController::class, 'formData'])->name('admin.employees.formData');
        // CRUD APIs
        Route::post('/add', [EmployeeController::class, 'add'])->name('admin.employees.add');
        Route::post('/edit', [EmployeeController::class, 'edit'])->name('admin.employees.edit');
        Route::post('/delete', [EmployeeController::class, 'delete'])->name('admin.employees.delete');
    });
    Route::prefix('admin/roles')->group(function () {
        Route::any('/', [RoleController::class, 'index'])->name('index.role');
        Route::any('list', [RoleController::class, 'fetch'])->name('list.role');
        Route::any('add', [RoleController::class, 'store'])->name('add.role');
        Route::any('edit', [RoleController::class, 'update'])->name('edit.role');
        Route::any('delete', [RoleController::class, 'destroy'])->name('delete.role');
    });

    Route::prefix('products/category')->group(function () {
        Route::get('/', [ProductCategoryController::class, 'index'])->name('Products.Category.Index');
        Route::any('/list', [ProductCategoryController::class, 'list'])->name('Products.Category.List');
        Route::any('/form-data', [ProductCategoryController::class, 'formData'])->name('Products.Category.FormData');
        Route::post('/add', [ProductCategoryController::class, 'add'])->name('Products.Category.Add');
        Route::post('/edit', [ProductCategoryController::class, 'edit'])->name('Products.Category.Edit');
        Route::post('/delete', [ProductCategoryController::class, 'delete'])->name('Products.Category.Delete');
    });
    Route::prefix('admin/customer')->group(function () {
        Route::get('/', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/list', [CustomerController::class, 'list'])->name('customers.list');
        Route::post('/store', [CustomerController::class, 'add'])->name('customers.store');
        Route::post('/update', [CustomerController::class, 'update'])->name('customers.update');
        Route::post('/delete', [CustomerController::class, 'delete'])->name('customers.delete');
        Route::any('/formdata', [CustomerController::class, 'formData'])->name('customers.formData');
    });

    Route::controller(SimController::class)->prefix('admin/sim')->group(function () {
        Route::get('/', 'index')->name('Sim.Index');
        Route::get('/list', 'list')->name('Sim.List');
        Route::post('/add', 'add')->name('Sim.Add');
        Route::post('/edit', 'edit')->name('Sim.Edit');
        Route::post('/delete', 'delete')->name('Sim.Delete');
    });

    Route::prefix('admin/vehicle')->group(function () {
        Route::get('/', [VehicleController::class, 'index'])->name('Vehicle.Index');
        Route::post('/list', [VehicleController::class, 'list'])->name('Vehicle.List');
        Route::post('/add', [VehicleController::class, 'add'])->name('Vehicle.Add');
        Route::post('/edit', [VehicleController::class, 'edit'])->name('Vehicle.Edit');
        Route::post('/delete', [VehicleController::class, 'delete'])->name('Vehicle.Delete');
    });
    Route::prefix('admin/product')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('Product.Index');
        Route::post('/list', [ProductController::class, 'list'])->name('Product.List');
        Route::post('/add', [ProductController::class, 'add'])->name('Product.Add');
        Route::post('/edit', [ProductController::class, 'edit'])->name('Product.Edit');
        Route::post('/delete', [ProductController::class, 'delete'])->name('Product.Delete');
        Route::get('/formdata', [ProductController::class, 'formdata'])->name('Product.formdata');

    });
    Route::group(['prefix' => 'crm'],function (){
                Route::get('/index', [CRMController::class, 'index'])->name('CRM.Task_Management.Index');
                Route::post('/card/store', [CRMController::class, 'store'])->name('CRM.storeCard');
                Route::post('/card/update', [CRMController::class, 'update'])->name('CRM.updateCard');
                Route::post('/card/delete', [CRMController::class, 'delete'])->name('CRM.deleteCard');
                Route::get('/lead/index', [CRMController::class, 'lead'])->name('CRM.Lead_Management.Index');
                Route::post('/lead/store', [CRMController::class, 'leadStore'])->name('CRM.storeLead');
                Route::post('/lead/update', [CRMController::class, 'leadUpdate'])->name('CRM.updateLead');
                Route::post('/lead/delete', [CRMController::class, 'leadDelete'])->name('CRM.deleteLead');
                Route::post('/lead/convert', [CRMController::class, 'convertLead'])->name('CRM.convertLead');

                Route::get('/templates/index', [CRMController::class, 'templates'])->name('CRM.Email_Templates.Index');
                Route::post('/templates/store', [CRMController::class, 'templateStore'])->name('CRM.Email_Templates.Store');
                Route::post('/templates/update', [CRMController::class, 'templateUpdate'])->name('CRM.Email_Templates.Update');
                Route::post('/templates/delete', [CRMController::class, 'templateDelete'])->name('CRM.Email_Templates.Delete');

                Route::post('/lead/send-email', [CRMController::class, 'sendEmailToLead'])->name('CRM.Lead.SendEmail');

                Route::get('/pipeline/index', [CRMController::class, 'pipeline'])->name('CRM.Pipeline.Index');
                Route::get('/accounts/index', [CRMController::class, 'accounts'])->name('CRM.Accounts.Index');
                Route::get('/contacts/index', [CRMController::class, 'contacts'])->name('CRM.Contacts.Index');
                Route::get('/deals/index', [CRMController::class, 'deals'])->name('CRM.Deals.Index');
                Route::any('/deals/{deal}', [CRMController::class, 'updatedeals'])->name('deals.update');
    });
    Route::group(['prefix' => 'group'], function () {
        Route::any('/index', [GroupMaster::class, 'Index'])->name('Master.Group.Index');
        Route::any('/add', [GroupMaster::class, 'Add'])->name('Group.Add');
        Route::any('/edit', [GroupMaster::class, 'Edit'])->name('Group.Edit');
        Route::any('/delete', [GroupMaster::class, 'Delete'])->name('Group.Delete');
        Route::any('/list', [GroupMaster::class, 'List'])->name('Group.List');
        Route::any('/view', [GroupMaster::class, 'View'])->name('Group.View');
    });
    Route::group(['prefix' => 'ledger'], function () {
        Route::any('/index', [LedgerMaster::class, 'Index'])->name('Master.Ledger.Index');
        Route::any('/add', [LedgerMaster::class, 'Add'])->name('Ledger.Add');
        Route::any('/edit', [LedgerMaster::class, 'Edit'])->name('Ledger.Edit');
        Route::any('/delete', [LedgerMaster::class, 'Delete'])->name('Ledger.Delete');
        Route::any('/list', [LedgerMaster::class, 'List'])->name('Ledger.List');
        Route::any('/view', [LedgerMaster::class, 'View'])->name('Ledger.View');
    });
    Route::group(['prefix' => 'session'], function () {
            Route::any('/index', [SessionMaster::class, 'Index'])->name('Master.Session.Index');
            Route::any('/add', [SessionMaster::class, 'Add'])->name('Session.Add');
            Route::any('/edit', [SessionMaster::class, 'Edit'])->name('Session.Edit');
            // Route::any('/delete', [SessionMasterController::class, 'Delete'])->name('Session.Delete');
    });

        Route::group(['prefix' => 'finance'],function (){
                Route::group(['prefix' => 'purchase'], function () {
                    Route::any('/index', [PurchaseController::class, 'Index'])->name('Finance.Purchase.Index');
                    Route::any('/edit', [PurchaseController::class, 'Edit'])->name('Finance.Purchase.Edit');
                    Route::any('/list', [PurchaseController::class, 'List'])->name('Finance.Purchase.List');
                    Route::any('/add', [PurchaseController::class, 'Add'])->name('Finance.Purchase.Add');
                    Route::any('/delete', [PurchaseController::class, 'Delete'])->name('Finance.Purchase.Delete');
                    Route::any('/generate-invoice', [PurchaseController::class, 'InvoiceGen'])->name('Finance.Purchase.GenInv');
                });
                 Route::group(['prefix' => 'sale'], function () {
                    Route::any('/index', [SalesController::class, 'Index'])->name('Finance.Sale.Index');
                    Route::any('/edit', [SalesController::class, 'Edit'])->name('Finance.Sale.Edit');
                    Route::any('/list', [SalesController::class, 'List'])->name('Finance.Sale.List');
                    Route::any('/add', [SalesController::class, 'Add'])->name('Finance.Sale.Add');
                    Route::any('/delete', [SalesController::class, 'Delete'])->name('Finance.Sale.Delete');
                    Route::any('/generate-invoice', [SalesController::class, 'InvoiceGen'])->name('Finance.Sale.GenInv');
                });
        });
        Route::group(['prefix' => 'report'],function (){
             Route::any('/index', [ReportController::class, 'Index'])->name('Report.Item_Report.Index');
             Route::any('/list', [ReportController::class, 'List'])->name('Report.Item_Report.List');
        });

    Route::prefix('admin/accounts')->name('admin.accounts.')->group(function () {
        Route::any('/formData', [AccountController::class, 'formData'])->name('formData');
        Route::any('/list', [AccountController::class, 'list'])->name('list');
        Route::any('/add', [AccountController::class, 'add'])->name('add');
        Route::any('/edit', [AccountController::class, 'edit'])->name('edit');
        Route::any('/delete', [AccountController::class, 'delete'])->name('delete');
    });
    Route::prefix('deals')->group(function() {
        Route::any('/list', [DealController::class, 'list'])->name('deals.list');
        Route::any('/form-data', [DealController::class, 'formData'])->name('deals.formData');
        Route::any('/add', [DealController::class, 'store'])->name('deals.add');
        Route::any('/edit', [DealController::class, 'update'])->name('deals.edit');
        Route::any('/delete', [DealController::class, 'destroy'])->name('deals.delete');
    });
Route::prefix('admin/employees/{employee}/salaries')->middleware(['auth'])->group(function () {
    Route::any('/', [SalaryController::class, 'indexPage'])->name('admin.employees.salary.page'); // Page view
    Route::any('/list', [SalaryController::class, 'list'])->name('admin.employees.salary.list');   // List (AJAX)
    Route::any('/add', [SalaryController::class, 'add'])->name('admin.employees.salary.add');     // Add
    Route::any('/edit/{id}', [SalaryController::class, 'edit'])->name('admin.employees.salary.edit'); // Edit fetch
    Route::any('/update/{id}', [SalaryController::class, 'update'])->name('admin.employees.salary.update'); // Update
});

Route::any('/admin/salary/delete', [SalaryController::class, 'delete'])->name('admin.salary.delete');
    // Employee Attendance
    Route::any('admin/employees/{employee}/attendances', [EmployeeAttendanceController::class,'indexPage'])->name('admin.employees.attendance.page'); // page view
    Route::any('admin/employees/{employee}/attendances/list', [EmployeeAttendanceController::class,'index'])->name('admin.employees.attendance.list'); // json list
    Route::any('admin/employees/attendances', [EmployeeAttendanceController::class,'store'])->name('admin.employees.attendance.store');
    Route::any('admin/employees/attendances/{id}', [EmployeeAttendanceController::class,'destroy'])->name('admin.employees.attendance.destroy');
    Route::get('admin/leaves', [LeaveController::class, 'index'])->name('leaves.index');

    // AJAX actions
    Route::any('admin/leaves/store', [LeaveController::class, 'store'])->name('leaves.store');
    Route::any('admin/leaves/{id}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
    Route::any('admin/leaves/{id}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');
    Route::any('admin/leaves/fetch', [LeaveController::class, 'fetch'])->name('leaves.fetch');

    Route::prefix('admin')->name('admin.')->group(function () {
        // Default monthly report (GET)
        Route::get('salaries', [SalaryController::class, 'salarycalculation'])->name('salaries.index');

        // Filter monthly report (POST)
        Route::post('salaries/filter', [SalaryController::class, 'filterSalary'])->name('salaries.filter');
    });
    Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
    Route::post('/permissions/update-roles', [PermissionController::class, 'updateRoles'])->name('permissions.updateRoles');
    Route::prefix('admin/subscription')->group(function () {
        Route::any('/', [SubscriptionPlanController::class, 'index'])->name('index.subscription');
        Route::any('list', [SubscriptionPlanController::class, 'fetch'])->name('list.subscription');
        Route::any('add', [SubscriptionPlanController::class, 'store'])->name('add.subscription');
        Route::any('edit', [SubscriptionPlanController::class, 'update'])->name('edit.subscription');
        Route::any('delete', [SubscriptionPlanController::class, 'destroy'])->name('delete.subscription');
    });
    Route::post('admin/company/bulk', [CompanyController::class, 'bulkUpload'])->name('bulk.company');
    Route::get('admin/company/sample', [CompanyController::class, 'downloadSample'])->name('download.sample.company');
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('installations', [InstallationController::class, 'index'])->name('installations.index');
        Route::get('installations/formdata', [InstallationController::class, 'formData'])->name('installations.formdata');
        Route::post('installations/store', [InstallationController::class, 'store'])->name('installations.store');
        Route::post('installations/{id}/update', [InstallationController::class, 'update'])->name('installations.update');
        Route::delete('installations/{id}/delete', [InstallationController::class, 'delete'])->name('installations.delete');
        Route::get('installations/{id}', [InstallationController::class, 'show'])->name('installations.show');
        Route::post('installations/customerdata', [CustomerController::class, 'customerDropdownData'])->name('installations.customerData');
    });
    Route::prefix('admin/tickets')->group(function(){
        Route::get('/', [TicketController::class,'index'])->name('tickets.index');
        Route::get('/formdata', [TicketController::class,'formData'])->name('tickets.formdata');
        Route::post('/store', [TicketController::class,'store'])->name('tickets.store');
        Route::delete('/{id}/delete', [TicketController::class,'destroy']);
        Route::get('/{ticket_id}/comments', [TicketController::class,'getComments']);
        Route::post('/add-comment', [TicketController::class,'addComment'])->name('tickets.add_comment');
    });
    Route::prefix('hr')->name('hr.')->group(function () {
        Route::get('appraisals', [AppraisalController::class, 'index'])->name('appraisals.index');
        Route::get('appraisals/formdata', [AppraisalController::class, 'formdata'])->name('appraisals.formdata');
        Route::post('appraisals/add', [AppraisalController::class, 'store'])->name('appraisals.store');
        Route::get('appraisals/{appraisal}/edit', [AppraisalController::class, 'edit'])->name('appraisals.edit');
        Route::put('appraisals/{appraisal}', [AppraisalController::class, 'update'])->name('appraisals.update');
        Route::delete('appraisals/{appraisal}', [AppraisalController::class, 'destroy'])->name('appraisals.destroy');
    });
    Route::prefix('admin/tickets')->name('tickets.')->group(function () {
        Route::get('kpis', [TicketKpiController::class, 'index'])->name('kpis');
    });
    Route::prefix('admin/sales')->group(function() {
        Route::get('/pending', [SalesController::class, 'pending'])->name('sales.pending');
    });
      Route::prefix('admin/purchase')->group(function() {
        Route::get('/pending', [PurchaseController::class, 'pending'])->name('purchase.pending');
    });
    Route::get('/admin/allowances', [AllowanceController::class, 'index']);
    Route::get('/admin/allowances/fetch', [AllowanceController::class, 'fetch']);
    Route::post('/admin/allowances/store', [AllowanceController::class, 'store']);
    Route::patch('/admin/allowances/{id}/approve', [AllowanceController::class, 'approve']);
    Route::patch('/admin/allowances/{id}/reject', [AllowanceController::class, 'reject']);
    Route::delete('/admin/allowances/{id}', [AllowanceController::class, 'destroy']);
    Route::get('/admin/customers/{customer}/resources', [CustomerController::class, 'getResources'])->name('admin.customers.resources');
    Route::prefix('admin')->name('CRM.')->group(function () {
        Route::get('whatsapp-templates', [CRMController::class, 'whatsappTemplates'])->name('WhatsApp_Templates');
        Route::post('whatsapp-templates/store', [CRMController::class, 'whatsappTemplateStore'])->name('WhatsApp_Templates.Store');
        Route::post('whatsapp-templates/update', [CRMController::class, 'whatsappTemplateUpdate'])->name('WhatsApp_Templates.Update');
        Route::post('whatsapp-templates/delete', [CRMController::class, 'whatsappTemplateDelete'])->name('WhatsApp_Templates.Delete');
    });



    Route::prefix('customer/category')->group(function () {
        Route::get('/', [CustomerCategoryController::class, 'index'])->name('Customers.Category.Index');
        Route::any('/list', [CustomerCategoryController ::class, 'list'])->name('Customers.Category.List');
        Route::any('/form-data', [CustomerCategoryController::class, 'formData'])->name('Customers.Category.FormData');
        Route::post('/add', [CustomerCategoryController::class, 'add'])->name('Customers.Category.Add');
        Route::post('/edit', [CustomerCategoryController::class, 'edit'])->name('Customers.Category.Edit');
        Route::post('/delete', [CustomerCategoryController::class, 'delete'])->name('Customers.Category.Delete');
    });


});





