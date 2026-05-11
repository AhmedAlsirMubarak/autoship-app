<?php

use App\Http\Controllers\{
    AuthController,
    DashboardController, VehicleController, ConditionReportController,
    ContainerController, BuyerController, PartController,
    SelectionController, LoadingListController, AnnouncementController, MessageController,
    ExportController,
};
use App\Http\Controllers\Website\WebsiteController;
use App\Http\Controllers\Admin\CMS\CmsPageController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Portal\BuyerPortalController;
use Illuminate\Support\Facades\Route;

// ── Auth ───────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ── Public Website ─────────────────────────────────────────────
Route::name('website.')->group(function () {
    Route::get('/',         [WebsiteController::class, 'home'])->name('home');
    Route::get('/about',    [WebsiteController::class, 'about'])->name('about');
    Route::get('/services', [WebsiteController::class, 'services'])->name('services');
    Route::get('/gallery',  [WebsiteController::class, 'gallery'])->name('gallery');
    Route::get('/contact',  [WebsiteController::class, 'contact'])->name('contact');
    Route::post('/contact', [WebsiteController::class, 'submitContact'])->name('contact.submit');
    Route::get('/request',  [WebsiteController::class, 'request'])->name('request');
    Route::post('/request', [WebsiteController::class, 'submitRequest'])->name('request.submit');
});

// ── Authenticated Portal ───────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/app/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Exports ────────────────────────────────────────────────
    Route::get('vehicles/export',      [ExportController::class, 'vehicles'])->name('export.vehicles');
    Route::get('parts/export',         [ExportController::class, 'parts'])->name('export.parts');
    Route::get('buyers/export',        [ExportController::class, 'buyers'])->name('export.buyers');
    Route::get('selections/export',    [ExportController::class, 'selections'])->name('export.selections');
    Route::get('loading-lists/export', [ExportController::class, 'loadingLists'])->name('export.loading-lists');
    Route::get('containers/export',    [ExportController::class, 'containers'])->name('export.containers');

    Route::resource('vehicles', VehicleController::class);
    Route::post('vehicles/{vehicle}/status',              [VehicleController::class, 'updateStatus'])->name('vehicles.status');
    Route::patch('vehicles/{vehicle}/set-status',         [VehicleController::class, 'setStatus'])->name('vehicles.set-status');
    Route::get('vehicles/{vehicle}/images',               [VehicleController::class, 'imagesPage'])->name('vehicles.images');
    Route::post('vehicles/{vehicle}/images',              [VehicleController::class, 'uploadImages'])->name('vehicles.images.upload');
    Route::delete('vehicles/{vehicle}/images/{image}',    [VehicleController::class, 'destroyImage'])->name('vehicles.images.destroy');
    Route::patch('vehicles/{vehicle}/images/{image}/caption', [VehicleController::class, 'updateImageCaption'])->name('vehicles.images.caption');
    Route::get('vehicles/{vehicle}/label',                [VehicleController::class, 'label'])->name('vehicles.label');
    Route::post('vehicles/{vehicle}/documents',           [VehicleController::class, 'uploadDocument'])->name('vehicles.documents.upload');
    Route::delete('vehicles/{vehicle}/documents/{document}', [VehicleController::class, 'destroyDocument'])->name('vehicles.documents.destroy');
    Route::get('vehicles/{vehicle}/condition-report',     [VehicleController::class, 'conditionReportForm'])->name('vehicles.condition-report');
    Route::post('vehicles/{vehicle}/condition-report',    [ConditionReportController::class, 'store'])->name('vehicles.condition-report.store');
    Route::get('vehicles/{vehicle}/delivery-receipt',     [VehicleController::class, 'deliveryReceipt'])->name('vehicles.delivery-receipt');

    Route::resource('containers', ContainerController::class);
    Route::patch('containers/{container}/status', [ContainerController::class, 'updateStatus'])->name('containers.status');
    Route::post('containers/{container}/vehicles',             [ContainerController::class, 'addVehicle'])->name('containers.vehicles.add');
    Route::delete('containers/{container}/vehicles/{vehicle}', [ContainerController::class, 'removeVehicle'])->name('containers.vehicles.remove');
    Route::post('containers/{container}/images',               [ContainerController::class, 'uploadImages'])->name('containers.images.upload');
    Route::delete('containers/{container}/images/{image}',     [ContainerController::class, 'destroyImage'])->name('containers.images.destroy');
    Route::post('containers/{container}/documents',                        [ContainerController::class, 'uploadDocument'])->name('containers.documents.upload');
    Route::delete('containers/{container}/documents/{document}',           [ContainerController::class, 'destroyDocument'])->name('containers.documents.destroy');

    Route::resource('parts',          PartController::class);
    Route::post('parts/{part}/images',              [PartController::class, 'uploadImages'])->name('parts.images.upload');
    Route::delete('parts/{part}/images/{image}',    [PartController::class, 'destroyImage'])->name('parts.images.destroy');
    Route::resource('buyers',         BuyerController::class);
    Route::post('buyers/{buyer}/link-user', [BuyerController::class, 'linkUser'])->name('buyers.link-user');
    Route::resource('selections',     SelectionController::class);
    Route::post('selections/{selection}/approve', [SelectionController::class, 'approve'])->name('selections.approve');
    Route::resource('loading-lists',  LoadingListController::class);
    Route::resource('announcements',  AnnouncementController::class);
    Route::resource('messages',       MessageController::class)->except(['edit','update']);
    Route::post('messages/{message}/read', [MessageController::class, 'markRead'])->name('messages.read');

    // ── Buyer Portal ───────────────────────────────────────────
    Route::middleware('role:buyer')->prefix('portal')->name('portal.')->group(function () {
        Route::get('/',                              [BuyerPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/vehicles',                      [BuyerPortalController::class, 'vehicles'])->name('vehicles');
        Route::get('/vehicles/{vehicle}',            [BuyerPortalController::class, 'vehicleShow'])->name('vehicles.show');
        Route::get('/containers/{container}',        [BuyerPortalController::class, 'containerShow'])->name('containers.show');
        Route::get('/documents',                     [BuyerPortalController::class, 'documents'])->name('documents');
        Route::get('/messages',                      [BuyerPortalController::class, 'messages'])->name('messages');
        Route::post('/messages',                     [BuyerPortalController::class, 'sendMessage'])->name('messages.send');
    });

    // ── Admin: Users ────────────────────────────────────────────
    Route::middleware('role:admin')->prefix('admin/users')->name('admin.users.')->group(function () {
        Route::get('/',                        [UserController::class, 'index'])->name('index');
        Route::get('/create',                  [UserController::class, 'create'])->name('create');
        Route::post('/',                       [UserController::class, 'store'])->name('store');
        Route::get('/{user}/edit',             [UserController::class, 'edit'])->name('edit');
        Route::patch('/{user}',                [UserController::class, 'update'])->name('update');
        Route::patch('/{user}/toggle',         [UserController::class, 'toggleActive'])->name('toggle');
        Route::delete('/{user}',               [UserController::class, 'destroy'])->name('destroy');
    });

    // ── Admin CMS ───────────────────────────────────────────────
    Route::middleware('role:admin')->prefix('admin/cms')->name('admin.cms.')->group(function () {
        Route::get('/',                           [CmsPageController::class, 'dashboard'])->name('dashboard');
        Route::get('/pages/{slug}',               [CmsPageController::class, 'editPage'])->name('pages.edit');
        Route::patch('/pages/{slug}',             [CmsPageController::class, 'updatePage'])->name('pages.update');
        Route::patch('/sections/{section}',       [CmsPageController::class, 'updateSection'])->name('sections.update');
        Route::delete('/sections/{section}/image',[CmsPageController::class, 'destroySectionImage'])->name('sections.image.destroy');
        Route::delete('/sections/{section}',       [CmsPageController::class, 'destroySection'])->name('sections.destroy');
        Route::get('/settings',                   [CmsPageController::class, 'settings'])->name('settings');
        Route::patch('/settings',                 [CmsPageController::class, 'updateSettings'])->name('settings.update');
        Route::get('/gallery',                    [CmsPageController::class, 'gallery'])->name('gallery');
        Route::post('/gallery/upload',            [CmsPageController::class, 'uploadGalleryImages'])->name('gallery.upload');
        Route::patch('/gallery/{image}',          [CmsPageController::class, 'updateGalleryImage'])->name('gallery.update');
        Route::delete('/gallery/{image}',         [CmsPageController::class, 'deleteGalleryImage'])->name('gallery.delete');
        Route::get('/testimonials',               [CmsPageController::class, 'testimonials'])->name('testimonials');
        Route::post('/testimonials',              [CmsPageController::class, 'storeTestimonial'])->name('testimonials.store');
        Route::patch('/testimonials/{t}',         [CmsPageController::class, 'updateTestimonial'])->name('testimonials.update');
        Route::delete('/testimonials/{t}',        [CmsPageController::class, 'deleteTestimonial'])->name('testimonials.delete');
        Route::get('/contacts',                   [CmsPageController::class, 'contacts'])->name('contacts');
        Route::patch('/contacts/{contact}',       [CmsPageController::class, 'updateContactStatus'])->name('contacts.update');
        Route::get('/quote-requests',             [CmsPageController::class, 'quoteRequests'])->name('quote-requests');
        Route::patch('/quote-requests/{quote}',   [CmsPageController::class, 'updateQuoteStatus'])->name('quote-requests.update');
    });
});
