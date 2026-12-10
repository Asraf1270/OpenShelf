<?php

use App\Http\Controllers\AddBookController;
use App\Http\Controllers\Admin\AdminAnnouncementsController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminBackupController;
use App\Http\Controllers\Admin\AdminBooksController;
use App\Http\Controllers\Admin\AdminCategoriesController;
use App\Http\Controllers\Admin\AdminContactMessagesController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminLogsController;
use App\Http\Controllers\Admin\AdminMissingDescriptionsController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AdminReportsController;
use App\Http\Controllers\Admin\AdminReportsManagementController;
use App\Http\Controllers\Admin\AdminRequestsController;
use App\Http\Controllers\Admin\AdminSystemController;
use App\Http\Controllers\Admin\AdminUsersController;
use App\Http\Controllers\AnnouncementsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StaticPageController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\PwaController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\AnnouncementApiController;
use App\Http\Controllers\Api\AppMetaApiController;
use App\Http\Controllers\Api\BookApiController;
use App\Http\Controllers\Api\BookSuggestController;
use App\Http\Controllers\Api\BorrowRequestApiController;
use App\Http\Controllers\Api\ProfileApiController;
use App\Http\Controllers\Api\NotificationApiController;
use App\Http\Controllers\Api\SettingsApiController;
use App\Http\Controllers\Api\SupportCommunityApiController;
use App\Http\Controllers\Api\WishlistApiController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\EditBookController;
use App\Http\Controllers\EditProfileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\BorrowRequestPageController;
use App\Http\Controllers\ConfirmReturnController;
use App\Http\Controllers\MyBorrowedController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RequestsController;
use App\Http\Controllers\ReturnBookController;
use App\Http\Controllers\SellBookController;
use App\Http\Controllers\SellRequestController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SupportUsController;
use App\Http\Controllers\TutorialController;
use App\Http\Controllers\Admin\AdminSupportUsController;
use App\Http\Controllers\Admin\AdminTransactionsController;
use Illuminate\Support\Facades\Route;

// ========================================
// PWA Routes
// ========================================
Route::get('/manifest.json', [PwaController::class, 'manifest'])->name('pwa.manifest');
Route::get('/offline', [PwaController::class, 'offline'])->name('pwa.offline');

// ========================================
// Home & Static Pages
// ========================================
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/faq', [StaticPageController::class, 'faq'])->name('faq');
Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');
Route::get('/about', [StaticPageController::class, 'about'])->name('about');
Route::get('/terms', [StaticPageController::class, 'terms'])->name('terms');
Route::get('/privacy', [StaticPageController::class, 'privacy'])->name('privacy');
Route::get('/guidelines', [StaticPageController::class, 'guidelines'])->name('guidelines');
Route::get('/tutorials', [TutorialController::class, 'index'])->name('tutorials.index');
Route::get('/tutorials/sent-borrow-request', [TutorialController::class, 'sentBorrowRequest'])->name('tutorials.sent-borrow-request');
Route::get('/tutorials/approve-borrow-request', [TutorialController::class, 'approveBorrowRequest'])->name('tutorials.approve-borrow-request');
Route::get('/tutorials/return-borrowed-book', [TutorialController::class, 'returnBorrowedBook'])->name('tutorials.return-borrowed-book');
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/report', [ReportController::class, 'show'])->name('report');
Route::post('/report', [ReportController::class, 'store'])->name('report.store');

Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);
Route::get('/register/verify', [RegisterController::class, 'verify'])->name('register.verify');
Route::post('/register/verify', [RegisterController::class, 'handleVerify'])->name('register.verify.handle');

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/logout', [LoginController::class, 'logout']);

Route::get('/forgot-password', [ForgotPasswordController::class, 'show'])->name('password.forgot');
Route::post('/forgot-password', [ForgotPasswordController::class, 'handle'])->name('password.forgot.handle');

Route::prefix('admin')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));

    Route::get('/login', [AdminAuthController::class, 'show'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::match(['get', 'post'], '/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::match(['get', 'post'], '/books', [AdminBooksController::class, 'index'])->name('admin.books.index');
    Route::get('/missing-descriptions', [AdminMissingDescriptionsController::class, 'index'])->name('admin.missing-descriptions.index');
    Route::post('/missing-descriptions/update', [AdminMissingDescriptionsController::class, 'update'])->name('admin.missing-descriptions.update');
    Route::post('/missing-descriptions/skip', [AdminMissingDescriptionsController::class, 'skip'])->name('admin.missing-descriptions.skip');
    Route::match(['get', 'post'], '/users', [AdminUsersController::class, 'index'])->name('admin.users.index');
    Route::match(['get', 'post'], '/announcements', [AdminAnnouncementsController::class, 'index'])->name('admin.announcements.index');
    Route::match(['get', 'post'], '/profile', [AdminProfileController::class, 'index'])->name('admin.profile');
    Route::match(['get', 'post'], '/contact-messages', [AdminContactMessagesController::class, 'index'])->name('admin.contact-messages.index');
    Route::match(['get', 'post'], '/categories', [AdminCategoriesController::class, 'index'])->name('admin.categories.index');
    Route::match(['get', 'post'], '/requests', [AdminRequestsController::class, 'index'])->name('admin.requests.index');
    Route::match(['get', 'post'], '/backup', [AdminBackupController::class, 'index'])->name('admin.backup.index');
    Route::get('/backup/restore', [AdminBackupController::class, 'restore'])->name('admin.backup.restore');
    Route::get('/logs', [AdminLogsController::class, 'index'])->name('admin.logs.index');
    Route::get('/logs/clear', [AdminLogsController::class, 'clear'])->name('admin.logs.clear');
    Route::get('/logs/download', [AdminLogsController::class, 'download'])->name('admin.logs.download');
    Route::get('/system-control', [AdminSystemController::class, 'index'])->name('admin.system-control');
    Route::post('/system-control/execute', [AdminSystemController::class, 'executeCommand'])->name('admin.system-control.execute');
    Route::get('/reports', [AdminReportsController::class, 'index'])->name('admin.reports.index');
    Route::get('/reports/export', [AdminReportsController::class, 'export'])->name('admin.reports.export');
    Route::match(['get', 'post'], '/reports-management', [AdminReportsManagementController::class, 'index'])->name('admin.reports-management.index');
    Route::match(['get', 'post'], '/support-us', [AdminSupportUsController::class, 'index'])->name('admin.support-us.index');
    Route::match(['get', 'post'], '/transactions', [AdminTransactionsController::class, 'index'])->name('admin.transactions.index');
});

Route::get('/profile', [ProfileController::class, 'index'])->name('profile');

Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
Route::get('/settings/help', [StaticPageController::class, 'help'])->name('settings.help');
Route::get('/settings/edit-profile', [EditProfileController::class, 'show'])->name('settings.edit-profile');
Route::post('/settings/edit-profile', [EditProfileController::class, 'update'])->name('settings.edit-profile.update');
Route::get('/settings/change-password', [ChangePasswordController::class, 'show'])->name('settings.change-password');
Route::post('/settings/change-password', [ChangePasswordController::class, 'update'])->name('settings.change-password.update');
Route::match(['get', 'post'], '/api/settings', [SettingsApiController::class, 'handle']);

Route::get('/api/profile/me', [ProfileApiController::class, 'me']);
Route::get('/api/profile/{id}', [ProfileApiController::class, 'show']);
Route::put('/api/profile/me', [ProfileApiController::class, 'update']);
Route::post('/api/profile/me/avatar', [ProfileApiController::class, 'updateAvatar']);
Route::post('/api/profile/me/password', [ProfileApiController::class, 'updatePassword']);

Route::get('/add-book', [AddBookController::class, 'create'])->name('books.create');
Route::post('/add-book', [AddBookController::class, 'store'])->name('books.store');

Route::get('/edit-book', [EditBookController::class, 'edit'])->name('books.edit');
Route::post('/edit-book', [EditBookController::class, 'update'])->name('books.update');

Route::get('/books', [BooksController::class, 'index'])->name('books');
Route::get('/api/books', [BookApiController::class, 'index']);
Route::get('/api/books/suggest', BookSuggestController::class);
Route::get('/api/books/newest', [BookApiController::class, 'newest']);
Route::get('/api/books/available', [BookApiController::class, 'available']);
Route::get('/api/books/my', [BookApiController::class, 'my']);
Route::get('/api/categories', [BookApiController::class, 'categoriesList']);
Route::get('/api/books/{id}', [BookApiController::class, 'show']);
Route::post('/api/books', [BookApiController::class, 'store']);
Route::put('/api/books/{id}', [BookApiController::class, 'update']);
Route::delete('/api/books/{id}', [BookApiController::class, 'destroy']);
Route::match(['get', 'post'], '/book', [BookController::class, 'show'])->name('book.show');

Route::match(['get', 'post'], '/borrow-request', [BorrowRequestPageController::class, 'show'])->name('borrow-request');
Route::get('/my-borrowed', [MyBorrowedController::class, 'index'])->name('my-borrowed');
Route::match(['get', 'post'], '/return-book', [ReturnBookController::class, 'show'])->name('return-book');
Route::match(['get', 'post'], '/confirm-return', [ConfirmReturnController::class, 'show'])->name('confirm-return');

Route::match(['get', 'post'], '/requests', [RequestsController::class, 'index'])->name('requests.index');

// ========================================
// Sell Book Feature Routes
// ========================================
Route::get('/sell-books', [SellBookController::class, 'index'])->name('sell-books.index');
Route::get('/sell-books/add', [SellBookController::class, 'create'])->name('sell-books.create');
Route::post('/sell-books/add', [SellBookController::class, 'store'])->name('sell-books.store');
Route::get('/sell-books/{id}', [SellBookController::class, 'show'])->name('sell-books.show');
Route::get('/sell-books/{id}/edit', [SellBookController::class, 'edit'])->name('sell-books.edit');
Route::post('/sell-books/{id}/edit', [SellBookController::class, 'update'])->name('sell-books.update');
Route::post('/sell-books/{id}/delete', [SellBookController::class, 'destroy'])->name('sell-books.destroy');
Route::get('/sell-books/{id}/request', [SellRequestController::class, 'requestForm'])->name('sell-books.request');
Route::post('/sell-books/{id}/request', [SellRequestController::class, 'storeRequest'])->name('sell-books.request.store');

Route::get('/sell-requests', [SellRequestController::class, 'index'])->name('sell-requests.index');
Route::get('/sell-requests/{requestId}', [SellRequestController::class, 'show'])->name('sell-requests.show');
Route::post('/sell-requests/{requestId}/cancel', [SellRequestController::class, 'cancel'])->name('sell-requests.cancel');
Route::post('/sell-requests/{requestId}/complete', [SellRequestController::class, 'complete'])->name('sell-requests.complete');

Route::post('/api/borrow-requests', [BorrowRequestApiController::class, 'store']);
Route::get('/api/borrow-requests/my', [BorrowRequestApiController::class, 'my']);
Route::get('/api/borrow-requests/incoming', [BorrowRequestApiController::class, 'incoming']);
Route::post('/api/borrow-requests/{id}/approve', [BorrowRequestApiController::class, 'approve']);
Route::post('/api/borrow-requests/{id}/reject', [BorrowRequestApiController::class, 'reject']);
Route::post('/api/borrow-requests/{id}/cancel', [BorrowRequestApiController::class, 'cancel']);
Route::get('/api/borrowed/my', [BorrowRequestApiController::class, 'borrowedMy']);
Route::post('/api/return-requests', [BorrowRequestApiController::class, 'storeReturnRequest']);
Route::post('/api/return-requests/{id}/confirm', [BorrowRequestApiController::class, 'confirmReturnRequest']);

Route::get('/api/wishlist', [WishlistApiController::class, 'index']);
Route::post('/api/wishlist', [WishlistApiController::class, 'store']);
Route::delete('/api/wishlist/{id}', [WishlistApiController::class, 'destroy']);

Route::get('/api/announcements', [AnnouncementApiController::class, 'index']);
Route::get('/api/announcements/{id}', [AnnouncementApiController::class, 'show']);
Route::post('/api/announcements/{id}/read', [AnnouncementApiController::class, 'markRead']);

Route::get('/api/home', [SupportCommunityApiController::class, 'home']);
Route::get('/api/leaderboard', [SupportCommunityApiController::class, 'leaderboard']);
Route::post('/api/contact-messages', [SupportCommunityApiController::class, 'storeContactMessage']);
Route::post('/api/reports', [SupportCommunityApiController::class, 'storeReport']);
Route::post('/api/support-us', [SupportCommunityApiController::class, 'storeSupportUs']);

Route::get('/api/app-config', [AppMetaApiController::class, 'appConfig']);
Route::get('/api/server-status', [AppMetaApiController::class, 'serverStatus']);

Route::match(['get', 'post'], '/notifications', [NotificationsController::class, 'index'])->name('notifications.index');
Route::match(['get', 'post'], '/api/notifications', [NotificationApiController::class, 'index']);

// ========================================
// Authentication API (Mobile REST API)
// ========================================
Route::prefix('api/auth')->group(function () {
    Route::post('/register', [AuthApiController::class, 'register']);
    Route::post('/login', [AuthApiController::class, 'login']);
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::post('/forgot-password', [AuthApiController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthApiController::class, 'resetPassword']);
    Route::post('/verify-otp', [AuthApiController::class, 'verifyOtp']);
});

Route::get('/announcements', [AnnouncementsController::class, 'index'])->name('announcements.index');

Route::get('/support-us', [SupportUsController::class, 'show'])->name('support-us');
Route::post('/support-us', [SupportUsController::class, 'store'])->name('support-us.store');

Route::get('/sitemap.xml', function () {
    $path = public_path('sitemap.xml');
    if (! file_exists($path)) {
        \Illuminate\Support\Facades\Artisan::call('sitemap:generate');
    }
    return response()->file($path, ['Content-Type' => 'text/xml']);
});

