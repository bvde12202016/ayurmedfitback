<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use App\Models\Settings;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /**
     * Set up the test environment.
     *
     * Seeds a minimal Settings row before every test so that the
     * AppServiceProvider view composer (which calls Settings::first())
     * never receives null — preventing "Attempt to read property on null"
     * crashes across the entire test suite.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->ensureSettingsExist();
    }

    /**
     * Insert a bare-minimum settings row if the table is empty.
     * Uses firstOrCreate so it is idempotent and safe to call multiple times.
     */
    protected function ensureSettingsExist(): void
    {
        // Guard: only run when the DB connection is available (skips before migration)
        try {
            Settings::firstOrCreate(
                ['id' => 1],
                [
                    'title'                => 'AyurMedFit Test',
                    'short_des'            => 'Test site',
                    'description'          => 'Test description',
                    'logo'                 => null,
                    'photo'                => null,
                    'address'              => 'Test Address',
                    'phone'                => '0000000000',
                    'email'                => 'test@ayurmedfit.com',
                    'twitter'              => '#',
                    'facebook'             => '#',
                    'instagram'            => '#',
                    'linked_in'            => '#',
                    'marquee'              => 'Test marquee text',
                    'bottom_logo'          => null,
                    'banner_title'         => 'Test Banner',
                    'banner_highlight'     => 'Test Highlight',
                    'banner_link'          => '/',
                    'brand_image'          => null,
                    'health_image'         => null,
                    'dynamic_line'         => 'Free shipping test',
                    'google_client_id'     => null,
                    'google_client_secret' => null,
                    'google_redirect'      => null,
                    'razorpay_secret_key'  => null,
                    'razorpay_client_key'  => null,
                ]
            );
        } catch (\Exception $e) {
            // Silently skip if DB is not ready yet (e.g. very early bootstrap)
        }
    }
}
