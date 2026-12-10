<?php

use App\Http\Controllers\Admin\AboutContentController;
use App\Http\Controllers\Admin\AcademicProgramController;
use App\Http\Controllers\Admin\AdministrationContentController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\CareerServiceController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DirectoryController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\DownloadController;
use App\Http\Controllers\Admin\EmergencyController;
use App\Http\Controllers\Admin\EmergencyUnitController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\GuidanceCounselingServiceController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\InstitutionalOfficerController;
use App\Http\Controllers\Admin\HistoryContentController;
use App\Http\Controllers\Admin\MissionContentController;
use App\Http\Controllers\Admin\PresidentContentController;
use App\Http\Controllers\Admin\ResearchJournalController;
use App\Http\Controllers\Admin\QaServiceController;
use App\Http\Controllers\Admin\ScholarshipController;
use App\Http\Controllers\Admin\ScholarshipGranteeController;
use App\Http\Controllers\Admin\SupportServiceController;
use App\Http\Controllers\Admin\NavigationItemController;
use App\Http\Controllers\Admin\StudentModuleContentController;
use App\Http\Controllers\Admin\WorkAtBccController;
use App\Http\Controllers\Admin\AccessControlController;
use App\Http\Controllers\Admin\CourierPostController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Faculty\DashboardController as FacultyDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/history-mandate', [HomeController::class, 'historyMandate'])->name('history-mandate');
Route::get('/mission-vision', [HomeController::class, 'missionVision'])->name('mission-vision');
Route::get('/office-of-the-president', [HomeController::class, 'president'])->name('president');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/institutional-officers', [HomeController::class, 'institutionalOfficers'])->name('institutional-officers');
Route::get('/support-services', [HomeController::class, 'supportServices'])->name('support-services');
Route::get('/quality-assurance', [HomeController::class, 'qualityAssurance'])->name('quality-assurance');
Route::get('/emergency-response', [HomeController::class, 'emergencyResponse'])->name('emergency-response');
Route::get('/search', [HomeController::class, 'search'])->name('search');
Route::get('/chat', [HomeController::class, 'chat'])->middleware('throttle:30,1')->name('chat');
Route::get('/announcements', [HomeController::class, 'announcements'])->name('announcements');
Route::get('/career-development', [HomeController::class, 'careerDevelopment'])->name('career-development');
Route::get('/guidance-counseling', [HomeController::class, 'guidanceCounseling'])->name('guidance-counseling');
Route::get('/work-at-bcc', [HomeController::class, 'workAtBcc'])->name('work-at-bcc');
Route::get('/downloads', [HomeController::class, 'downloads'])->name('downloads');
Route::get('/directory', [HomeController::class, 'directory'])->name('directory');
Route::get('/academics', [HomeController::class, 'academics'])->name('academics');
Route::get('/academics/{program}', [HomeController::class, 'academicProgram'])->name('academic-program');
Route::get('/departments/{department}', [HomeController::class, 'department'])->name('department');
Route::get('/admission-requirements', [HomeController::class, 'admissionRequirements'])->name('admission-requirements');
Route::get('/community-extension-services', [HomeController::class, 'communityExtensionServices'])->name('community-extension-services');
Route::get('/local-government-linkages', [HomeController::class, 'localGovernmentLinkages'])->name('local-government-linkages');
Route::get('/student-payment', [HomeController::class, 'studentPayment'])->name('student-payment');
Route::get('/office-of-student-affairs', [HomeController::class, 'officeOfStudentAffairs'])->name('office-of-student-affairs');
Route::get('/student-organizations', [HomeController::class, 'studentOrganizations'])->name('student-organizations');
Route::get('/courier', [HomeController::class, 'bccChronicle'])->name('courier');
Route::redirect('/bcc-chronicle', '/courier');
Route::get('/college-yearbook', [HomeController::class, 'collegeYearbook'])->name('college-yearbook');
Route::get('/office-of-administration', [HomeController::class, 'officeOfAdministration'])->name('office-of-administration');
Route::get('/research-journal', [HomeController::class, 'researchJournal'])->name('research-journal');
Route::get('/research-journal/{researchJournal}', [HomeController::class, 'researchJournalShow'])->name('research-journal.show');
Route::get('/scholarship-programs', [HomeController::class, 'scholarshipPrograms'])->name('scholarship-programs');
Route::get('/scholarships/{scholarship}', [HomeController::class, 'scholarshipDetail'])->name('scholarship-detail');

// Authentication routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::get('/scholastech/student', [LoginController::class, 'scholastechStudent'])->name('scholastech.student');
Route::get('/scholastech/faculty', [LoginController::class, 'scholastechFaculty'])->name('scholastech.faculty');
Route::get('/grade-viewer', [LoginController::class, 'gradeViewer'])->name('grade-viewer');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard routes
Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware('auth');

// Admin routes
Route::middleware(['auth', 'role:Super Admin|Admin|Faculty|Student'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Hero Slides (Super Admin only)
    Route::middleware('role:Super Admin|Admin|Faculty|Student')->prefix('hero-slides')->name('hero-slides.')->group(function () {
        Route::get('/', [HeroSlideController::class, 'index'])->name('index');
        Route::get('/create', [HeroSlideController::class, 'create'])->name('create');
        Route::post('/', [HeroSlideController::class, 'store'])->name('store');
        Route::get('/{heroSlide}/edit', [HeroSlideController::class, 'edit'])->name('edit');
        Route::put('/{heroSlide}', [HeroSlideController::class, 'update'])->name('update');
        Route::post('/{heroSlide}/expire', [HeroSlideController::class, 'expire'])->name('expire');
        Route::delete('/{heroSlide}', [HeroSlideController::class, 'destroy'])->name('destroy');
    });

    // Announcements (Super Admin & Admin)
    Route::prefix('announcements')->name('announcements.')->group(function () {
        Route::get('/', [AnnouncementController::class, 'index'])->name('index');
        Route::get('/create', [AnnouncementController::class, 'create'])->name('create');
        Route::post('/', [AnnouncementController::class, 'store'])->name('store');
        Route::get('/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('edit');
        Route::put('/{announcement}', [AnnouncementController::class, 'update'])->name('update');
        Route::delete('/{announcement}', [AnnouncementController::class, 'destroy'])->name('destroy');
    });

    // Navigation (Super Admin only)
    Route::middleware('role:Super Admin')->prefix('navigation')->name('navigation.')->group(function () {
        Route::get('/', [NavigationItemController::class, 'index'])->name('index');
        Route::get('/student-modules', [NavigationItemController::class, 'studentModules'])->name('student-modules');
        Route::get('/create', [NavigationItemController::class, 'create'])->name('create');
        Route::post('/', [NavigationItemController::class, 'store'])->name('store');
        Route::get('/{navigationItem}/edit', [NavigationItemController::class, 'edit'])->name('edit');
        Route::put('/{navigationItem}', [NavigationItemController::class, 'update'])->name('update');
        Route::delete('/{navigationItem}', [NavigationItemController::class, 'destroy'])->name('destroy');
    });

    // Student Modules page content (Super Admin only)
    Route::middleware('role:Super Admin')->prefix('student-modules')->name('student-modules.')->group(function () {
        Route::get('/{key}/edit', [StudentModuleContentController::class, 'edit'])->name('edit');
        Route::put('/{key}', [StudentModuleContentController::class, 'update'])->name('update');
    });

    // Scholarship Programs (Super Admin only)
    Route::middleware('role:Super Admin|Admin|Faculty|Student')->prefix('scholarships')->name('scholarships.')->group(function () {
        Route::get('/', [ScholarshipController::class, 'index'])->name('index');
        Route::get('/create', [ScholarshipController::class, 'create'])->name('create');
        Route::post('/', [ScholarshipController::class, 'store'])->name('store');
        Route::get('/{scholarship}/edit', [ScholarshipController::class, 'edit'])->name('edit');
        Route::put('/{scholarship}', [ScholarshipController::class, 'update'])->name('update');
        Route::delete('/{scholarship}', [ScholarshipController::class, 'destroy'])->name('destroy');
        Route::get('/{scholarship}/grantees', [ScholarshipGranteeController::class, 'index'])->name('grantees');
        Route::post('/{scholarship}/grantees', [ScholarshipGranteeController::class, 'store'])->name('grantees.store');
        Route::post('/{scholarship}/grantees/import', [ScholarshipGranteeController::class, 'import'])->name('grantees.import');
        Route::delete('/{scholarship}/grantees/{grantee}', [ScholarshipGranteeController::class, 'destroy'])->name('grantees.destroy');
    });

    // Office of Administration content (Super Admin only)
    Route::middleware('role:Super Admin|Admin|Faculty|Student')->prefix('administration')->name('administration.')->group(function () {
        Route::get('/', [AdministrationContentController::class, 'edit'])->name('edit');
        Route::put('/', [AdministrationContentController::class, 'update'])->name('update');
    });

    // BCC Research Journal (Super Admin only)
    Route::middleware('role:Super Admin|Admin|Faculty|Student')->prefix('research-journals')->name('research-journals.')->group(function () {
        Route::get('/', [ResearchJournalController::class, 'index'])->name('index');
        Route::get('/create', [ResearchJournalController::class, 'create'])->name('create');
        Route::post('/', [ResearchJournalController::class, 'store'])->name('store');
        Route::get('/{researchJournal}/edit', [ResearchJournalController::class, 'edit'])->name('edit');
        Route::put('/{researchJournal}', [ResearchJournalController::class, 'update'])->name('update');
        Route::delete('/{researchJournal}', [ResearchJournalController::class, 'destroy'])->name('destroy');
    });

    // The Courier posts (Super Admin only, max 10 photos per post)
    Route::middleware('role:Super Admin|Admin|Faculty|Student')->prefix('courier-posts')->name('courier-posts.')->group(function () {
        Route::get('/', [CourierPostController::class, 'index'])->name('index');
        Route::post('/', [CourierPostController::class, 'store'])->name('store');
        Route::put('/{courierPost}', [CourierPostController::class, 'update'])->name('update');
        Route::delete('/{courierPost}', [CourierPostController::class, 'destroy'])->name('destroy');
        Route::delete('/{courierPost}/photos/{photo}', [CourierPostController::class, 'destroyPhoto'])->name('photo.destroy');
    });

    // User Access Control (Super Admin only)
    Route::middleware('role:Super Admin')->prefix('access-control')->name('access-control.')->group(function () {
        Route::get('/', [AccessControlController::class, 'index'])->name('index');
        Route::post('/tp-users', [AccessControlController::class, 'storeTpUser'])->name('tp-users.store');
        Route::delete('/tp-users/{tpUser}', [AccessControlController::class, 'destroyTpUser'])->name('tp-users.destroy');
        Route::post('/sync', [AccessControlController::class, 'sync'])->name('sync');
        Route::get('/preview', [AccessControlController::class, 'preview'])->name('preview');
        Route::post('/', [AccessControlController::class, 'update'])->name('update');
    });

    // About Page content (Super Admin only)
    Route::middleware('role:Super Admin|Admin|Faculty|Student')->prefix('about')->name('about.')->group(function () {
        Route::get('/', [AboutContentController::class, 'edit'])->name('edit');
        Route::put('/', [AboutContentController::class, 'update'])->name('update');
    });

    // History & Mandate content (Super Admin only)
    Route::middleware('role:Super Admin|Admin|Faculty|Student')->prefix('history')->name('history.')->group(function () {
        Route::get('/', [HistoryContentController::class, 'edit'])->name('edit');
        Route::put('/', [HistoryContentController::class, 'update'])->name('update');
    });

    // Mission & Vision content (Super Admin only)
    Route::middleware('role:Super Admin|Admin|Faculty|Student')->prefix('mission')->name('mission.')->group(function () {
        Route::get('/', [MissionContentController::class, 'edit'])->name('edit');
        Route::put('/{mission}', [MissionContentController::class, 'update'])->name('update');
    });

    // College President content (Super Admin only)
    Route::middleware('role:Super Admin|Admin|Faculty|Student')->prefix('president')->name('president.')->group(function () {
        Route::get('/', [PresidentContentController::class, 'edit'])->name('edit');
        Route::put('/', [PresidentContentController::class, 'update'])->name('update');
    });

    // Institutional Officers (Super Admin only)
    Route::middleware('role:Super Admin|Admin|Faculty|Student')->prefix('officers')->name('officers.')->group(function () {
        Route::get('/', [InstitutionalOfficerController::class, 'index'])->name('index');
        Route::get('/create', [InstitutionalOfficerController::class, 'create'])->name('create');
        Route::post('/', [InstitutionalOfficerController::class, 'store'])->name('store');
        Route::get('/{officer}/edit', [InstitutionalOfficerController::class, 'edit'])->name('edit');
        Route::put('/{officer}', [InstitutionalOfficerController::class, 'update'])->name('update');
        Route::delete('/{officer}', [InstitutionalOfficerController::class, 'destroy'])->name('destroy');
    });

    // Institutional Support Services (Super Admin only)
    Route::middleware('role:Super Admin|Admin|Faculty|Student')->prefix('services')->name('services.')->group(function () {
        Route::get('/', [SupportServiceController::class, 'index'])->name('index');
        Route::get('/create', [SupportServiceController::class, 'create'])->name('create');
        Route::post('/', [SupportServiceController::class, 'store'])->name('store');
        Route::get('/{service}/edit', [SupportServiceController::class, 'edit'])->name('edit');
        Route::put('/{service}', [SupportServiceController::class, 'update'])->name('update');
        Route::delete('/{service}', [SupportServiceController::class, 'destroy'])->name('destroy');
    });

    // Quality Assurance (Super Admin only)
    Route::middleware('role:Super Admin|Admin|Faculty|Student')->prefix('qa')->name('qa.')->group(function () {
        Route::get('/', [QaServiceController::class, 'index'])->name('index');
        Route::get('/create', [QaServiceController::class, 'create'])->name('create');
        Route::post('/', [QaServiceController::class, 'store'])->name('store');
        Route::get('/{service}/edit', [QaServiceController::class, 'edit'])->name('edit');
        Route::put('/{service}', [QaServiceController::class, 'update'])->name('update');
        Route::delete('/{service}', [QaServiceController::class, 'destroy'])->name('destroy');
    });

    // Chatbot FAQs (Super Admin only)
    Route::middleware('role:Super Admin')->prefix('faqs')->name('faqs.')->group(function () {
        Route::get('/', [FaqController::class, 'index'])->name('index');
        Route::get('/create', [FaqController::class, 'create'])->name('create');
        Route::post('/', [FaqController::class, 'store'])->name('store');
        Route::get('/{faq}/edit', [FaqController::class, 'edit'])->name('edit');
        Route::put('/{faq}', [FaqController::class, 'update'])->name('update');
        Route::delete('/{faq}', [FaqController::class, 'destroy'])->name('destroy');
    });

    // Emergency Response (Super Admin only)
    Route::middleware('role:Super Admin|Admin|Faculty|Student')->prefix('emergency')->name('emergency.')->group(function () {
        Route::get('/', [EmergencyController::class, 'index'])->name('index');
        Route::put('/advisory', [EmergencyController::class, 'updateAdvisory'])->name('advisory.update');
        Route::get('/units/create', [EmergencyUnitController::class, 'create'])->name('units.create');
        Route::post('/units', [EmergencyUnitController::class, 'store'])->name('units.store');
        Route::get('/units/{unit}/edit', [EmergencyUnitController::class, 'edit'])->name('units.edit');
        Route::put('/units/{unit}', [EmergencyUnitController::class, 'update'])->name('units.update');
        Route::delete('/units/{unit}', [EmergencyUnitController::class, 'destroy'])->name('units.destroy');
    });

    // Career Development (Super Admin only)
    Route::middleware('role:Super Admin|Admin|Faculty|Student')->prefix('career-services')->name('career-services.')->group(function () {
        Route::get('/', [CareerServiceController::class, 'index'])->name('index');
        Route::get('/create', [CareerServiceController::class, 'create'])->name('create');
        Route::post('/', [CareerServiceController::class, 'store'])->name('store');
        Route::get('/{service}/edit', [CareerServiceController::class, 'edit'])->name('edit');
        Route::put('/{service}', [CareerServiceController::class, 'update'])->name('update');
        Route::delete('/{service}', [CareerServiceController::class, 'destroy'])->name('destroy');
    });

    // Guidance & Counseling (Super Admin only)
    Route::middleware('role:Super Admin|Admin|Faculty|Student')->prefix('guidance-services')->name('guidance-services.')->group(function () {
        Route::get('/', [GuidanceCounselingServiceController::class, 'index'])->name('index');
        Route::get('/create', [GuidanceCounselingServiceController::class, 'create'])->name('create');
        Route::post('/', [GuidanceCounselingServiceController::class, 'store'])->name('store');
        Route::get('/{service}/edit', [GuidanceCounselingServiceController::class, 'edit'])->name('edit');
        Route::put('/{service}', [GuidanceCounselingServiceController::class, 'update'])->name('update');
        Route::delete('/{service}', [GuidanceCounselingServiceController::class, 'destroy'])->name('destroy');
    });

    // Work at BCC (Super Admin only)
    Route::middleware('role:Super Admin|Admin|Faculty|Student')->prefix('work-at-bcc')->name('work-at-bcc.')->group(function () {
        Route::get('/', [WorkAtBccController::class, 'index'])->name('index');
        Route::get('/create', [WorkAtBccController::class, 'create'])->name('create');
        Route::post('/', [WorkAtBccController::class, 'store'])->name('store');
        Route::get('/{workAtBcc}/edit', [WorkAtBccController::class, 'edit'])->name('edit');
        Route::put('/{workAtBcc}', [WorkAtBccController::class, 'update'])->name('update');
        Route::delete('/{workAtBcc}', [WorkAtBccController::class, 'destroy'])->name('destroy');
    });

    // Downloads (Super Admin only)
    Route::middleware('role:Super Admin|Admin|Faculty|Student')->prefix('downloads')->name('downloads.')->group(function () {
        Route::get('/', [DownloadController::class, 'index'])->name('index');
        Route::get('/create', [DownloadController::class, 'create'])->name('create');
        Route::post('/', [DownloadController::class, 'store'])->name('store');
        Route::get('/{download}/edit', [DownloadController::class, 'edit'])->name('edit');
        Route::put('/{download}', [DownloadController::class, 'update'])->name('update');
        Route::delete('/{download}', [DownloadController::class, 'destroy'])->name('destroy');
    });

    // Directory (Super Admin only)
    Route::middleware('role:Super Admin|Admin|Faculty|Student')->prefix('directory')->name('directory.')->group(function () {
        Route::get('/', [DirectoryController::class, 'index'])->name('index');
        Route::get('/create', [DirectoryController::class, 'create'])->name('create');
        Route::post('/', [DirectoryController::class, 'store'])->name('store');
        Route::get('/{item}/edit', [DirectoryController::class, 'edit'])->name('edit');
        Route::put('/{item}', [DirectoryController::class, 'update'])->name('update');
        Route::delete('/{item}', [DirectoryController::class, 'destroy'])->name('destroy');
    });

    // Academic Programs (Super Admin only)
    Route::middleware('role:Super Admin|Admin|Faculty|Student')->prefix('academic-programs')->name('academic-programs.')->group(function () {
        Route::get('/', [AcademicProgramController::class, 'index'])->name('index');
        Route::get('/create', [AcademicProgramController::class, 'create'])->name('create');
        Route::post('/', [AcademicProgramController::class, 'store'])->name('store');
        Route::get('/{program}/edit', [AcademicProgramController::class, 'edit'])->name('edit');
        Route::put('/{program}', [AcademicProgramController::class, 'update'])->name('update');
        Route::delete('/{program}', [AcademicProgramController::class, 'destroy'])->name('destroy');
    });

    // Departments
    Route::middleware('role:Super Admin|Admin|Faculty|Student')->prefix('departments')->name('departments.')->scopeBindings()->group(function () {
        Route::get('/', [DepartmentController::class, 'index'])->name('index');
        Route::get('/create', [DepartmentController::class, 'create'])->name('create');
        Route::post('/', [DepartmentController::class, 'store'])->name('store');
        Route::get('/{department}/edit', [DepartmentController::class, 'edit'])->name('edit');
        Route::put('/{department}', [DepartmentController::class, 'update'])->name('update');
        Route::delete('/{department}', [DepartmentController::class, 'destroy'])->name('destroy');
        // Posters
        Route::post('/{department}/posters', [DepartmentController::class, 'storePoster'])->name('posters.store');
        Route::put('/{department}/posters/{poster}', [DepartmentController::class, 'updatePoster'])->name('posters.update');
        Route::delete('/{department}/posters/{poster}', [DepartmentController::class, 'destroyPoster'])->name('posters.destroy');
        // Achievements
        Route::post('/{department}/achievements', [DepartmentController::class, 'storeAchievement'])->name('achievements.store');
        Route::put('/{department}/achievements/{achievement}', [DepartmentController::class, 'updateAchievement'])->name('achievements.update');
        Route::delete('/{department}/achievements/{achievement}', [DepartmentController::class, 'destroyAchievement'])->name('achievements.destroy');
    });
});

// Faculty routes
Route::middleware(['auth', 'role:Faculty'])->prefix('faculty')->name('faculty.')->group(function () {
    Route::get('/dashboard', [FacultyDashboardController::class, 'index'])->name('dashboard');
});

// Student routes
Route::middleware(['auth', 'role:Student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
});
