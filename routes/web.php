<?php

use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\AdminDashboardController;
use App\Http\Controllers\admin\ArtistDashboardController;
use App\Http\Controllers\admin\UserDashboardController;
use App\Http\Controllers\admin\ProfileController;
use App\Http\Controllers\admin\UserController;            // ✅ NEW
use App\Http\Controllers\admin\ArtistController;          // ✅ NEW
use App\Http\Controllers\admin\ArtworkController;         // ✅ NEW
use App\Http\Controllers\admin\ExhibitionController;      // ✅ NEW
use App\Http\Controllers\admin\BiddingController;         // ✅ NEW
use App\Http\Controllers\admin\ParticipationController;        // ✅ NEW
use App\Http\Controllers\admin\AdminGalleryController;
use App\Http\Controllers\artist\GalleryController;
use App\Http\Controllers\artist\GalleryArtworkController;
use App\Http\Controllers\artist\VerificationController;
use App\Http\Controllers\artist\ArtistExhibitionController;
use App\Http\Controllers\artist\StripePaymentController;
use App\Http\Controllers\artist\ArtistProfileController;
use App\Http\Controllers\admin\ArtistArtworkController;
use App\Http\Controllers\auth\AuthController;
use App\Http\Controllers\user\UserArtworkController;
use App\Http\Controllers\user\UserArtistController;
use App\Http\Controllers\user\UserGalleryController;
use App\Http\Controllers\user\UserProfileController;
use App\Http\Middleware\Authenticate;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Models\Artist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::controller(AuthController::class)->group(function () {
    Route::middleware(RedirectIfAuthenticated::class)->group(function () {
        Route::get('/', 'login_view')->name('login');
        Route::post('/', 'login');

        // ⭐️⭐️⭐️ REGISTRATION ROUTES (ADDED BELOW) ⭐️⭐️⭐️
        Route::get('/register/user', 'registerUserForm')->name('register.user');
        Route::post('/register/user', 'registerUser')->name('register.user.submit');
        Route::get('/register/artist', 'registerArtistForm')->name('register.artist');
        Route::post('/register/artist', 'registerArtist')->name('register.artist.submit');
        // ⭐️⭐️⭐️ END REGISTRATION ROUTES ⭐️⭐️⭐️
    });

    // 👇 Place this OUTSIDE middleware so it works while logged in
    Route::post('/force-logout-register/{role}', 'forceLogoutAndRedirect')->name('force.logout.redirect');

    Route::middleware(Authenticate::class)->group(function () {
        Route::get('logout', 'logout')->name('logout');
    });
});

// ==============================
// ARTIST STATUS ROUTES (Waiting & Rejected)
// ==============================

Route::prefix('artist')->name('artist.')->group(function () {

    // ✅ Waiting route – requires login
    Route::get('/waiting', function () {
        return view('artist.waiting');
    })->middleware('auth')->name('waiting');

    //  Rejected route – public (no middleware)
    Route::get('/rejected', function () {
        return view('artist.rejected');
    })->name('rejected');
});

// ==============================
// ADMIN ROUTES
// ==============================

// ✅ NOTIFICATION READ ROUTE FOR ADMIN (no separate controller needed)
// ✅ For single notification read
Route::middleware(['auth', 'role:admin'])->get('/notification/{id}/read', function ($id) {
    $notification = Auth::user()->notifications()->findOrFail($id);
    $notification->markAsRead();
    return redirect($notification->data['url'] ?? route('admin.dashboard'));
})->name('notification.read');

// ✅ For "mark all as read"
Route::middleware(['auth', 'role:admin'])->get('/notification/mark-all-read', function () {
    Auth::user()->unreadNotifications->markAsRead();
    return redirect()->back()->with('success', 'All notifications marked as read.');
})->name('notification.markAllRead');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    // Dashboard
    Route::controller(AdminDashboardController::class)->group(function () {
        Route::get('dashboard', 'index')->name('dashboard');
    });

    // Profile
    Route::prefix('profile')->name('profile.')->controller(ProfileController::class)->group(function () {
        Route::get('edit', 'edit')->name('edit');
        Route::post('details', 'details')->name('details');
        Route::post('picture', 'picture')->name('picture');
        Route::post('password', 'password')->name('password');
    });

    // Categories
    Route::controller(CategoryController::class)->group(function () {
        Route::get('categories', 'index')->name('categories');
        Route::prefix('category')->name('category.')->group(function () {
            Route::get('create', 'create')->name('create');
            Route::post('create', 'store');
            Route::get('{category}/edit', 'edit')->name('edit');
            Route::post('{category}/edit', 'update');
            Route::get('{category}/destroy', 'destroy')->name('destroy');
        });
    });

    // ✅ USERS Management
    Route::controller(UserController::class)->group(function () {
        Route::get('users', 'index')->name('users.index');
        Route::get('users/create', 'create')->name('users.create');
        Route::post('users', 'store')->name('users.store');
        Route::get('users/{user}', 'show')->name('users.show');
        Route::get('users/{user}/edit', 'edit')->name('users.edit');
        Route::put('users/{user}', 'update')->name('users.update');
        Route::delete('users/{user}', 'destroy')->name('users.destroy');
    });

    // ✅ ARTISTS Management
    Route::controller(ArtistController::class)->prefix('artists')->name('artists.')->group(function () {
        Route::get('/', 'index')->name('index');             // List all artists
        Route::get('{artist}', 'show')->name('show');        // View artist details
        Route::put('{artist}/approve', 'approve')->name('approve'); // Approve artist
        Route::put('{artist}/reject', 'reject')->name('reject');    // Reject artist
        Route::delete('{artist}', 'destroy')->name('destroy');      // Delete artist
    });

    // ✅ ARTWORKS Management
    Route::controller(ArtworkController::class)->prefix('artworks')->name('artworks.')->group(function () {
        Route::get('/', 'index')->name('index');                    // View all artworks
        Route::get('create', 'create')->name('create');             // Show form
        Route::post('/', 'store')->name('store');                   // Store new artwork
        Route::get('{artwork}/edit', 'edit')->name('edit');         // Edit form
        Route::put('{artwork}', 'update')->name('update');          // Update artwork
        Route::get('{artwork}/show', 'show')->name('show');         // View single artwork
        Route::delete('{artwork}', 'destroy')->name('destroy');     // Delete artwork
    });


    // ✅ EXHIBITIONS Management
    Route::controller(ExhibitionController::class)->group(function () {
        Route::get('exhibitions', 'index')->name('exhibitions.index');
        Route::get('exhibitions/create', 'create')->name('exhibitions.create');
        Route::post('exhibitions', 'store')->name('exhibitions.store');
        Route::get('exhibitions/{exhibition}/edit', 'edit')->name('exhibitions.edit');
        Route::put('exhibitions/{exhibition}', 'update')->name('exhibitions.update');
        Route::delete('exhibitions/{exhibition}', 'destroy')->name('exhibitions.destroy');
    });

    // ✅ BIDDING Management
    Route::controller(BiddingController::class)->group(function () {
        Route::get('biddings', 'index')->name('biddings.index');
        Route::get('biddings/{bidding}/show', 'show')->name('biddings.show');
        Route::delete('biddings/{bidding}', 'destroy')->name('biddings.destroy');
    });

    // ✅ PARTICIPATION PAYMENTS
    Route::controller(ParticipationController::class)->group(function () {
        Route::get('participations', 'index')->name('participations.index');
        Route::get('participations/{participation}/show', 'show')->name('participation.show');
    });

    Route::prefix('galleries')->name('galleries.')->controller(AdminGalleryController::class)->group(function () {
        Route::get('/', 'index')->name('index');               // admin.galleries.index
        Route::get('/{id}', 'show')->name('show');             // admin.galleries.show
    });
});

// ==============================
// ARTIST ROUTES
// ==============================

// 🔐 OTP Verification Routes (before login or approval)
Route::prefix('artist')->name('artist.')->group(function () {
    // 🔹 Session-based OTP routes
    Route::post('resend-otp', [VerificationController::class, 'resendOtp'])->name('otp.resend');
    Route::get('verify-otp-session', [VerificationController::class, 'showSessionOtpForm'])->name('auth.verify_otp_session');
    Route::post('verify-otp-session', [VerificationController::class, 'verifySessionOtp'])->name('auth.verify_otp_session.submit');
});

// 🔒 Routes for Logged-in & Approved Artists
Route::prefix('artist')->name('artist.')->middleware(['auth', 'role:artist', 'approved.artist'])->group(function () {

    // 🔸 Dashboard
    Route::controller(ArtistDashboardController::class)->group(function () {
        Route::get('dashboard', 'index')->name('dashboard');
    });

    // 🎨 Artwork CRUD
    Route::controller(ArtistArtworkController::class)->prefix('artworks')->name('artworks.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('{artwork}/show', 'show')->name('show');
        Route::get('{artwork}/edit', 'edit')->name('edit');
        Route::put('{artwork}', 'update')->name('update');
        Route::delete('{artwork}', 'destroy')->name('destroy');
    });

    // 🖼️ Galleries CRUD
    Route::controller(GalleryController::class)->prefix('galleries')->name('galleries.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('{gallery}/edit', 'edit')->name('edit');
        Route::put('{gallery}', 'update')->name('update');
        Route::delete('{gallery}', 'destroy')->name('destroy');
        Route::get('{gallery}/show', 'show')->name('show');
    });

    // 🎯 Gallery ↔ Artwork
    Route::prefix('gallery/{gallery}')->name('gallery.')->controller(GalleryArtworkController::class)->group(function () {
        Route::get('add-artwork', 'create')->name('artworks.create');
        Route::post('attach-artwork', 'attach')->name('artworks.attach');
        Route::get('upload-artwork', 'uploadForm')->name('artworks.uploadForm');
        Route::post('upload-artwork', 'upload')->name('artworks.upload');
        Route::delete('detach-artwork/{artwork}', 'detach')->name('artworks.detach');
    });

    // 💰 Biddings
    Route::get('biddings', [BiddingController::class, 'index'])->name('biddings.index');

    // 📅 Exhibition Participation Flow
    Route::prefix('exhibitions')->name('exhibitions.')->controller(ArtistExhibitionController::class)->group(function () {

        // List exhibitions for artist
        Route::get('/', 'index')->name('index'); // artist.exhibitions.index

        // Artist chooses to participate
        Route::get('{id}/participate', 'showPaymentForm')->name('payment'); // artist.exhibitions.payment

        // Artist pays and submits
        Route::post('{id}/participate', 'processPayment')->name('pay'); // artist.exhibitions.pay

        // Stripe redirection routes (no conflict with {id})
        Route::get('payment/success', 'paymentSuccess')->name('payment.success');
        Route::get('payment/cancel', 'paymentCancel')->name('payment.cancel');

        Route::get('participation/{id}/upload-artworks', 'uploadArtworksForm')->name('uploadArtworks'); // artist.participation.upload
        Route::post('participation/{id}/upload-artworks', 'uploadArtworks')->name('upload.store'); // artist.participation.upload.store

    });


    // Route::prefix('participation')->controller(ArtistExhibitionController::class)->name('participation.')->group(function () {
    //     Route::get('{id}/upload-artworks', 'uploadArtworksForm')->name('uploadArtworks'); // artist.participation.upload
    //     Route::post('{id}/upload-artworks', 'uploadArtworks')->name('upload.store'); // artist.participation.upload.store
    // });

    // ⚙️ Profile Settings
    Route::prefix('profile')->name('profile.')->controller(ArtistProfileController::class)->group(function () {
        Route::get('edit', 'edit')->name('edit');
        Route::post('details', 'details')->name('details');
        Route::post('picture', 'picture')->name('picture');
        Route::post('password', 'password')->name('password');
    });
});


// ==============================
// USER ROUTES
// ==============================
Route::prefix('user')->name('user.')->middleware(['auth', 'role:user'])->group(function () {

    // 📊 User Dashboard + Search
    Route::controller(UserDashboardController::class)->group(function () {
        Route::get('dashboard', 'index')->name('dashboard');
        Route::get('search', 'search')->name('search'); // 🔍 Search bar
    });

    // 🖼️ Artworks - explore all artworks
    Route::controller(UserArtworkController::class)->group(function () {
        Route::get('artworks', 'index')->name('artworks.index');
        Route::get('artworks/{id}', 'show')->name('artworks.show');
    });

    // 🎨 Artists - explore all artists + public profile
    Route::controller(UserArtistController::class)->group(function () {
        Route::get('artists', 'index')->name('artists.index');
        Route::get('artists/{id}', 'show')->name('artists.show');
        Route::get('/artwork/{id}', 'seeWork')->name('artists.seeWork');
    });

    // 🖼️ User Galleries CRUD
    Route::controller(UserGalleryController::class)->prefix('galleries')->name('galleries.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('galleries/{id}', 'show')->name('show');
        Route::get('/artwork/{id}', 'showDetail')->name('showDetail');
        // Route::get('create', 'create')->name('create');
        // Route::post('/', 'store')->name('store');
        // Route::get('{gallery}/edit', 'edit')->name('edit');
        // Route::put('{gallery}', 'update')->name('update');
        // Route::delete('{gallery}', 'destroy')->name('destroy');
    });

    // 👤 User Profile Management
    Route::prefix('profile')->name('profile.')->controller(UserProfileController::class)->group(function () {
        Route::get('edit', 'edit')->name('edit');
        Route::post('details', 'details')->name('details');
        Route::post('picture', 'picture')->name('picture');
        Route::post('password', 'password')->name('password');
    });
});
