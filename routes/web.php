<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ToolController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\LicenseActivationController;
use App\Http\Controllers\Admin\BackupController;

// Modeller
use App\Models\AnalysisMethod;

// Kontrolcüler - ADMIN
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UserLogController;
use App\Http\Controllers\Admin\DefinitionController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\ScopeTypeController;
use App\Http\Controllers\Admin\ScopeParameterController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\OfferTemplateController;
use App\Http\Controllers\Admin\CustomerRequestController;
use App\Http\Controllers\Admin\SampleController;
use App\Http\Controllers\Admin\DeviceController;
use App\Http\Controllers\Admin\MeasurementPlanController;
use App\Http\Controllers\Admin\TaskController; 
use App\Http\Controllers\Admin\SampleManagementController; 
use App\Http\Controllers\Admin\SampleTransferController;
use App\Http\Controllers\Admin\SamplePreparationController;
use App\Http\Controllers\Admin\TestManagementController;
use App\Http\Controllers\Admin\SampleDisposalController;
use App\Http\Controllers\Admin\StorageLocationController;
use App\Http\Controllers\Admin\AnalysisParameterController; 
use App\Http\Controllers\Admin\MethodManagementController;
use App\Http\Controllers\Admin\ReportGenerationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\InventoryController; 
use App\Http\Controllers\Admin\PurchaseController; 
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\PurchaseOfferController;
use App\Http\Controllers\Admin\PurchaseOrderController;
use App\Http\Controllers\Admin\EquipmentController;
use App\Http\Controllers\Admin\PersonnelController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\BotController;
use Illuminate\Support\Facades\Schedule;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\KnowledgeBaseController;

// QMS Kontrolcüleri
use App\Http\Controllers\Admin\Qms\DocumentController as QmsDocumentController;
use App\Http\Controllers\Admin\Qms\TrainingRequestController;
use App\Http\Controllers\Admin\Qms\TrainingController;
use App\Http\Controllers\Admin\Qms\TrainingPlanController;
use App\Http\Controllers\Admin\Qms\MyTrainingController;
use App\Http\Controllers\Admin\Qms\FeedbackController;
use App\Http\Controllers\Admin\Qms\RiskController;
use App\Http\Controllers\Admin\Qms\EmergencyPlanController;

// PUBLIC KONTROLCÜLER
use App\Http\Controllers\PublicDeviceController; 
use App\Http\Controllers\PublicReportController; 
use App\Http\Controllers\PublicController;
use App\Http\Controllers\PublicFeedbackController;

/*
|--------------------------------------------------------------------------
| Web Rotaları
|--------------------------------------------------------------------------
*/
Route::get('/license-activation', [LicenseActivationController::class, 'showForm'])->name('license.activation');
Route::post('/license-verify', [LicenseActivationController::class, 'verifyAndSave'])->name('license.verify');


Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/timeline_demo', function () { 
    return view('admin.timeline_demo'); 
});

// --- DIŞA AÇIK FORM ROTALARI (HERKES ERİŞEBİLİR) ---
Route::prefix('form')->name('public.feedback.')->group(function () {
    Route::get('/durum-sorgula', [PublicFeedbackController::class, 'trackingForm'])->name('tracking');
    Route::post('/durum-sorgula', [PublicFeedbackController::class, 'track'])->name('track');
    Route::get('/sonuc/{code}', [PublicFeedbackController::class, 'success'])->name('success');
    
    // Dinamik rotalar en sonda
    Route::get('/{slug}', [PublicFeedbackController::class, 'show'])->name('show');
    Route::post('/{slug}', [PublicFeedbackController::class, 'store'])->name('store');
});

// --- HERKESE AÇIK QR HEDEFLERİ ---
Route::get('/device-verification/{inventory_no}', [PublicDeviceController::class, 'show'])->name('public.device.show');
Route::get('/verify-report/{barcode}', [PublicReportController::class, 'show'])->name('public.report.show');
Route::get('/verify-certificate/{code}', [PublicController::class, 'verifyCertificate'])->name('public.certificate.verify');

// --- YETKİLİ KULLANICI GRUBU ---
Route::middleware(['auth', 'verified', 'active_user'])->group(function () {

    Route::get('switch-role/{roleId}', [\App\Http\Controllers\Admin\RoleController::class, 'switchRole'])
         ->name('user.switch-role');
    
    // --- DASHBOARD ---
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- PROFİL YÖNETİMİ ---
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::get('/profile/security', 'security')->name('profile.security');
        Route::get('/profile/notifications', 'notifications')->name('profile.notifications');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    // --- ADMİN PANELİ ANA GRUBU ---
    Route::prefix('admin')->name('admin.')->group(function () {

       // web.php
Route::prefix('recycle-bin')->name('recycle-bin.')->group(function() {
    Route::get('/', [\App\Http\Controllers\Admin\RecycleBinController::class, 'index'])->name('index');
    
    // Numuneler
    Route::post('/restore-sample/{id}', [\App\Http\Controllers\Admin\RecycleBinController::class, 'restoreSample'])->name('restore-sample');
    Route::delete('/force-delete-sample/{id}', [\App\Http\Controllers\Admin\RecycleBinController::class, 'forceDeleteSample'])->name('force-delete-sample');
    
    // Teklifler
    Route::post('/restore-offer/{id}', [\App\Http\Controllers\Admin\RecycleBinController::class, 'restoreOffer'])->name('restore-offer');
    Route::delete('/force-delete-offer/{id}', [\App\Http\Controllers\Admin\RecycleBinController::class, 'forceDeleteOffer'])->name('force-delete-offer');

    // Talepler (Customer Requests)
    Route::post('/restore-request/{id}', [\App\Http\Controllers\Admin\RecycleBinController::class, 'restoreRequest'])->name('restore-request');
    Route::delete('/force-delete-request/{id}', [\App\Http\Controllers\Admin\RecycleBinController::class, 'forceDeleteRequest'])->name('force-delete-request');

    // Müşteriler (Customers)
    Route::post('/restore-customer/{id}', [\App\Http\Controllers\Admin\RecycleBinController::class, 'restoreCustomer'])->name('restore-customer');
    Route::delete('/force-delete-customer/{id}', [\App\Http\Controllers\Admin\RecycleBinController::class, 'forceDeleteCustomer'])->name('force-delete-customer');
});


        // Tedarikçi Sınıfları, Soruları ve Kriterleri
        Route::prefix('supplier-classes')->name('supplier-classes.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\SupplierClassController::class, 'index'])->name('index');
            Route::post('/', [App\Http\Controllers\Admin\SupplierClassController::class, 'store'])->name('store');
            Route::get('/{id}', [App\Http\Controllers\Admin\SupplierClassController::class, 'show'])->name('show');
            
            // Sorular İçin
            Route::post('/{id}/questions', [App\Http\Controllers\Admin\SupplierClassController::class, 'storeQuestion'])->name('questions.store');
            Route::delete('/questions/{id}', [App\Http\Controllers\Admin\SupplierClassController::class, 'destroyQuestion'])->name('questions.destroy');
            
            // Kriterler İçin
            Route::post('/{id}/criteria', [App\Http\Controllers\Admin\SupplierClassController::class, 'storeCriterion'])->name('criteria.store');
            Route::delete('/criteria/{id}', [App\Http\Controllers\Admin\SupplierClassController::class, 'destroyCriterion'])->name('criteria.destroy');
        });

        // CİHAZ YÖNETİMİ
Route::controller(DeviceController::class)->prefix('devices')->name('devices.')->group(function() {
    // AJAX Arama (Select2 için)
    Route::get('/search', 'search')->name('search');

    // İşlem Rotaları
    Route::post('/{device}/maintenance', 'addMaintenance')->name('add_maintenance');
    Route::post('/{device}/calibration', 'addCalibration')->name('add_calibration');
    Route::put('/maintenance/{id}', 'updateMaintenance')->name('update_maintenance');
    Route::delete('/maintenance/{id}', 'deleteMaintenance')->name('delete_maintenance');
    Route::put('/calibration/{id}', 'updateCalibration')->name('update_calibration');
    Route::delete('/calibration/{id}', 'deleteCalibration')->name('delete_calibration');
    // QC Raporu
    Route::get('/{id}/qc-report', 'qcReport')->name('qc_report');
});

        // Standart Resource Rotaları
        Route::resource('devices', DeviceController::class)->except(['store']); 
        Route::post('devices', [DeviceController::class, 'store'])->name('devices.store');
        
        // --- DUYURU VE ROBOT SİSTEMİ ---

        // 1. Duyuru Listeleme
        Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');

        // 2. Robot Yönetim Merkezi (Sadece Admin)
        Route::middleware(['role:admin'])->prefix('bots')->name('bots.')->group(function() {
            Route::get('/', [BotController::class, 'index'])->name('index'); 
            Route::post('/run/{bot_key}', [BotController::class, 'run'])->name('run'); 
        });

        // TÜRKAK ASİST DOKÜMANLARI
        Route::get('/turkak-documents', [App\Http\Controllers\Admin\TurkakDocumentController::class, 'index'])->name('turkak-documents.index');
        Route::post('/turkak-documents/sync', [App\Http\Controllers\Admin\TurkakDocumentController::class, 'sync'])->name('turkak-documents.sync');
        Route::post('/turkak-settings/update', [App\Http\Controllers\Admin\TurkakDocumentController::class, 'updateSettings'])->name('turkak-settings.update');
        Route::get('/turkak-documents/download/{id}', [App\Http\Controllers\Admin\TurkakDocumentController::class, 'download'])->name('turkak-documents.download');

        // --- KULLANICI AYARLARI (Kişisel) ---
        Route::post('/user/update-settings', [UserController::class, 'updateSettings'])->name('user.update-settings');

        // --- GLOBAL SİSTEM AYARLARI (Sadece Admin) ---
        Route::middleware(['role:admin'])->group(function() {
            Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
            Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
        });

        // --- BİLDİRİM ROTALARI ---
        Route::post('/notifications/read/{id}', function($id) {
            $notification = auth()->user()->notifications()->find($id);
            if($notification) {
                $notification->markAsRead();
            }
            return response()->json(['success' => true]);
        })->name('notifications.read');

        Route::get('/notifications/mark-all-read', function() {
            auth()->user()->unreadNotifications->markAsRead();
            return back();
        })->name('notifications.mark-all-read');

        // --- NOTLAR & ARAÇLAR ---
        Route::get('/get-notes', [ToolController::class, 'getNotes']);
        Route::post('/add-note', [ToolController::class, 'addNote']);
        Route::delete('/delete-note/{id}', [ToolController::class, 'deleteNote']);
        Route::get('/get-exchange-rates', [ToolController::class, 'getExchangeRates'])->name('get.rates');
        
        // AJAX: Müşteri Yetkilileri
        Route::get('/get-contacts/{customerId}', function($customerId) {
            $contacts = \App\Models\Contact::where('customer_id', $customerId)
                        ->where('is_active', true)
                        ->get(['id', 'full_name']);
            return response()->json($contacts);
        })->name('get.contacts');

        // --- MÜŞTERİ YÖNETİMİ ---
        Route::middleware(['check.module:customers'])->group(function () {
            Route::get('/get-customer-details/{id}', function($id) {
                return \App\Models\Customer::find($id);
            });
            Route::get('/customers/search', [\App\Http\Controllers\Admin\CustomerController::class, 'search'])->name('customers.search');
            Route::patch('/customers/{customer}/toggle', [CustomerController::class, 'toggleStatus'])->name('customers.toggle');
            Route::resource('customers', CustomerController::class);
            Route::resource('contacts', ContactController::class);
        });

        // ==================================================
        //  SATIN ALMA YÖNETİMİ (Purchase Management)
        // ==================================================
        Route::prefix('purchase')->name('purchase.')->group(function() {
            // 1. Talepler
            Route::controller(PurchaseController::class)->prefix('requests')->name('requests.')->group(function() {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{id}', 'show')->name('show');
                Route::get('/{id}/print', 'printForm')->name('print'); 
                Route::post('/{id}/status', 'updateStatus')->name('update-status');
            });
            // 2. Teklifler
            Route::controller(PurchaseOfferController::class)->prefix('offers')->name('offers.')->group(function() {
                Route::get('/', 'index')->name('index'); 
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::post('/{id}/select-winner', 'selectWinner')->name('select-winner');
            });
            // 3. Siparişler
            Route::controller(PurchaseOrderController::class)->prefix('orders')->name('orders.')->group(function() {
                Route::get('/', 'index')->name('index');
                Route::get('/{id}', 'show')->name('show');
                Route::get('/{id}/delivery', 'deliveryForm')->name('delivery-form');
                Route::post('/{id}/delivery', 'storeDelivery')->name('store-delivery');
                Route::post('/{id}/update-delivery', 'updateDelivery')->name('update-delivery'); 
                Route::post('/{id}/complete', 'completeOrder')->name('complete'); 
            });
        });

        // ==================================================
        //  KULLANIM KILAVUZU / WIKI
        //  Admin ve role_id=2 Kalite Yöneticisi erişimi controller içinde kontrol edilir.
        // ==================================================
        Route::prefix('kullanim-kilavuzu')->name('knowledge-base.')->group(function () {
            Route::get('/', [KnowledgeBaseController::class, 'index'])
                ->name('index');

            Route::get('/{category}/{filename}/goruntule', [KnowledgeBaseController::class, 'view'])
                ->whereIn('category', ['moduller', 'qms', 'satis', 'sozlesmeler', 'politikalar'])
                ->name('view');

            Route::get('/{category}/{filename}/indir', [KnowledgeBaseController::class, 'download'])
                ->whereIn('category', ['moduller', 'qms', 'satis', 'sozlesmeler', 'politikalar'])
                ->name('download');
        });

        // ==================================================
        //  QMS - KALİTE YÖNETİM SİSTEMİ
        // ==================================================
        Route::prefix('qms')->name('qms.')->group(function () {
            
            // --- 0. DASHBOARDLAR ---
            Route::get('risks/dashboard', [App\Http\Controllers\Admin\Qms\RiskDashboardController::class, 'index'])->name('risks.dashboard');
            Route::get('trainings/dashboard', [\App\Http\Controllers\Admin\Qms\TrainingController::class, 'dashboard'])->name('trainings.dashboard');
            Route::get('audits/dashboard', [\App\Http\Controllers\Admin\Qms\AuditController::class, 'dashboard'])->name('audits.dashboard');

            // 1. EĞİTİM TALEPLERİ
            Route::prefix('requests')->name('requests.')->group(function () {
                Route::get('/', [TrainingRequestController::class, 'index'])->name('index');
                Route::post('/{id}/update', [TrainingRequestController::class, 'updateStatus'])->name('update');
                Route::delete('/{id}', [TrainingRequestController::class, 'destroy'])->name('destroy');
            });

            // 2. DOKÜMAN YÖNETİMİ
            Route::controller(QmsDocumentController::class)->prefix('documents')->name('documents.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::post('/folder/{id}/unlock', 'unlockFolder')->name('folder.unlock');
                Route::post('/store-bulk', 'storeBulk')->name('store-bulk');
                Route::post('/store-bulk-history', 'storeBulkHistory')->name('store-bulk-history');
                Route::get('/{id}/print-distribution', 'printDistributionForm')->name('print-distribution');
                Route::get('/{id}', 'show')->name('show');
                Route::delete('/{id}', 'destroy')->name('destroy');
                Route::get('/download/{versionId}', 'download')->name('download');
                Route::post('/approve/{versionId}', 'approve')->name('approve');
                Route::post('/{id}/revise', 'revise')->name('revise');
                Route::post('/create-folder', 'storeFolder')->name('create-folder');
                Route::post('/folder/{id}/update', 'updateFolder')->name('folder.update');
                Route::delete('/folder/{id}', 'destroyFolder')->name('folder.destroy');
                Route::post('/distribute/{versionId}', 'distribute')->name('distribute');
                Route::post('/mark-read/{versionId}', 'markAsRead')->name('mark-read');
            });

            // 3. DENETİM YÖNETİMİ
            Route::prefix('audits')->name('audits.')->group(function () {
                Route::resource('plans', \App\Http\Controllers\Admin\Qms\AuditPlanController::class);
                Route::resource('checklists', \App\Http\Controllers\Admin\Qms\AuditChecklistController::class);
                Route::post('checklists/{id}/questions', [\App\Http\Controllers\Admin\Qms\AuditChecklistController::class, 'storeQuestion'])->name('checklists.questions.store');
                Route::delete('questions/{id}', [\App\Http\Controllers\Admin\Qms\AuditChecklistController::class, 'destroyQuestion'])->name('questions.destroy');
                Route::get('/{id}/perform', [\App\Http\Controllers\Admin\Qms\AuditController::class, 'perform'])->name('perform');
                Route::post('/{id}/findings', [\App\Http\Controllers\Admin\Qms\AuditController::class, 'storeFinding'])->name('findings.store');
                Route::post('/{id}/complete', [\App\Http\Controllers\Admin\Qms\AuditController::class, 'complete'])->name('complete');
                Route::get('/{id}/report', [\App\Http\Controllers\Admin\Qms\AuditController::class, 'report'])->name('report');
                Route::resource('/', \App\Http\Controllers\Admin\Qms\AuditController::class)->parameters(['' => 'audit']);
            });

            // 4. CAPA YÖNETİMİ
            Route::prefix('capas')->name('capas.')->group(function () {
                Route::resource('/', \App\Http\Controllers\Admin\Qms\CapaController::class)->parameters(['' => 'capa']);
                Route::post('/{id}/save-root-cause', [\App\Http\Controllers\Admin\Qms\CapaController::class, 'saveRootCause'])->name('save-root-cause');
                Route::post('/{id}/add-action', [\App\Http\Controllers\Admin\Qms\CapaController::class, 'addAction'])->name('add-action');
                Route::post('/action/{actionId}/complete', [\App\Http\Controllers\Admin\Qms\CapaController::class, 'completeAction'])->name('actions.complete');
                Route::get('/{id}/report', [\App\Http\Controllers\Admin\Qms\CapaController::class, 'report'])->name('report');
                Route::post('/{id}/close', [\App\Http\Controllers\Admin\Qms\CapaController::class, 'closeCapa'])->name('close');
            });

            // 5. DEĞİŞİKLİK YÖNETİMİ
            Route::prefix('changes')->name('changes.')->group(function () {
                Route::resource('/', \App\Http\Controllers\Admin\Qms\ChangeController::class)->parameters(['' => 'change']);
                Route::post('/{id}/add-risk', [\App\Http\Controllers\Admin\Qms\ChangeController::class, 'addRisk'])->name('add-risk');
                Route::post('/risk/{riskId}/update', [\App\Http\Controllers\Admin\Qms\ChangeController::class, 'updateRisk'])->name('update-risk');
                Route::delete('/risk/{riskId}', [\App\Http\Controllers\Admin\Qms\ChangeController::class, 'deleteRisk'])->name('delete-risk');
                Route::post('/{id}/add-action', [\App\Http\Controllers\Admin\Qms\ChangeController::class, 'addAction'])->name('add-action');
                Route::post('/action/{actionId}/update', [\App\Http\Controllers\Admin\Qms\ChangeController::class, 'updateAction'])->name('update-action');
                Route::post('/action/{actionId}/complete', [\App\Http\Controllers\Admin\Qms\ChangeController::class, 'completeAction'])->name('actions.complete');
                Route::post('/{id}/submit-approval', [\App\Http\Controllers\Admin\Qms\ChangeController::class, 'submitForApproval'])->name('submit-approval');
                Route::post('/{id}/approve', [\App\Http\Controllers\Admin\Qms\ChangeController::class, 'approveChange'])->name('approve');
                Route::post('/{id}/complete-process', [\App\Http\Controllers\Admin\Qms\ChangeController::class, 'completeProcess'])->name('complete-process');
                Route::post('/{id}/verify-close', [\App\Http\Controllers\Admin\Qms\ChangeController::class, 'verifyAndClose'])->name('verify-close');
                Route::post('/{id}/upload', [\App\Http\Controllers\Admin\Qms\ChangeController::class, 'uploadAttachment'])->name('upload');
                Route::delete('/attachment/{id}', [\App\Http\Controllers\Admin\Qms\ChangeController::class, 'deleteAttachment'])->name('delete-attachment');
                Route::get('/{id}/report', [\App\Http\Controllers\Admin\Qms\ChangeController::class, 'report'])->name('report');
                Route::post('/{id}/announce', [\App\Http\Controllers\Admin\Qms\ChangeController::class, 'sendAnnouncement'])->name('announce');
            });

            // 6. EĞİTİM YÖNETİMİ
            Route::prefix('trainings')->name('trainings.')->group(function () {
                Route::post('/run-daily-jobs', [\App\Http\Controllers\Admin\Qms\TrainingController::class, 'runDailyJobs'])->name('run-daily-jobs');
                Route::resource('/', TrainingController::class)->parameters(['' => 'training']);
                Route::post('/{id}/upload-material', [TrainingController::class, 'uploadMaterial'])->name('upload-material');
                Route::delete('/material/{materialId}', [TrainingController::class, 'deleteMaterial'])->name('delete-material');
                Route::post('/{id}/questions', [TrainingController::class, 'storeQuestion'])->name('questions.store');
                Route::delete('/questions/{questionId}', [TrainingController::class, 'deleteQuestion'])->name('questions.destroy');
            });

            // 7. EĞİTİM PLANLAMA
            Route::prefix('training-plans')->name('plans.')->group(function () {
                Route::get('/', [TrainingPlanController::class, 'index'])->name('index');
                Route::get('/create', [TrainingPlanController::class, 'create'])->name('create');
                Route::post('/', [TrainingPlanController::class, 'store'])->name('store');
                Route::get('/{id}', [TrainingPlanController::class, 'show'])->name('show');
                Route::post('/{id}/cancel', [TrainingPlanController::class, 'cancel'])->name('cancel');
                Route::get('/{id}/print', [\App\Http\Controllers\Admin\Qms\TrainingPlanController::class, 'printForm'])->name('print-form');
                Route::get('/{id}/edit', [\App\Http\Controllers\Admin\Qms\TrainingPlanController::class, 'edit'])->name('edit');
                Route::put('/{id}', [\App\Http\Controllers\Admin\Qms\TrainingPlanController::class, 'update'])->name('update');
            });

            // 8. PERSONEL EĞİTİM EKRANLARI
            Route::prefix('my-trainings')->name('my-trainings.')->group(function () {
                Route::get('/', [MyTrainingController::class, 'index'])->name('index');
                Route::get('/{id}', [MyTrainingController::class, 'show'])->name('show');
                Route::get('/{id}/exam', [MyTrainingController::class, 'startExam'])->name('exam.start');
                Route::post('/{id}/exam', [MyTrainingController::class, 'submitExam'])->name('exam.submit');
                Route::post('/{id}/evaluate', [MyTrainingController::class, 'storeEvaluation'])->name('evaluate.store');
                Route::post('/request-training', [MyTrainingController::class, 'storeRequest'])->name('request.store');
            });

            // 9. GERİ BİLDİRİM
            Route::prefix('feedbacks')->name('feedbacks.')->group(function () {
                Route::get('/report', [\App\Http\Controllers\Admin\Qms\FeedbackController::class, 'report'])->name('report');
                Route::get('/forms', [\App\Http\Controllers\Admin\Qms\FeedbackController::class, 'forms'])->name('forms');
                Route::get('/{id}/print', [\App\Http\Controllers\Admin\Qms\FeedbackController::class, 'printForm'])->name('print');
                Route::get('/', [\App\Http\Controllers\Admin\Qms\FeedbackController::class, 'index'])->name('index');
                Route::get('/{id}', [\App\Http\Controllers\Admin\Qms\FeedbackController::class, 'show'])->name('show');
                Route::put('/{id}', [\App\Http\Controllers\Admin\Qms\FeedbackController::class, 'update'])->name('update');
            });

            // 10. RİSK VE FIRSAT YÖNETİMİ
            Route::get('risks/general-report', [App\Http\Controllers\Admin\Qms\RiskController::class, 'generalReport'])->name('risks.general-report');
            Route::post('risks/{risk}/action', [RiskController::class, 'storeAction'])->name('risks.action.store');
            Route::put('risks/action/{id}/complete', [RiskController::class, 'completeAction'])->name('risks.action.complete');
            Route::resource('risks', RiskController::class);

            // 11. ACİL DURUM PLANLARI
            Route::post('emergency-plans/{id}/complete-drill', [EmergencyPlanController::class, 'completeDrill'])->name('emergency-plans.complete-drill');
            Route::post('emergency-plans/{id}/store-drill', [EmergencyPlanController::class, 'storeDrillResult'])->name('emergency-plans.store-drill');
            Route::get('emergency-drills/{id}/report', [EmergencyPlanController::class, 'showDrillReport'])->name('emergency-drills.report');
            Route::resource('emergency-plans', EmergencyPlanController::class);

            // CRON Jobs
            Schedule::command('qms:send-reminders')->dailyAt('09:00')->name('send-training-reminders')->withoutOverlapping();
            Schedule::command('qms:check-expiry')->dailyAt('08:30')->name('check-certificate-expiry')->withoutOverlapping();
            Schedule::command('scrape:csb')->hourly();

        }); // QMS SONU

        // --- TEDARİKÇİ YÖNETİMİ ---
        Route::controller(SupplierController::class)->prefix('suppliers')->name('suppliers.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}', 'show')->name('show');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
            Route::post('/{id}/evaluate', 'storeEvaluation')->name('evaluate');
        });

        // ==================================================
        //  GENEL KAYNAK ROTALARI (RESOURCE)
        // ==================================================
        Route::resource('reports', ReportController::class);
        Route::resource('equipment', EquipmentController::class);
        Route::resource('tasks', TaskController::class);
        Route::resource('departments', DepartmentController::class);
        Route::resource('personnel', PersonnelController::class);
        Route::get('templates', [OfferTemplateController::class, 'index'])->name('templates.index');

        // --- AKTİVİTE YÖNETİMİ ---
        Route::middleware(['check.module:activities'])->group(function () {
            Route::resource('activities', ActivityController::class);
        });

        // --- MÜŞTERİ TALEP YÖNETİMİ ---
        Route::group(['prefix' => 'requests', 'as' => 'requests.'], function () {
            Route::get('/', [CustomerRequestController::class, 'index'])->name('index');
            Route::get('/create', [CustomerRequestController::class, 'create'])->name('create');
            Route::post('/', [CustomerRequestController::class, 'store'])->name('store');
            Route::get('/{request}/edit', [CustomerRequestController::class, 'edit'])->name('edit');
            Route::put('/{request}', [CustomerRequestController::class, 'update'])->name('update');
            Route::delete('/{request}', [CustomerRequestController::class, 'destroy'])->name('destroy');
            Route::get('/{id}/convert', [CustomerRequestController::class, 'convertToOffer'])->name('convert');
        });

        // --- TEKLİF YÖNETİMİ ---
        Route::middleware(['check.module:offers'])->group(function () {
            Route::resource('offers', OfferController::class); 
            Route::get('get-customer-contacts/{id}', [OfferController::class, 'getContacts'])->name('offers.get-contacts');
            Route::get('get-params-for-offer', [OfferController::class, 'getParamsForOffer'])->name('offers.get-params');
            Route::get('offers/{offer}/print/{template}', [OfferTemplateController::class, 'exportPdf'])->name('offers.print');
            Route::get('offers/{offer}/download-odt/{template}', [OfferTemplateController::class, 'downloadProposal'])->name('offers.download-odt');
            Route::get('offers/{offer}/export/excel', [OfferController::class, 'exportExcel'])->name('offers.export.excel');
            
            // YENİ EKLENEN: Teklif revizyonunu geri alma (İptal Etme) rotası
            Route::post('offers/{offer}/rollback-revision/{revision}', [OfferController::class, 'rollbackRevision'])->name('offers.rollback-revision');
        });

        // --- NUMUNE İŞLEMLERİ ---
        Route::controller(SampleController::class)->prefix('samples')->name('samples.')->group(function () {
            Route::get('/create', 'create')->name('create');
            Route::get('/get-items/{offerId}', 'getOfferItems')->name('get-items');
            Route::post('/store', 'store')->name('store');
            Route::get('/print/{id}', 'printLabel')->name('print');
            Route::delete('/{id}', 'destroy')->name('destroy'); 
            Route::get('/print-bulk', 'printBulk')->name('print-bulk');
            Route::get('/search-parameters', 'searchParameters')->name('search-parameters');
            Route::get('/print-bulk-v2', 'printBulkV2')->name('print-bulk-v2');
            Route::get('/manual-barcode-print', 'manualBarcodePrint')->name('manual-barcode-print');
            Route::get('/print-bulk-v3', 'printBulkV3')->name('print-bulk-v3');
            Route::post('/store-delivery-plan', 'storeDeliveryPlan')->name('store-delivery-plan');
            Route::get('/print-delivery/{plan_id}', 'printDelivery')->name('print-delivery');
            
            // YENİ EKLENEN ROTA BURADA (DOĞRU YERDE)
            Route::get('/print-lab-receipt/{offer_id}', 'printLabReceipt')->name('print-lab-receipt');
            
            // YENİ EKLENEN MANUEL DURUM DEĞİŞTİRME ROTASI (Raporlama ve Analiz İçin)
            Route::post('/{id}/update-status', 'updateStatus')->name('update-status');
        });
        // --- BARKOD KONTROL MASASI (ARAMA MOTORU) ---
Route::prefix('barcode-tracker')->name('barcode-tracker.')->group(function() {
    Route::get('/', [\App\Http\Controllers\Admin\BarcodeTrackingController::class, 'index'])->name('index');
    Route::get('/search', [\App\Http\Controllers\Admin\BarcodeTrackingController::class, 'search'])->name('search');
});

        // --- DİĞER NUMUNE İŞLEMLERİ (YANLIŞLIKLA SİLİNEN KISIM) ---
        Route::controller(SampleManagementController::class)->prefix('sample-management')->name('sample-management.')->group(function() {
            Route::get('/', 'index')->name('index');
            Route::get('/history-samples/{offer_id}', 'getHistorySamples')->name('history-samples');

            // Teklif bazlı numune kabul dashboard'u (Offer modeline view yetkisi gerekir).
            Route::get('/offers/{offer}/dashboard', 'offerDashboard')
                ->middleware('can:view,offer')
                ->name('offer-dashboard');

            Route::post('/find-barcode', 'findByBarcode')->name('find');
            Route::post('/accept', 'accept')->name('accept');
            Route::post('/update', 'update')->name('update');
            Route::get('/get-by-offer', 'getSamplesByOffer')->name('get-by-offer');
            Route::post('/accept-multiple', 'acceptMultiple')->name('accept-multiple');
            Route::post('/find-offer-by-barcode', 'findOfferByBarcode')->name('find-offer-by-barcode');
            Route::get('/get-details/{id}', 'getSampleDetails')->name('get-details');
            
            // YENİ EKLENEN ROTALAR (DÜZENLEME VE GERİ ALMA)
            Route::post('/update-accepted-details/{id}', 'updateAcceptedDetails')->name('update-accepted-details');
            Route::post('/revert-acceptance/{id}', 'revertAcceptance')->name('revert-acceptance');
            
            Route::get('/print-delivery/{offer_no}', 'printDeliveryForm')->name('print-delivery');
            
        });

        Route::prefix('sample-transfers')->name('sample-transfers.')->group(function() {
            Route::get('/', [SampleTransferController::class, 'index'])->name('index');
            Route::post('/store', [SampleTransferController::class, 'store'])->name('store');
            Route::post('/start/{id}', [SampleTransferController::class, 'startTransfer'])->name('start');
            Route::post('/complete/{id}', [SampleTransferController::class, 'completeTransfer'])->name('complete');
        });

        Route::prefix('sample-preparations')->name('sample-preparations.')->group(function() {
    Route::get('/', [SamplePreparationController::class, 'index'])->name('index');
    Route::post('/store', [SamplePreparationController::class, 'store'])->name('store');
    Route::post('/start/{id}', [SamplePreparationController::class, 'start'])->name('start');
    Route::post('/complete/{id}', [SamplePreparationController::class, 'complete'])->name('complete');
    Route::get('/get-accepted-samples', [SamplePreparationController::class, 'getAcceptedSamples'])->name('get-accepted-samples');
    Route::post('/store-multiple', [SamplePreparationController::class, 'storeMultiple'])->name('store-multiple');

    Route::delete('filtre-stok/sil/{id}', [App\Http\Controllers\Admin\SamplePreparationController::class, 'deleteFilterStock']);
    // DÜZELTİLEN TEKİL GERİ ALMA ROTASI (Prefix ve Name düzeltildi)
    Route::delete('/revert/{id}', [\App\Http\Controllers\Admin\SamplePreparationController::class, 'revertPreparation'])->name('revert');

    // YENİ EKLENEN TOPLU GERİ ALMA ROTASI (Tümünü geri al butonu için)
    Route::post('/revert-all/{offerId}', [\App\Http\Controllers\Admin\SamplePreparationController::class, 'revertAllPreparations'])->name('revert-all');

    // YENİ: Toplu İşlem Modalı için Teklifin Numunelerini Getiren Rota
    Route::get('/get-offer-samples-for-prep/{offerId}', [\App\Http\Controllers\Admin\SamplePreparationController::class, 'getOfferSamplesForPrep'])->name('get-offer-samples');
    
    // YENİ: Toplu Ön İşlem ve Stok Düşme Rotası
    Route::post('/bulk-complete', [\App\Http\Controllers\Admin\SamplePreparationController::class, 'bulkComplete'])->name('bulk-complete');
    
    // YENİ EKLENEN ROTA: Tamamlanan işlemlerin detayını getirmek için
    Route::get('/get-completed-offer-preps/{offerId}', [\App\Http\Controllers\Admin\SamplePreparationController::class, 'getCompletedOfferPreps'])->name('get-completed-offer-preps');
    
    // YENİ EKLENEN ROTALAR (Grup prefix'i ve isimlendirmesine uyumlu hale getirildi)
    Route::get('/get-pending-receipt', [SamplePreparationController::class, 'getPendingReceiptSamples'])->name('get-pending-receipt');
    Route::post('/receive-samples', [SamplePreparationController::class, 'receiveSamples'])->name('receive-samples');
    Route::get('/date-correction-offers', [SamplePreparationController::class, 'getDateCorrectionOffers'])->name('date-correction-offers');
    Route::get('/date-correction-data', [SamplePreparationController::class, 'getDateCorrectionData'])->name('date-correction-data');
    Route::post('/date-correction', [SamplePreparationController::class, 'updateDateCorrection'])->name('date-correction');
    Route::post('/date-correction-bulk', [SamplePreparationController::class, 'bulkUpdateDateCorrection'])->name('date-correction-bulk');

    // SAHA EKİPMAN HAZIRLIK (İLK TARTIM) ROTALARI
Route::get('saha-ekipman-hazirlik', [App\Http\Controllers\Admin\SamplePreparationController::class, 'fieldEquipmentIndex'])->name('field-equipment');
Route::get('saha-ekipman-hazirlik/rapor/teklif-ara', [App\Http\Controllers\Admin\SamplePreparationController::class, 'fieldEquipmentReportOfferSuggestions'])->name('field-equipment.report.offer-suggestions');
Route::get('saha-ekipman-hazirlik/rapor', [App\Http\Controllers\Admin\SamplePreparationController::class, 'fieldEquipmentReport'])->name('field-equipment.report');
Route::get('saha-ekipman-hazirlik/detay/{offer_id}', [App\Http\Controllers\Admin\SamplePreparationController::class, 'fieldEquipmentDetails'])->name('field-equipment.details');
Route::get('saha-ekipman-hazirlik/barkod/{offer_id}', [App\Http\Controllers\Admin\SamplePreparationController::class, 'fieldEquipmentBarcode'])->name('field-equipment.barcode');
Route::get('filtre-stok/arama-penceresi', [App\Http\Controllers\Admin\SamplePreparationController::class, 'filterSearchPopup'])->name('filter-stock.search-popup');
Route::post('saha-ekipman-hazirlik/kaydet', [App\Http\Controllers\Admin\SamplePreparationController::class, 'saveFieldEquipment'])->name('field-equipment.save');

// FİLTRE STOK DEPOSU
Route::get('filtre-stok', [App\Http\Controllers\Admin\SamplePreparationController::class, 'filterStockIndex'])->name('filter-stock');
Route::post('filtre-stok/kaydet', [App\Http\Controllers\Admin\SamplePreparationController::class, 'saveFilterStock'])->name('filter-stock.save');
Route::get('filtre-stok/eski-filtre-ara', [App\Http\Controllers\Admin\SamplePreparationController::class, 'searchReusableFilterNumbers'])->name('filter-stock.reusable-search');
Route::get('filtre-stok/get-available', [App\Http\Controllers\Admin\SamplePreparationController::class, 'getAvailableFilters'])->name('filter-stock.get-available'); // 2. aşamada kullanacağız
Route::get('filtre-stok/detay/{id}', [App\Http\Controllers\Admin\SamplePreparationController::class, 'getFilterStock'])->name('filter-stock.get');
Route::post('filtre-stok/guncelle/{id}', [App\Http\Controllers\Admin\SamplePreparationController::class, 'updateFilterStock'])->name('filter-stock.update');
Route::delete('filtre-stok/sil-grup', [App\Http\Controllers\Admin\SamplePreparationController::class, 'deleteFilterStockGroup']);
});

        // --- TEST VE ANALİZ YÖNETİMİ ---
    Route::controller(TestManagementController::class)->prefix('test-management')->name('test-management.')->group(function() {
        Route::get('/', 'index')->name('index');
        Route::get('/get-offer-details/{offerId}', 'getOfferDetails')->name('get-offer-details');
        Route::get('/offers/{offerId}/settling-dust-excel', 'downloadSettlingDustExcel')->name('settling-dust-excel');
        Route::post('/save-bulk-results/{offerId}', 'saveBulkResults')->name('save-bulk-results'); 
        Route::post('/complete-offer-analysis/{offerId}', 'completeOfferAnalysis')->name('complete-offer-analysis');
        Route::post('/upload-offer-raw-data/{offerId}', 'uploadOfferRawData')->name('upload-offer-raw-data');
        
        // EKSİK OLAN SİLME ROTASI BURAYA GELDİ:
        Route::delete('/delete-offer-raw-data/{offerId}', 'deleteOfferRawData')->name('delete-raw-data');

        // ALT PARAMETRE YÖNETİM ROTALARI
        Route::get('/sub-parameters/{id}/list', 'getSubParameters')->name('sub-parameters.get'); 
        Route::post('/sub-parameters/store', 'storeSubParameter')->name('sub-parameters.store'); 
        Route::delete('/sub-parameters/delete/{id}', 'destroySubParameter')->name('sub-parameters.destroy');
        Route::put('/sub-parameters/{id}', 'updateSubParameter')->name('sub-parameters.update');
    });
    
        Route::controller(AnalysisParameterController::class)->prefix('analysis-parameters')->name('analysis-parameters.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/store', 'store')->name('store');
            Route::post('/update', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
            Route::post('/store-unit', 'storeUnit')->name('store-unit'); 
        });

        // --- METOTLAR ---
        Route::get('methods/report', [MethodManagementController::class, 'report'])->name('methods.report');
        Route::post('methods/bulk-store', [MethodManagementController::class, 'bulkStore'])->name('methods.bulk-store');
        Route::resource('methods', MethodManagementController::class);
        Route::post('methods/{id}/revise', [MethodManagementController::class, 'revise'])->name('methods.revise');
        Route::post('methods/{id}/approve', [MethodManagementController::class, 'approve'])->name('methods.approve');

        // --- İMHA, DEPO VE CİHAZ YÖNETİMİ ---
        Route::prefix('sample-disposals')->name('sample-disposals.')->group(function() {
            Route::get('/', [SampleDisposalController::class, 'index'])->name('index');
            Route::post('/store', [SampleDisposalController::class, 'store'])->name('store');
            Route::post('/approve/{id}', [SampleDisposalController::class, 'approve'])->name('approve');
            Route::post('/complete/{id}', [SampleDisposalController::class, 'complete'])->name('complete');
            Route::get('/print/{id}', [SampleDisposalController::class, 'printForm'])->name('print');
        });

        Route::resource('storage-locations', StorageLocationController::class)->only(['index', 'store', 'destroy']);
        
        // --- ÖLÇÜM PLANLAMA ---
        Route::controller(MeasurementPlanController::class)->prefix('planning')->name('planning.')->group(function() {
            Route::get('/', 'index')->name('index'); 
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/device-status', 'deviceStatus')->name('device-status');
            Route::get('/{plan}', 'show')->name('show');
            Route::get('/{plan}', 'show')->name('show'); 
            Route::get('/{plan}/edit', 'edit')->name('edit');
            Route::put('/{plan}', 'update')->name('update');
            Route::delete('/{plan}', 'destroy')->name('destroy'); 
            Route::get('/get-offer-details/{id}', 'getOfferDetails')->name('get-offer-details'); 
        });

       // --- RAPORLAMA ---
Route::controller(ReportController::class)->prefix('reporting')->name('reporting.')->group(function() {
    Route::get('/', 'index')->name('index');
    
    // YENİ: Toplu Taslak Önizleme (Wildcard /{id} rotalarından önce yazılmalı)
    Route::post('/bulk-preview-draft', 'bulkPreviewDraft')->name('bulk-preview-draft');
    
    // YENİ: Tekli Taslak Önizleme
    Route::get('/preview-draft/{sampleId}', 'previewDraft')->name('preview-draft');
    
    // YENİ: Analize Geri Gönderme Rotası
    Route::post('/return-to-analysis/{offerId}', 'returnToAnalysis')->name('return-to-analysis');

    // YENİ: Raporlamayı Tamamla (Kapatma) Rotası
    Route::post('/complete-offer/{offerId}', 'completeReporting')->name('complete-offer');
    
    // YENİ: VOC Tablosu Veritabanı Kayıt/Sıfırlama Rotası
    Route::post('/save-voc-data/{sampleId}', 'saveVocData')->name('save-voc');

    // =========================================================================
    // YENİ EKLENEN: Saha Verileri (SV) Veritabanı Kayıt Rotası
    // =========================================================================
    Route::post('/save-field-data/{sampleId}', 'saveFieldData')->name('save-field-data');
    
    // MEVCUT ROTALAR (Wildcard içerenler en altta kalmalı)
    Route::get('/{id}', 'show')->name('show');
    Route::get('/generate/{id}', [ReportGenerationController::class, 'create'])->name('create');
    Route::post('/generate/{id}', [ReportGenerationController::class, 'store'])->name('store');
    Route::get('/download/{id}', 'download')->name('download');
});

        // ==================================================
        //  MALZEME, STOK VE ENVANTER
        // ==================================================
        
        // 1. ÖZEL MALZEME ROTALARI (Kesinlikle resource'dan önce!)
        Route::get('/materials/chemical-report', [\App\Http\Controllers\Admin\MaterialController::class, 'chemicalReport'])->name('materials.chemicalReport');
        Route::get('/materials-movements', [\App\Http\Controllers\Admin\MaterialController::class, 'stockMovements'])->name('materials.movements');
        Route::patch('/materials/{id}/toggle', [\App\Http\Controllers\Admin\MaterialController::class, 'toggleStatus'])->name('materials.toggle');
        Route::get('materials/search', [\App\Http\Controllers\Admin\MaterialController::class, 'search'])->name('materials.search');
        
        // 2. RESOURCE ROTASI (Artık yukarıda değil, ait olduğu yerde)
        Route::resource('materials', MaterialController::class);

        // 3. ENVANTER İŞLEMLERİ (GİRİŞ/ÇIKIŞ)
        Route::prefix('inventory')->name('inventory.')->group(function() {
            Route::get('/create/{material_id}', [InventoryController::class, 'create'])->name('create');
            Route::post('/store', [InventoryController::class, 'store'])->name('store');
            Route::get('/decrement/{material_id}', [InventoryController::class, 'createDecrement'])->name('decrement');
            Route::post('/decrement', [InventoryController::class, 'storeDecrement'])->name('store-decrement');
        });

        // 4. STOK SAYIM VE EŞİTLEME (TOPLU SAYIM)
        Route::controller(\App\Http\Controllers\Admin\InventoryCountController::class)
            ->prefix('inventory-count')
            ->name('inventory-count.')
            ->group(function() {
                Route::get('/', 'index')->name('index');
                Route::post('/sync', 'sync')->name('sync');
            });

        // ==================================================
        // ANALİZCİLER İÇİN ALT PARAMETRE YÖNETİM ROTALARI
      
        // ==================================================
        Route::controller(\App\Http\Controllers\Admin\ScopeParameterController::class)
            ->prefix('sub-parameters')
            ->name('sub-parameters.')
            ->group(function () {
                Route::get('/search-ajax', 'searchParametersAjax')->name('search-ajax'); 
                Route::get('/{id}/list', 'getSubParameters')->name('get'); 
                Route::post('/store', 'storeSubParameter')->name('store'); 
                Route::delete('/delete/{id}', 'destroySubParameter')->name('destroy'); 
            });


        // --- SADECE SÜPER ADMİNLER ---
        Route::middleware(['role:admin'])->group(function () {
            
            Route::get('/toggle-view', function () {
                if (session()->has('view_as_user')) {
                    session()->forget('view_as_user');
                } else {
                    session(['view_as_user' => true]);
                }
                return back();
            })->name('toggle-view');

            // web.php içerisinde rol yönetim grubun SADECE bunlar kalsın:
Route::prefix('roles')->name('roles.')->group(function() {
    Route::get('/', [RoleController::class, 'index'])->name('index');
    Route::post('/', [RoleController::class, 'store'])->name('store');
    Route::put('/{role}', [RoleController::class, 'update'])->name('update');
    Route::delete('/{role}', [RoleController::class, 'destroy'])->name('destroy');
});

// KULLANICI ROLLERİ İÇİN OLANLARI BURAYA (roles grubunun dışına) EKLE:
Route::prefix('users')->name('users.')->group(function() {
    Route::get('/{user}/roles', [\App\Http\Controllers\Admin\UserController::class, 'getUserRoles'])->name('get-roles');
    Route::post('/{user}/roles', [\App\Http\Controllers\Admin\UserController::class, 'updateRoles'])->name('update-roles');
});

            // --- YEDEKLEME MODÜLÜ ---
            Route::prefix('backups')->name('backups.')->group(function () {
                Route::get('/', [BackupController::class, 'index'])->name('index');
                Route::post('/create', [BackupController::class, 'create'])->name('create');
                Route::get('/download/{file_name}', [BackupController::class, 'download'])->name('download');
                Route::delete('/delete/{file_name}', [BackupController::class, 'destroy'])->name('destroy');
                Route::get('/logs', [BackupController::class, 'getLogs'])->name('logs');
            });

            // ==================================================
            //  GİZLİ KASA (MASTER PASSWORD) VE YEDEKLEME MODÜLÜ
            // ==================================================
            
            // Şifre Sorma Ekranı Rotaları
            Route::get('/kasa-sifresi', [\App\Http\Controllers\Admin\MasterAuthController::class, 'show'])->name('master.login');
            Route::post('/kasa-sifresi', [\App\Http\Controllers\Admin\MasterAuthController::class, 'verify'])->name('master.verify');

            // --- KORUNAN BÖLGE (SADECE ŞİFREYİ BİLENLER GİREBİLİR) ---
            Route::middleware([\App\Http\Middleware\MasterPasswordMiddleware::class])
                ->prefix('backups')
                ->name('backups.')
                ->group(function () {
                    Route::get('/', [BackupController::class, 'index'])->name('index');
                    Route::post('/create', [BackupController::class, 'create'])->name('create');
                    Route::get('/download/{file_name}', [BackupController::class, 'download'])->name('download');
                    Route::delete('/delete/{file_name}', [BackupController::class, 'destroy'])->name('destroy');
                    Route::get('/logs', [BackupController::class, 'getLogs'])->name('logs');
                });

            Route::resource('users', UserController::class);
            Route::patch('/users/{user}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');
            Route::get('/users/{user}/quick-view', [UserController::class, 'quickView'])->name('users.quick-view');
            Route::get('/logs', [UserLogController::class, 'index'])->name('logs.index');
            
            Route::resource('scope-types', ScopeTypeController::class);
            Route::post('scope-types/bulk-update', [ScopeTypeController::class, 'bulkUpdate'])->name('scope-types.bulkUpdate');
            

            Route::controller(ScopeParameterController::class)->prefix('scope-parameters')->name('scope-parameters.')->group(function () {
    Route::get('/report/all', 'generateFullReport')->name('report.all');
    Route::get('/', 'index')->name('index'); 
    Route::get('/get-data/{typeId}', 'getData')->name('get-data');
    Route::post('/bulk-update', 'bulkUpdate')->name('bulkUpdate');
    Route::post('/tables/detach-parameters', 'detachParameters')->name('tables.detach-parameters');
    Route::post('/tables/bulk-update', 'bulkUpdateTables')->name('tables.bulkUpdate');
    Route::post('/tables/sync-parameters', 'syncParameters')->name('tables.sync-parameters');
    Route::delete('/destroy-parameter/{id}', 'destroyParameter')->name('destroy-parameter');
    Route::delete('/destroy-table/{id}', 'destroyTable')->name('destroy-table');

    
});

            // 1. Önce özel (manual) rotayı tanımla
            Route::get('offer-templates/download-test/{id}', [OfferTemplateController::class, 'downloadExample'])
                  ->name('offer-templates.download-test'); 

            // 2. Sonra resource rotasını tanımla
            Route::resource('offer-templates', OfferTemplateController::class);

            // Ham şablonu indirmek için yeni rota
            Route::get('offer-templates/{id}/download-raw', [OfferTemplateController::class, 'downloadRaw'])
                  ->name('offer-templates.download-raw');

            Route::post('offer-templates/upload-asset', [OfferTemplateController::class, 'uploadAsset'])->name('offer-templates.upload-asset');
            Route::get('offer-templates/{offer_template}/show', [OfferTemplateController::class, 'show'])->name('offer-templates.show');
            Route::controller(DefinitionController::class)->prefix('definitions')->name('definitions.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/bulk-update', 'bulkUpdate')->name('bulkUpdate');
            });

            Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
            Route::post('/permissions', [PermissionController::class, 'store'])->name('permissions.store');

            // İMPORT ROTALARINI BURAYA ALDIK
            Route::prefix('ayarlar')->name('settings.')->group(function () {
                Route::get('/import', [\App\Http\Controllers\Admin\ImportController::class, 'index'])
                    ->name('import.index'); 
                    
                Route::post('/import/customers', [\App\Http\Controllers\Admin\ImportController::class, 'importCustomers'])
                    ->name('import.customers'); 

                Route::post('/import/chemicals', [\App\Http\Controllers\Admin\ImportController::class, 'importChemicals'])
                    ->name('import.chemicals');
            });

            
        });
    });
});






require __DIR__.'/auth.php';
