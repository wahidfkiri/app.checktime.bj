<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class PwaTest extends TestCase
{
    private const ROOT = __DIR__ . '/../../';

    public function test_le_manifeste_est_valide_et_ses_icones_existent(): void
    {
        $manifest = json_decode(file_get_contents(self::ROOT . 'public/manifest.json'), true, 512, JSON_THROW_ON_ERROR);

        $this->assertSame('standalone', $manifest['display']);
        $this->assertContains('maskable', array_column($manifest['icons'], 'purpose'));

        foreach ($manifest['icons'] as $icon) {
            [$width, $height] = getimagesize(self::ROOT . 'public' . $icon['src']);
            $this->assertSame($icon['sizes'], "{$width}x{$height}", $icon['src']);
        }
    }

    public function test_les_fichiers_du_mode_hors_connexion_existent(): void
    {
        $this->assertFileExists(self::ROOT . 'public/sw.js');
        $this->assertFileExists(self::ROOT . 'public/offline.html');
    }

    public function test_les_pages_chargent_l_application(): void
    {
        foreach (['layouts/app', 'auth/login'] as $view) {
            $html = file_get_contents(self::ROOT . "resources/views/{$view}.blade.php");
            $this->assertStringContainsString('<x-pwa-head />', $html, $view);
            $this->assertStringContainsString('<x-pwa-splash />', $html, $view);
        }
    }

    public function test_la_page_d_accueil_propose_l_installation(): void
    {
        $html = file_get_contents(self::ROOT . 'resources/views/welcome.blade.php');

        foreach (['downloads/Presencia-Entreprise.apk', 'images/app-mobile.webp'] as $file) {
            $this->assertStringContainsString("asset('{$file}')", $html);
            $this->assertFileExists(self::ROOT . 'public/' . $file);
        }
    }
}
