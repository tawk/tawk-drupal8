<?php

namespace Drupal\Tests\tawk_to\Kernel;

use Drupal\KernelTests\KernelTestBase;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Smoke test that the module installs and registers its routes and config.
 *
 * @group tawk_to
 */
#[RunTestsInSeparateProcesses]
class InstallTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system', 'user', 'tawk_to'];

  /**
   * Tests that the module installs with its routes and default config.
   */
  public function testInstall(): void {
    $this->installConfig(['tawk_to']);
    $this->assertNotNull(\Drupal::config('tawk_to.settings'));
    $provider = \Drupal::service('router.route_provider');
    foreach (['settings', 'widget', 'set_widget', 'remove_widget'] as $name) {
      $this->assertNotNull($provider->getRouteByName('tawk_to.' . $name));
    }
  }

}
