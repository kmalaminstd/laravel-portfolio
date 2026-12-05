<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TechStackController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\ChallengeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MyInfoController;
use App\Http\Controllers\ProcessController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\MediaLibraryController;
use App\Http\Controllers\SeoSettingsController;
use App\Http\Controllers\SecurityController;
use App\Http\Controllers\SocialLinkController;
use App\Http\Controllers\CertificationController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\SubscriberController;
use Illuminate\Support\Facades\Route;

Route::controller(HomeController::class)->group(function(){
    Route::get('/', 'home');
    Route::get('/services', 'services');
    Route::get('/projects', 'projects');
    Route::get('/contact', 'contact');
});

Route::controller(ContactController::class)->group(function(){
    Route::post('/contact', 'create');
});

Route::controller(SessionController::class)->group(function(){
    Route::get('/login', 'login')->middleware('guest')->name('login');
    Route::post('/login', 'create')->middleware('guest');
    Route::post('/logout', 'logout')->middleware('auth');
});

Route::controller(ProjectController::class)->group(function(){
    Route::get('/project/{project}', 'details');
});

Route::controller(ArticleController::class)->group(function(){
    Route::get('/article', 'publicIndex');
    Route::get('/article/{article:slug}', 'publicShow');
});

Route::controller(SubscriberController::class)->group(function(){
    Route::post('/subscribe', 'store');
});

Route::group(['prefix' => 'admin', 'middleware' => ['auth','admin']], function(){

    Route::controller(AdminController::class)->group(function(){
        Route::get('/', 'dashboard');
        Route::get('/category', 'category');
        Route::get('/project', 'project');
        Route::get('/seo', 'seo');
        Route::get('/tech-stack', 'techStack');
        Route::get('/messages', 'messages');
        Route::get('/general', 'general');
    });

    Route::controller(CategoryController::class)->group(function(){
        Route::post('/category', 'create');
        Route::get('/category/{category}/edit', 'edit');
        Route::patch('/category/{category}/update', 'update');
        Route::delete('/category/{category}/delete', 'destroy');
    });

    Route::controller(TechStackController::class)->group(function(){
        Route::post('/tech-stack', 'create');
        Route::get('/tech-stack/{techstack}/edit', 'edit');
        Route::patch('/tech-stack/{techstack}/update', 'update');
        Route::delete('/tech-stack/{techstack}/delete', 'delete');
    });

    Route::controller(ProjectController::class)->group(function(){
        Route::post('/project', 'create');
        Route::post('/project/images/{project}/add-multiple', 'addImages');
        Route::delete('/project/image/{projectmedia}/delete', 'deleleImage');
        Route::get('/project/{project}/edit', 'edit');
        Route::patch('/project/{project}/update', 'update');
        Route::delete('/project/{project}/delete', 'destroy');
    });

    Route::controller(FeatureController::class)->group(function(){
        Route::post("/feature/{project}", 'create');
        Route::delete("/feature/{feature}/delete", 'destroy');
    });

    Route::controller(ProcessController::class)->group(function(){
        Route::post("/process/{project}", 'create');
        Route::delete("/process/{process}/delete", 'destroy');
    });

    Route::controller(ChallengeController::class)->group(function(){
        Route::post("/challenge/{project}", 'create');
        Route::delete("/challenge/{challenge}/delete", 'destroy');
    });

    Route::controller(MyInfoController::class)->group(function(){
        Route::post('/general', 'create');
    });

    Route::controller(SeoSettingsController::class)->group(function(){
        Route::post('/seo', 'store');
    });

    Route::controller(ExperienceController::class)->group(function () {
        Route::get('/experience', 'index');
        Route::get('/experience/create', 'create');
        Route::post('/experience', 'store');
        Route::get('/experience/{experience}/edit', 'edit');
        Route::put('/experience/{experience}', 'update');
        Route::delete('/experience/{experience}', 'destroy');
    });

    Route::controller(EducationController::class)->group(function () {
        Route::get('/education', 'index');
        Route::get('/education/create', 'create');
        Route::post('/education', 'store');
        Route::get('/education/{education}/edit', 'edit');
        Route::put('/education/{education}', 'update');
        Route::delete('/education/{education}', 'destroy');
    });

    Route::controller(CertificationController::class)->group(function () {
        Route::get('/certification', 'index');
        Route::get('/certification/create', 'create');
        Route::post('/certification', 'store');
        Route::get('/certification/{certification}/edit', 'edit');
        Route::put('/certification/{certification}', 'update');
        Route::delete('/certification/{certification}', 'destroy');
    });

    Route::controller(ServiceController::class)->group(function () {
        Route::get('/service', 'index');
        Route::get('/service/create', 'create');
        Route::post('/service', 'store');
        Route::get('/service/{service}/edit', 'edit');
        Route::put('/service/{service}', 'update');
        Route::delete('/service/{service}', 'destroy');
    });

    Route::controller(TestimonialController::class)->group(function () {
        Route::get('/testimonial', 'index');
        Route::get('/testimonial/create', 'create');
        Route::post('/testimonial', 'store');
        Route::get('/testimonial/{testimonial}/edit', 'edit');
        Route::put('/testimonial/{testimonial}', 'update');
        Route::delete('/testimonial/{testimonial}', 'destroy');
    });

    Route::controller(ArticleController::class)->group(function () {
        Route::get('/article', 'index');
        Route::get('/article/create', 'create');
        Route::post('/article', 'store');
        Route::get('/article/{article}/edit', 'edit');
        Route::put('/article/{article}', 'update');
        Route::delete('/article/{article}', 'destroy');
    });

    Route::controller(ContactController::class)->group(function(){
        Route::delete('/contact/{contact}/delete', 'destroy');
        Route::patch('/contact/{contact}/read', 'markRead');
        Route::patch('/contact/{contact}/unread', 'markUnread');
        Route::post('/contact/mark-all-read', 'markAllRead');
    });

    Route::controller(MediaController::class)->group(function(){
        Route::post('/media/upload', 'store');
        Route::delete('/media/{projectMedia}/delete', 'destroy');
        Route::patch('/media/reorder', 'reorder');
    });

    Route::controller(SubscriberController::class)->group(function(){
        Route::get('/subscriber', 'index');
        Route::delete('/subscriber/{subscriber}', 'destroy');
    });

    Route::controller(MediaLibraryController::class)->group(function(){
        Route::get('/media-library', 'index');
        Route::post('/media-library', 'store');
        Route::delete('/media-library/{media}', 'destroy');
    });

    Route::controller(AnalyticsController::class)->group(function(){
        Route::get('/analytics', 'index');
    });

    Route::controller(SocialLinkController::class)->group(function(){
        Route::get('/social-links', 'index');
        Route::post('/social-links', 'store');
        Route::get('/social-links/{socialLink}/edit', 'edit');
        Route::put('/social-links/{socialLink}', 'update');
        Route::delete('/social-links/{socialLink}', 'destroy');
    });

    Route::controller(SecurityController::class)->group(function(){
        Route::get('/security', 'index');
        Route::post('/security/password', 'updatePassword');
        Route::post('/security/sessions/revoke', 'revokeSessions');
        Route::post('/security/session/{session}/revoke', 'revokeSession');
    });

});