<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\pengunjung\PenginapanController;
use App\Http\Controllers\pengunjung\WisataController;
use App\Http\Controllers\pengunjung\TourGuideController;
use App\Http\Controllers\pengunjung\OrderController;
use App\Http\Controllers\PenyediaWisata\DashboardWisata;
use App\Http\Controllers\PenyediaWisata\ManageWisataController as WisataManage;
use App\Http\Controllers\PenyediaWisata\OrderController as WisataOrder;
use App\Http\Controllers\PenyediaPenginapan\DashboardPenginapan;
use App\Http\Controllers\PenyediaPenginapan\ManagePenginapanController as PenginapanManage;
use App\Http\Controllers\PenyediaPenginapan\ManageKamarController as KamarManage;
use App\Http\Controllers\PenyediaPenginapan\OrderController as PenginapanOrder;
use App\Http\Controllers\TourGuide\DashboardTourGuide;
use App\Http\Controllers\TourGuide\ManageTourGuideController as TourGuideManage;
use App\Http\Controllers\TourGuide\OrderController as TourGuideOrder;
use App\Http\Controllers\pengunjung\KamarController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::get('/wisata', [WisataController::class, 'index'])->name('pengunjung.wisata.index');
    Route::get('/wisata/{wisata}', [WisataController::class, 'show'])->name('pengunjung.wisata.show');

    Route::get('/penginapan', [PenginapanController::class, 'index'])->name('pengunjung.penginapan.index');
    Route::get('/penginapan/{penginapan}', [PenginapanController::class, 'show'])->name('pengunjung.penginapan.show');

    Route::get('/tour-guide', 
        [TourGuideController::class, 'index']
    )->name('pengunjung.tour_guide.index');
    
    // Orders routes
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    // // Cart routes
    // Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    // Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    // Route::patch('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    // Route::delete('/cart/{cart}', [CartController::class, 'remove'])->name('cart.remove');
    // Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
    
    // // Checkout routes
    // Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    // Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
    // Route::get('/checkout/payment', [CheckoutController::class, 'payment'])->name('checkout.payment');
    // Route::post('/checkout/payment/confirm', [CheckoutController::class, 'confirmPayment'])->name('checkout.confirm');
    // Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
    // Route::get('/checkout/pay/{order}', [CheckoutController::class, 'payOrder'])->name('checkout.pay-order');
    
    // // Profile routes
    // Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    // Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    
    // // Pembeli Order History routes
    // Route::prefix('orders')->name('pembeli.orders.')->group(function () {
    //     Route::get('/', [PembeliOrderController::class, 'index'])->name('index');
    //     Route::get('/{order}', [PembeliOrderController::class, 'show'])->name('show');
    //     Route::post('/{order}/review', [PembeliOrderController::class, 'storeReview'])->name('review');
    //     Route::get('/{order}/return', [PembeliOrderController::class, 'createReturn'])->name('return');
    //     Route::post('/{order}/return', [PembeliOrderController::class, 'storeReturn'])->name('return.store');
    //     Route::post('/{order}/confirm-replacement', [PembeliOrderController::class, 'confirmReplacement'])->name('confirm-replacement');
    //     Route::post('/{order}/confirm-refund', [PembeliOrderController::class, 'confirmRefund'])->name('confirm-refund');
    //     Route::post('/{order}/confirm-delivery', [PembeliOrderController::class, 'confirmDelivery'])->name('confirm-delivery');
    // });
});

Route::middleware(['auth', 'penyedia_wisata'])->prefix('penyedia-wisata')->name('penyediaWisata.')->group(function () {
    Route::get('/dashboard', [DashboardWisata::class, 'index'])->name('dashboard');
    
    // Product management
    Route::resource('manage', WisataManage::class)->parameters(['manage' => 'wisata']);
    
    // Order management
    Route::get('/orders', [WisataOrder::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [WisataOrder::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/process', [WisataOrder::class, 'process'])->name('orders.process');
    Route::post('/orders/{order}/ready-pickup', [WisataOrder::class, 'readyPickup'])->name('orders.ready-pickup');
});

// Route::middleware(['auth', 'penyedia_penginapan'])->name('penyediaPenginapan.')->group(function () {
//     Route::get('/dashboard', [DashboardPenginapan::class, 'index'])->name('dashboard');
    
//     // Product management
//     Route::resource('manage', penginapanManage::class)->parameters(['manage' => 'wisata']);
    
//     // Order management
//     Route::get('/orders', [penginapanOrder::class, 'index'])->name('orders.index');
//     Route::get('/orders/{order}', [penginapanOrder::class, 'show'])->name('orders.show');
// });

// Route::middleware(['auth', 'penyedia_penginapan'])->name('penyediaPenginapan.')->prefix('penyedia-penginapan')->group(function () {

//     // ========================
//     // Dashboard
//     // ========================
//     Route::get('/dashboard', [DashboardPenginapan::class, 'index'])->name('dashboard');

//     // ========================
//     // CRUD Penginapan
//     // ========================
//     Route::get('manage', [penginapanManage::class, 'index'])->name('manage.index');
//     Route::get('manage/create', [penginapanManage::class, 'create'])->name('manage.create');
//     Route::post('manage', [penginapanManage::class, 'store'])->name('manage.store');
//     Route::get('manage/{penginapan}', [penginapanManage::class, 'show'])->name('manage.show');
//     Route::get('manage/{penginapan}/edit', [penginapanManage::class, 'edit'])->name('manage.edit');
//     Route::put('manage/{penginapan}', [penginapanManage::class, 'update'])->name('manage.update');
//     Route::delete('manage/{penginapan}', [penginapanManage::class, 'destroy'])->name('manage.destroy');

//     // ========================
//     // CRUD Kamar (nested ke penginapan)
//     // ========================
//     Route::post('manage/{penginapan}/kamars', [penginapanManage::class, 'storeKamar'])->name('kamars.store');
//     Route::put('kamars/{kamar}', [penginapanManage::class, 'updateKamar'])->name('kamars.update');
//     Route::delete('kamars/{kamar}', [penginapanManage::class, 'destroyKamar'])->name('kamars.destroy');

//     // ========================
//     // Order management
//     // ========================
//     Route::get('/orders', [penginapanOrder::class, 'index'])->name('orders.index');
//     Route::get('/orders/{order}', [penginapanOrder::class, 'show'])->name('orders.show');
// });

Route::middleware(['auth', 'penyedia_penginapan'])->name('penyediaPenginapan.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardPenginapan::class, 'index'])->name('dashboard');

    // Penginapan Management (Manage Penginapan)
    Route::resource('manage', PenginapanManage::class)->parameters([
        'manage' => 'penginapan'
    ]);

    // Nested Kamar Management untuk setiap penginapan
      Route::prefix('manage/{penginapan}')->name('manage.')->group(function () {
        Route::resource('kamars', controller: KamarManage::class)
            ->parameters(['kamars' => 'kamar']);
    });

    // Order Management
    Route::get('/orders', [PenginapanOrder::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [PenginapanOrder::class, 'show'])->name('orders.show');
});

Route::middleware('auth')->group(function () {
    Route::get('/penginapan/{id}/order', [PenginapanController::class, 'orderForm'])
        ->name('pengunjung.penginapan.order.form');

    Route::post('/penginapan/{penginapan}/order', [PenginapanController::class, 'orderSubmit'])
        ->name('pengunjung.penginapan.order.submit');
});


Route::prefix('tour-guide')->middleware(['auth', 'role:tour_guide'])->name('tourGuide.')->group(function() {
    
    Route::get('dashboard', [DashboardTourGuide::class, 'index'])->name('dashboard');


    Route::prefix('orders')->name('orders.')->group(function() {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('{order}', [OrderController::class, 'show'])->name('show');
        Route::post('{order}/process', [OrderController::class, 'process'])->name('process');
        Route::post('{order}/ready-pickup', [OrderController::class, 'readyPickup'])->name('readyPickup');
    });
});

Route::get('/tour-guide/{tourGuide}/order', [TourGuideController::class, 'orderForm'])
    ->name('pengunjung.tour_guide.order');
Route::prefix('tour-guide')->name('pengunjung.tour_guide.')->group(function () {
    Route::get('{tourGuide}', [TourGuideController::class, 'show'])->name('show');
    Route::get('{tourGuide}/order', [TourGuideController::class, 'orderForm'])->name('order');
    Route::post('{tourGuide}/order', [TourGuideController::class, 'orderSubmit'])->name('order.submit');
});


Route::middleware(['auth'])
    ->prefix('pengunjung')
    ->name('pengunjung.')
    ->group(function () {

        // DETAIL KAMAR
        Route::get('/kamar/{kamar}', [KamarController::class, 'show'])
            ->name('kamar.show');

        Route::post('/kamar/{kamar}/order', [KamarController::class, 'orderSubmit'])
            ->name('kamar.order');

    });

    Route::get('/tour-guide', [TourGuideController::class, 'index'])
    ->name('pengunjung.tour_guide.index');

   Route::get('/tour-guide/{tourGuide}', [TourGuideController::class, 'show'])
    ->name('pengunjung.tour_guide.show');
 

// Route::middleware('auth')->group(function () {
//     Route::prefix('penyedia-wisata')->name('penyediaWisata.')->group(function () {
//         Route::get('/', [DashboardWisata::class, 'index'])->name('dashboard');
//         Route::get('reports/sales', [DashboardWisata::class, 'exportReport'])->name('reports.sales');
//         Route::resource('wisatas', ManageWisataController::class);
//         Route::get('orders', [WisataOrderController::class, 'index'])->name('orders.index');
//         Route::get('orders/{id}', [WisataOrderController::class, 'show'])->name('orders.show');
//         Route::post('orders/{id}/process', [WisataOrderController::class, 'process'])->name('orders.process');
//     });

//     Route::prefix('penyedia-penginapan')->name('penyediaPenginapan.')->group(function () {
//         Route::get('/', [DashboardPenginapan::class, 'index'])->name('dashboard');
//         Route::get('reports/sales', [DashboardPenginapan::class, 'exportReport'])->name('reports.sales');
//         Route::resource('penginapans', ManagePenginapanController::class);
//         Route::get('orders', [PenginapanOrderController::class, 'index'])->name('orders.index');
//         Route::get('orders/{id}', [PenginapanOrderController::class, 'show'])->name('orders.show');
//         Route::post('orders/{id}/process', [PenginapanOrderController::class, 'process'])->name('orders.process');
//     });

//     Route::prefix('tour-guide')->name('tourGuide.')->group(function () {
//         Route::get('/', [DashboardTourGuide::class, 'index'])->name('dashboard');
//         Route::get('reports/sales', [DashboardTourGuide::class, 'exportReport'])->name('reports.sales');
//         Route::resource('guides', ManageTourGuideController::class);
//         Route::get('orders', [TourGuideOrderController::class, 'index'])->name('orders.index');
//         Route::get('orders/{id}', [TourGuideOrderController::class, 'show'])->name('orders.show');
//         Route::post('orders/{id}/process', [TourGuideOrderController::class, 'process'])->name('orders.process');
//     });
// });
