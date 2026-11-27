<?php

declare(strict_types=1);

namespace Msstc4Symfony\TracingBundle\Test\Unit\Resources;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;

#[CoversNothing]
final class ServicesConfigTest extends TestCase
{
    private const ROOT = __DIR__ . '/../../..';

    private const SOURCE_NAMESPACE = 'Msstc4Symfony\\TracingBundle\\';

    /**
     * Class names in the example configs must survive moves: a stale one fails only in the user's app.
     * Checked by file, not by loading: the Messenger and Sentry classes need libraries this suite may run without.
     */
    public function testEveryClassNamedInTheExampleConfigsExists(): void
    {
        $names = [];
        $files = glob(self::ROOT . '/doc/*.yaml');
        foreach ($files === false ? [] : $files as $file) {
            preg_match_all('/Msstc4Symfony\\\\TracingBundle\\\\[\\\\A-Za-z0-9]+/', (string) file_get_contents($file), $matches);
            $names = [...$names, ...$matches[0]];
        }

        self::assertNotEmpty($names);
        foreach ($names as $name) {
            $file = self::ROOT . '/src/' . str_replace('\\', '/', substr($name, strlen(self::SOURCE_NAMESPACE))) . '.php';
            self::assertFileExists($file, $name);
        }
    }
}
