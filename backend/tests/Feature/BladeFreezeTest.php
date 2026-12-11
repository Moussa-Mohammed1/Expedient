<?php

namespace Tests\Feature;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Tests\TestCase;

class BladeFreezeTest extends TestCase
{
    /**
     * Frozen legacy Blade views during the Vue 3 SPA transition.
     *
     * Deletions are permitted as views are sunset; new Blade files are blocked.
     */
    private const FROZEN_BLADE_VIEWS = [
        'admin/communities/index.blade.php',
        'admin/dashboard/index.blade.php',
        'admin/management/equipments/index.blade.php',
        'admin/management/index.blade.php',
        'admin/management/services/index.blade.php',
        'admin/management/specialities/index.blade.php',
        'admin/management/sports/index.blade.php',
        'admin/reports/index.blade.php',
        'admin/users/index.blade.php',
        'admin/users/partials/assignRole-modal.blade.php',
        'admin/users/partials/suspend-modal.blade.php',
        'admin/users/partials/unassignRole-modal.blade.php',
        'admin/verifications/index.blade.php',
        'admin/verifications/partials/reject-modal.blade.php',
        'auth/login.blade.php',
        'auth/register.blade.php',
        'coach/opinions/index.blade.php',
        'coach/opinions/partials/report-modal.blade.php',
        'coach/salle/create.blade.php',
        'coach/salle/edit.blade.php',
        'coach/salle/index.blade.php',
        'coach/salle/partials/equipments.blade.php',
        'coach/salle/partials/media.blade.php',
        'coach/salle/partials/opening-hours.blade.php',
        'coach/specialities/index.blade.php',
        'components/app-logo.blade.php',
        'components/coach-badge.blade.php',
        'components/notification-popup.blade.php',
        'components/profile-icon.blade.php',
        'layouts/adminSidebar.blade.php',
        'layouts/assets.blade.php',
        'layouts/coachNavbar.blade.php',
        'layouts/guestNavbar.blade.php',
        'layouts/header.blade.php',
        'profile/edit.blade.php',
        'profile/show.blade.php',
        'suspended.blade.php',
        'trainee/coaches/index.blade.php',
        'trainee/coaches/show.blade.php',
        'trainee/communities/create.blade.php',
        'trainee/communities/index.blade.php',
        'trainee/communities/posts/create.blade.php',
        'trainee/communities/posts/edit.blade.php',
        'trainee/communities/posts/show.blade.php',
        'trainee/communities/show.blade.php',
        'trainee/explore/explore.blade.php',
        'trainee/favoris/index.blade.php',
        'trainee/home/home.blade.php',
        'trainee/reports/index.blade.php',
        'trainee/salles/index.blade.php',
        'trainee/salles/show.blade.php',
        'welcome.blade.php',
    ];

    public function test_no_new_blade_views_are_added_while_blade_ui_is_frozen(): void
    {
        $viewsPath = resource_path('views');
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($viewsPath, RecursiveDirectoryIterator::SKIP_DOTS)
        );

        $currentViews = [];
        foreach ($iterator as $file) {
            if (! $file->isFile() || ! str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            $relativePath = str_replace('\\', '/', substr($file->getPathname(), strlen($viewsPath) + 1));
            if (str_starts_with($relativePath, 'vendor/')) {
                continue;
            }

            $currentViews[] = $relativePath;
        }

        $newViews = array_values(array_diff($currentViews, self::FROZEN_BLADE_VIEWS));

        $this->assertSame(
            [],
            $newViews,
            'Blade views are frozen; build new UI in frontend/src/views/ instead of adding new .blade.php files.'
        );
    }
}
