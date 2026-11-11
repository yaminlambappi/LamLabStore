<?php

use App\Http\Controllers\AdminConsole\MenuController;
use App\Http\Controllers\AdminConsole\PermissionController;
use App\Http\Controllers\AdminConsole\UserRoleController;
use App\Http\Controllers\Commerce;
use App\Http\Controllers\Content;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Storefront;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Webhooks\GumroadWebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin panel (/admin)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware(['auth', 'noindex'])->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role_permission_check')->group(function () {
        Route::resource('users', UserController::class);
        Route::post('users/update-status/{id}', [UserController::class, 'updateStatus'])->name('users.update-status');
        Route::get('users/{user}/password-reset', [UserController::class, 'passwordReset'])->name('users.password-reset');
        Route::post('users-bulk-upload', [UserController::class, 'bulkUpload'])->name('users.bulk-upload');

        // Catalog
        Route::resource('products', Commerce\ProductController::class);
        Route::post('products/{product}/duplicate', [Commerce\ProductController::class, 'duplicate'])->name('products.duplicate');
        Route::post('products/{product}/archive', [Commerce\ProductController::class, 'archive'])->name('products.archive');
        Route::post('products/{product}/images', [Commerce\ProductImageController::class, 'store'])->name('product-images.store');
        Route::delete('products/{product}/images/{media}', [Commerce\ProductImageController::class, 'destroy'])->name('product-images.destroy');
        Route::post('products/{product}/images/order', [Commerce\ProductImageController::class, 'reorder'])->name('product-images.reorder');
        Route::post('products/{product}/assets', [Commerce\ProductAssetController::class, 'store'])->name('product-assets.store');
        Route::put('products/{product}/assets/{asset}', [Commerce\ProductAssetController::class, 'update'])->name('product-assets.update');
        Route::delete('products/{product}/assets/{asset}', [Commerce\ProductAssetController::class, 'destroy'])->name('product-assets.destroy');
        Route::get('products/{product}/assets/{asset}/download', [Commerce\ProductAssetController::class, 'download'])->name('product-assets.download');
        Route::post('products/{product}/versions', [Commerce\ProductVersionController::class, 'store'])->name('product-versions.store');
        Route::put('products/{product}/versions/{version}', [Commerce\ProductVersionController::class, 'update'])->name('product-versions.update');
        Route::delete('products/{product}/versions/{version}', [Commerce\ProductVersionController::class, 'destroy'])->name('product-versions.destroy');
        Route::post('products/{product}/versions/{version}/notify', [Commerce\ProductVersionController::class, 'notify'])->name('product-versions.notify');
        Route::resource('categories', Commerce\CategoryController::class)->except('show');
        Route::resource('tags', Commerce\TagController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('bundles', Commerce\BundleController::class)->except('show');
        Route::resource('collections', Commerce\CollectionController::class)->except('show');

        // Sales
        Route::get('orders/export', [Commerce\OrderController::class, 'export'])->name('orders.export');
        Route::resource('orders', Commerce\OrderController::class)->only(['index', 'show']);
        Route::post('orders/{order}/resend-confirmation', [Commerce\OrderController::class, 'resendConfirmation'])->name('orders.resend-confirmation');
        Route::post('orders/{order}/access', [Commerce\OrderController::class, 'toggleAccess'])->name('orders.toggle-access');
        Route::put('orders/{order}/items/{item}', [Commerce\OrderController::class, 'linkItem'])->name('orders.link-item');
        Route::resource('customers', Commerce\CustomerController::class)->only(['index', 'show', 'update']);
        Route::post('customers/{customer}/login-link', [Commerce\CustomerController::class, 'sendLoginLink'])->name('customers.login-link');
        Route::post('customers/{customer}/notes', [Commerce\CustomerNoteController::class, 'store'])->name('customer-notes.store');
        Route::delete('customers/{customer}/notes/{note}', [Commerce\CustomerNoteController::class, 'destroy'])->name('customer-notes.destroy');
        Route::resource('discounts', Commerce\DiscountController::class)->except('show');
        Route::resource('webhook-events', Commerce\WebhookEventController::class)->only(['index', 'show']);
        Route::post('webhook-events/{webhook_event}/retry', [Commerce\WebhookEventController::class, 'retry'])->name('webhook-events.retry');
        Route::get('gumroad', [Commerce\GumroadController::class, 'index'])->name('gumroad.index');
        Route::put('gumroad/mapping', [Commerce\GumroadController::class, 'updateMapping'])->name('gumroad.mapping');
        Route::post('gumroad/test', [Commerce\GumroadController::class, 'test'])->name('gumroad.test');

        // Content & engagement
        Route::resource('pages', Content\PageController::class)->except('show');
        Route::resource('faqs', Content\FaqController::class)->except('show');
        Route::resource('posts', Content\PostController::class)->except('show');
        Route::resource('testimonials', Content\TestimonialController::class)->except('show');
        Route::resource('enquiries', Content\EnquiryController::class)->only(['index', 'show', 'update']);
        Route::post('enquiries/{enquiry}/reply', [Content\EnquiryController::class, 'reply'])->name('enquiries.reply');
        Route::get('newsletter-subscribers/export', [Content\NewsletterSubscriberController::class, 'export'])->name('newsletter-subscribers.export');
        Route::resource('newsletter-subscribers', Content\NewsletterSubscriberController::class)->only(['index', 'destroy']);
        Route::get('settings', [Content\StoreSettingsController::class, 'edit'])->name('settings.edit');
        Route::put('settings/{group}', [Content\StoreSettingsController::class, 'update'])->name('settings.update');

        Route::prefix('console')
            ->middleware(['admin_console_access'])
            ->group(function () {
                Route::resource('menus', MenuController::class)->only(['index', 'store', 'update', 'destroy']);
                Route::delete('permissions/{permission}/destroy-not-exists', [PermissionController::class, 'destroy_not_exists'])->name('permissions.destroy-not-exists');
                Route::resource('permissions', PermissionController::class)->only(['index', 'store', 'update', 'destroy']);
                Route::get('sync-permissions', [PermissionController::class, 'syncPermissions'])->name('permissions.sync');
                Route::get('sync-controller-permissions/{permission}', [PermissionController::class, 'sync_controller_permissions'])->name('permissions.sync-controller-permissions');
                Route::resource('user-roles', UserRoleController::class)->only(['index', 'store', 'update', 'destroy']);
                Route::get('user-roles/{user_role}/config', [UserRoleController::class, 'config'])->name('user-roles.config');
                Route::put('user-roles/{user_role}/update-menus', [UserRoleController::class, 'updateMenus'])->name('user-roles.update-menus');
                Route::put('user-roles/{user_role}/update-permissions', [UserRoleController::class, 'updatePermissions'])->name('user-roles.update-permissions');
                Route::get('system-info', [UserRoleController::class, 'system_info'])->name('system-info');
            });
    });
});

// Admin URLs from before the storefront existed.
Route::redirect('dashboard', '/admin/dashboard', 301);
Route::get('users/{path?}', fn (?string $path = null) => redirect('/admin/users' . ($path ? "/{$path}" : ''), 301))->where('path', '.*');
Route::get('admin-console/{path?}', fn (?string $path = null) => redirect('/admin/console' . ($path ? "/{$path}" : ''), 301))->where('path', '.*');

/*
|--------------------------------------------------------------------------
| Webhooks
|--------------------------------------------------------------------------
*/

Route::post('webhooks/gumroad/{token}', GumroadWebhookController::class)
    ->middleware('throttle:webhooks')
    ->name('webhooks.gumroad');

/*
|--------------------------------------------------------------------------
| Storefront
|--------------------------------------------------------------------------
*/

Route::name('storefront.')->group(function () {
    Route::get('/', [Storefront\HomeController::class, 'index'])->name('home');

    Route::get('products', [Storefront\ProductController::class, 'index'])->name('products.index');
    Route::get('products/{slug}', [Storefront\ProductController::class, 'show'])->name('products.show');
    Route::get('categories/{slug}', [Storefront\CategoryController::class, 'show'])->name('categories.show');
    Route::get('tags/{slug}', [Storefront\TagController::class, 'show'])->name('tags.show');
    Route::get('collections/{slug}', [Storefront\CollectionController::class, 'show'])->name('collections.show');
    Route::get('bundles', [Storefront\BundleController::class, 'index'])->name('bundles.index');
    Route::get('bundles/{slug}', [Storefront\BundleController::class, 'show'])->name('bundles.show');

    Route::middleware(['throttle:checkout', 'noindex'])->group(function () {
        Route::get('checkout/products/{slug}', [Storefront\CheckoutController::class, 'product'])->name('checkout.product');
        Route::get('checkout/bundles/{slug}', [Storefront\CheckoutController::class, 'bundle'])->name('checkout.bundle');
    });
    Route::get('thank-you', [Storefront\CheckoutController::class, 'thankYou'])->middleware('noindex')->name('thank-you');

    Route::get('blog', [Storefront\BlogController::class, 'index'])->name('blog.index');
    Route::get('blog/{slug}', [Storefront\BlogController::class, 'show'])->name('blog.show');

    Route::get('faq', [Storefront\FaqController::class, 'index'])->name('faq');
    Route::get('contact', [Storefront\ContactController::class, 'show'])->name('contact');
    Route::post('contact', [Storefront\ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');

    Route::post('newsletter', [Storefront\NewsletterController::class, 'store'])->middleware('throttle:newsletter')->name('newsletter.subscribe');
    Route::get('newsletter/confirm/{token}', [Storefront\NewsletterController::class, 'confirm'])->middleware('noindex')->name('newsletter.confirm');
    Route::get('newsletter/unsubscribe/{token}', [Storefront\NewsletterController::class, 'unsubscribe'])->middleware('noindex')->name('newsletter.unsubscribe');
    Route::post('newsletter/unsubscribe/{token}', [Storefront\NewsletterController::class, 'confirmUnsubscribe'])->middleware('noindex')->name('newsletter.unsubscribe.confirm');

    Route::prefix('account')->name('account.')->middleware('noindex')->group(function () {
        Route::middleware('guest:customer')->group(function () {
            Route::get('login', [Storefront\Account\LoginController::class, 'show'])->name('login');
            Route::post('login', [Storefront\Account\LoginController::class, 'send'])->middleware('throttle:customer-login')->name('send-link');
        });
        Route::get('authenticate/{customer}/{token}', [Storefront\Account\LoginController::class, 'confirm'])->name('authenticate');
        Route::post('authenticate/{customer}/{token}', [Storefront\Account\LoginController::class, 'authenticate'])->middleware('throttle:customer-login')->name('authenticate.submit');

        Route::middleware('auth:customer')->group(function () {
            Route::get('/', [Storefront\Account\LibraryController::class, 'index'])->name('library');
            Route::get('products/{slug}', [Storefront\Account\LibraryController::class, 'show'])->name('product');
            Route::get('downloads/{asset}', [Storefront\Account\LibraryController::class, 'download'])->middleware('throttle:downloads')->name('download');
            Route::post('logout', [Storefront\Account\LoginController::class, 'logout'])->name('logout');
        });
    });

    Route::get('sitemap.xml', [Storefront\SeoController::class, 'sitemap'])->name('sitemap');
    Route::get('robots.txt', [Storefront\SeoController::class, 'robots'])->name('robots');

    Route::get('pages/{slug}', [Storefront\PageController::class, 'show'])->name('pages.show');
    Route::get('{slug}', [Storefront\PageController::class, 'show'])
        ->whereIn('slug', \App\Models\Page::ROOT_SLUGS)
        ->name('pages.root');
});

require __DIR__ . '/auth.php';
