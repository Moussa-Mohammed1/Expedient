<?php

use App\Http\Controllers\Api\Admin\DashboardController as ApiAdminDashboardController;
use App\Http\Controllers\Api\Admin\TaxonomyController as ApiAdminTaxonomyController;
use App\Http\Controllers\Api\AuthController as ApiAuthController;
use App\Http\Controllers\Api\Coach\CoachWorkspaceController as ApiCoachWorkspaceController;
use App\Http\Controllers\Api\CoachController as ApiCoachController;
use App\Http\Controllers\Api\CommunityController as ApiCommunityController;
use App\Http\Controllers\Api\HomeController as ApiHomeController;
use App\Http\Controllers\Api\ProfileController as ApiProfileController;
use App\Http\Controllers\Api\ReportController as ApiReportController;
use App\Http\Controllers\Api\SalleController as ApiSalleController;
use App\Http\Controllers\Api\WelcomeController as ApiWelcomeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/welcome', [ApiWelcomeController::class, 'index']);
Route::get('/suspended/{user}', [ApiWelcomeController::class, 'suspended']);

Route::prefix('auth')->group(function () {
    Route::post('/login', [ApiAuthController::class, 'login']);
    Route::post('/register', [ApiAuthController::class, 'register']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [ApiAuthController::class, 'logout']);
        Route::get('/me', [ApiAuthController::class, 'me']);
    });
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['auth:sanctum', 'active'])->group(function () {
    Route::get('/home', [ApiHomeController::class, 'home']);
    Route::get('/explore', [ApiHomeController::class, 'explore']);

    Route::post('/coach-verifications', [ApiCoachController::class, 'storeVerification']);

    Route::get('/favorites', [ApiSalleController::class, 'favorites']);
    Route::post('/favorites/{salle}', [ApiSalleController::class, 'addFavorite']);
    Route::delete('/favorites/{salle}', [ApiSalleController::class, 'removeFavorite']);

    Route::get('/salles', [ApiSalleController::class, 'index']);
    Route::get('/salles/{salle}', [ApiSalleController::class, 'show']);
    Route::post('/salles/{salle}/reviews', [ApiSalleController::class, 'storeReview']);

    Route::get('/coaches', [ApiCoachController::class, 'index']);
    Route::get('/coaches/{coach}', [ApiCoachController::class, 'show']);
    Route::post('/coaches/{coach}/opinions', [ApiCoachController::class, 'storeOpinion']);
    Route::put('/opinions/{opinion}', [ApiCoachController::class, 'updateOpinion']);
    Route::delete('/opinions/{opinion}', [ApiCoachController::class, 'destroyOpinion']);

    Route::get('/communities', [ApiCommunityController::class, 'index']);
    Route::get('/communities/{community}', [ApiCommunityController::class, 'show']);
    Route::post('/communities/{community}/join', [ApiCommunityController::class, 'join']);
    Route::delete('/communities/{community}/leave', [ApiCommunityController::class, 'leave']);

    Route::get('/posts/create', [ApiCommunityController::class, 'createPostContext']);
    Route::post('/posts', [ApiCommunityController::class, 'storePost']);
    Route::get('/posts/{post}', [ApiCommunityController::class, 'showPost']);
    Route::match(['put', 'post'], '/posts/{post}', [ApiCommunityController::class, 'updatePost']);
    Route::delete('/posts/{post}', [ApiCommunityController::class, 'destroyPost']);
    Route::post('/posts/{post}/like', [ApiCommunityController::class, 'toggleLike']);
    Route::post('/posts/{post}/comments', [ApiCommunityController::class, 'storeComment']);
    Route::put('/posts/{post}/comments/{comment}', [ApiCommunityController::class, 'updateComment']);
    Route::delete('/posts/{post}/comments/{comment}', [ApiCommunityController::class, 'destroyComment']);

    Route::get('/reports', [ApiReportController::class, 'index']);
    Route::post('/reports', [ApiReportController::class, 'store']);
    Route::patch('/reports/{report}/cancel', [ApiReportController::class, 'cancel']);

    Route::get('/profile/{profile}', [ApiProfileController::class, 'show']);
    Route::get('/profile/{profile}/edit', [ApiProfileController::class, 'edit']);
    Route::match(['put', 'patch', 'post'], '/profile/{profile}', [ApiProfileController::class, 'update']);
    Route::delete('/profile/{profile}', [ApiProfileController::class, 'destroy']);

    Route::middleware('coach')->prefix('coach')->group(function () {
        Route::get('/salles', [ApiCoachWorkspaceController::class, 'sallesIndex']);
        Route::get('/salles/create', [ApiCoachWorkspaceController::class, 'sallesCreate']);
        Route::post('/salles', [ApiCoachWorkspaceController::class, 'sallesStore']);
        Route::get('/salles/{salle}/edit', [ApiCoachWorkspaceController::class, 'sallesEdit']);
        Route::match(['put', 'post'], '/salles/{salle}', [ApiCoachWorkspaceController::class, 'sallesUpdate']);
        Route::delete('/salles/{salle}', [ApiCoachWorkspaceController::class, 'sallesDestroy']);
        Route::delete('/salles/{salle}/galleries/{gallery}', [ApiCoachWorkspaceController::class, 'salleGalleryDestroy']);

        Route::get('/opinions', [ApiCoachWorkspaceController::class, 'opinionsIndex']);

        Route::get('/specialities', [ApiCoachWorkspaceController::class, 'specialitiesIndex']);
        Route::post('/specialities', [ApiCoachWorkspaceController::class, 'specialitiesStore']);
        Route::put('/specialities/{speciality}', [ApiCoachWorkspaceController::class, 'specialitiesUpdate']);
        Route::delete('/specialities/{speciality}', [ApiCoachWorkspaceController::class, 'specialitiesDestroy']);
    });

    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [ApiAdminDashboardController::class, 'dashboard']);

        Route::get('/users', [ApiAdminDashboardController::class, 'usersIndex']);
        Route::post('/users/{user}/assign-role', [ApiAdminDashboardController::class, 'assignRole']);
        Route::post('/users/{user}/unassign-role', [ApiAdminDashboardController::class, 'unassignRole']);
        Route::post('/users/{user}/suspend', [ApiAdminDashboardController::class, 'suspendUser']);

        Route::get('/management', [ApiAdminDashboardController::class, 'managementIndex']);
        Route::prefix('management')->group(function () {
            Route::get('/sports', [ApiAdminTaxonomyController::class, 'sportsIndex']);
            Route::post('/sports', [ApiAdminTaxonomyController::class, 'sportsStore']);
            Route::put('/sports/{sport}', [ApiAdminTaxonomyController::class, 'sportsUpdate']);
            Route::delete('/sports/{sport}', [ApiAdminTaxonomyController::class, 'sportsDestroy']);

            Route::get('/services', [ApiAdminTaxonomyController::class, 'servicesIndex']);
            Route::post('/services', [ApiAdminTaxonomyController::class, 'servicesStore']);
            Route::put('/services/{service}', [ApiAdminTaxonomyController::class, 'servicesUpdate']);
            Route::delete('/services/{service}', [ApiAdminTaxonomyController::class, 'servicesDestroy']);

            Route::get('/specialities', [ApiAdminTaxonomyController::class, 'specialitiesIndex']);
            Route::post('/specialities', [ApiAdminTaxonomyController::class, 'specialitiesStore']);
            Route::put('/specialities/{speciality}', [ApiAdminTaxonomyController::class, 'specialitiesUpdate']);
            Route::delete('/specialities/{speciality}', [ApiAdminTaxonomyController::class, 'specialitiesDestroy']);

            Route::get('/equipments', [ApiAdminTaxonomyController::class, 'equipmentsIndex']);
            Route::post('/equipments', [ApiAdminTaxonomyController::class, 'equipmentsStore']);
            Route::match(['put', 'post'], '/equipments/{equipment}', [ApiAdminTaxonomyController::class, 'equipmentsUpdate']);
            Route::delete('/equipments/{equipment}', [ApiAdminTaxonomyController::class, 'equipmentsDestroy']);
        });

        Route::get('/reports', [ApiAdminDashboardController::class, 'reportsIndex']);
        Route::patch('/reports/{report}/status', [ApiAdminDashboardController::class, 'updateReportStatus']);

        Route::get('/verifications', [ApiAdminDashboardController::class, 'verificationsIndex']);
        Route::patch('/verifications/{coachVerification}/status', [ApiAdminDashboardController::class, 'updateVerificationStatus']);

        Route::get('/communities', [ApiAdminDashboardController::class, 'communitiesIndex']);
        Route::post('/communities', [ApiAdminDashboardController::class, 'storeCommunity']);
        Route::match(['put', 'post'], '/communities/{community}', [ApiAdminDashboardController::class, 'updateCommunity']);
        Route::delete('/communities/{community}', [ApiAdminDashboardController::class, 'destroyCommunity']);
    });
});
