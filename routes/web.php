<?php

use App\Http\Controllers\ApiDocsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PendingActionController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\UploadController;
use App\Http\Middleware\EnsureOrganisationMember;
use App\Livewire\Organisations\AiTrainingSettings;
use App\Livewire\Organisations\BrandingSettings;
use App\Livewire\Organisations\CreateOrganisation;
use App\Livewire\Organisations\IntegrationSettings;
use App\Livewire\Organisations\Settings as OrganisationSettings;
use App\Livewire\Organisations\StaffSettings;
use App\Livewire\Organisations\UploadSettings;
use App\Models\Organisation;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('docs/postman', [ApiDocsController::class, 'postman'])->name('docs.postman');
Route::get('docs', [ApiDocsController::class, 'show'])->name('docs.index');
Route::get('docs/{page}', [ApiDocsController::class, 'show'])
    ->where('page', '[A-Za-z0-9-]+')
    ->name('docs.show');

// TEMPORARY: UI component demo. Delete after verification.
Route::view('component-demo', 'component-demo');

// Switch the interface language. Available to guests and members alike so the
// language can be changed from the auth screens too.
Route::get('locale/{locale}', [LocaleController::class, 'update'])->name('locale.update');

// Persist the selected appearance for the signed-in member.
Route::post('theme', [ThemeController::class, 'update'])->middleware('auth')->name('theme.update');

// Public, uuid-keyed upload previewing and downloading. Intentionally outside
// the auth group — the unguessable uuid is the access token.
Route::get('uploads/{upload:uuid}/preview', [UploadController::class, 'preview'])->name('uploads.preview');
Route::get('uploads/{upload:uuid}/download', [UploadController::class, 'download'])->name('uploads.download');

// Authenticated upload management.
Route::middleware('auth')->group(function () {
    Route::post('uploads', [UploadController::class, 'store'])->name('uploads.store');
    Route::delete('uploads/{upload:uuid}', [UploadController::class, 'destroy'])->name('uploads.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Onboarding: create the first (or an additional) organisation.
    Route::livewire('organisations/create', CreateOrganisation::class)->name('organisations.create');

    // Entry point after authentication — bounce to the current organisation
    // (or onboarding). Keeps a param-free `dashboard` route for redirects.
    Route::get('dashboard', [DashboardController::class, 'current'])->name('dashboard');

    // Organisation-scoped routes, keyed by the organisation slug.
    Route::middleware(EnsureOrganisationMember::class)
        ->prefix('{organisation}')
        ->group(function () {
            Route::get('dashboard', [DashboardController::class, 'index'])->name('organisation.dashboard');

            // Pending tasks awaiting the signed-in user.
            Route::get('pending-actions', [PendingActionController::class, 'index'])
                ->name('organisation.pending-actions.index');
            Route::delete('pending-actions/{pendingAction}', [PendingActionController::class, 'destroy'])
                ->name('organisation.pending-actions.destroy');

            // Organisation settings live under the sidebar settings layout, split
            // into General and Staff pages. The bare URL keeps the old route name
            // as a redirect to General for back-compat.
            Route::get('settings', fn (Organisation $organisation) => redirect()->route('organisation.settings.general', $organisation))
                ->name('organisation.settings');

            Route::livewire('settings/general', OrganisationSettings::class)->name('organisation.settings.general');

            Route::livewire('settings/branding', BrandingSettings::class)->name('organisation.settings.branding');

            Route::livewire('settings/integrations', IntegrationSettings::class)->name('organisation.settings.integrations');

            Route::livewire('settings/ai-training', AiTrainingSettings::class)->name('organisation.settings.ai-training');

            Route::livewire('settings/staff', StaffSettings::class)->name('organisation.settings.staff');

            Route::livewire('settings/uploads', UploadSettings::class)->name('organisation.settings.uploads');
        });
});

require __DIR__.'/settings.php';
