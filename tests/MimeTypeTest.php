<?php

namespace Bayfront\MimeTypes\Tests;

use Bayfront\MimeTypes\MimeType;
use PHPUnit\Framework\TestCase;

class MimeTypeTest extends TestCase
{

    protected function tearDown(): void
    {
        MimeType::resetMimeTypes();
    }

    /*
     * getMimeTypes
     */

    public function testMimeTypesAreValid(): void
    {

        $types = MimeType::getMimeTypes();

        $this->assertNotEmpty($types);

        foreach ($types as $extension => $type) {
            $this->assertSame(strtolower((string)$extension), (string)$extension);
            $this->assertMatchesRegularExpression('/^[a-z0-9]+\/[a-z0-9][a-z0-9.+\-]*$/i', $type, (string)$extension);
        }

    }

    public function testMimeTypesAreSorted(): void
    {

        $extensions = array_map('strval', array_keys(MimeType::getMimeTypes()));
        $sorted = $extensions;
        sort($sorted, SORT_STRING);

        $this->assertSame($sorted, $extensions);

    }

    /*
     * addMimeType / resetMimeTypes
     */

    public function testAddMimeType(): void
    {

        MimeType::addMimeType([
            'acgi' => 'text/html',
            'jpg' => 'image/custom'
        ]);

        $this->assertSame('text/html', MimeType::fromExtension('acgi'));
        $this->assertSame('image/custom', MimeType::fromFile('photo.jpg'));

    }

    public function testAddMimeTypeNormalizesKeys(): void
    {

        MimeType::addMimeType([
            'MKA' => 'audio/x-matroska',
            '.Abc' => 'application/x-abc'
        ]);

        $this->assertSame('audio/x-matroska', MimeType::fromFile('clip.mka'));
        $this->assertSame('application/x-abc', MimeType::fromFile('file.ABC'));

    }

    public function testAddMimeTypeKeepsNumericKeys(): void
    {

        $count = count(MimeType::getMimeTypes());

        MimeType::addMimeType(['264' => 'video/h264']);

        $this->assertSame('video/h264', MimeType::fromExtension('264'));
        $this->assertSame('video/h264', MimeType::fromFile('clip.264'));
        $this->assertArrayNotHasKey(0, MimeType::getMimeTypes());
        $this->assertCount($count + 1, MimeType::getMimeTypes());

    }

    public function testResetMimeTypes(): void
    {

        $defaults = MimeType::getMimeTypes();

        MimeType::addMimeType(['acgi' => 'text/html', 'jpg' => 'image/custom']);
        MimeType::resetMimeTypes();

        $this->assertSame($defaults, MimeType::getMimeTypes());

    }

    /*
     * getExtension
     */

    /**
     * @return array<string, array{string, string}>
     */
    public static function extensionProvider(): array
    {
        return [
            'simple' => ['pretty-photo.jpg', 'jpg'],
            'uppercase' => ['photo.JPG', 'jpg'],
            'multiple periods' => ['archive.tar.gz', 'gz'],
            'no extension' => ['README', ''],
            'trailing period' => ['file.', ''],
            'empty' => ['', ''],
            'dotfile' => ['.htaccess', 'htaccess'],
            'path' => ['/var/www/site.v2/index.php', 'php'],
            'period in directory' => ['/var/www/site.v2/README', ''],
            'windows path' => ['C:\\files.d\\report.PDF', 'pdf'],
            'period in windows directory' => ['C:\\files.d\\report', ''],
            'trailing slash' => ['dir.d/', ''],
            'multibyte' => ['фото.png', 'png'],
        ];
    }

    /**
     * @dataProvider extensionProvider
     */
    public function testGetExtension(string $file, string $expected): void
    {
        $this->assertSame($expected, MimeType::getExtension($file));
    }

    /*
     * hasExtension
     */

    public function testHasExtension(): void
    {
        $this->assertTrue(MimeType::hasExtension('jpg', 'pretty-photo.jpg'));
        $this->assertTrue(MimeType::hasExtension('JPG', 'pretty-photo.jpg'));
        $this->assertTrue(MimeType::hasExtension('.jpg', 'pretty-photo.JPG'));
        $this->assertTrue(MimeType::hasExtension('', 'README'));
        $this->assertFalse(MimeType::hasExtension('png', 'pretty-photo.jpg'));
        $this->assertFalse(MimeType::hasExtension('jpg', 'photo.jpg/README'));
    }

    public function testHasExtensionIsStrict(): void
    {
        $this->assertFalse(MimeType::hasExtension('10', 'file.1e1'));
        $this->assertFalse(MimeType::hasExtension('0', 'file.00'));
    }

    /*
     * fromExtension
     */

    public function testFromExtension(): void
    {
        $this->assertSame('image/jpeg', MimeType::fromExtension('jpg'));
        $this->assertSame('image/jpeg', MimeType::fromExtension('JPG'));
        $this->assertSame('image/jpeg', MimeType::fromExtension('.jpg'));
        $this->assertSame('audio/midi', MimeType::fromExtension('mid'));
        $this->assertSame('application/manifest+json', MimeType::fromExtension('webmanifest'));
        $this->assertSame('application/manifest+json', MimeType::fromExtension('webmainifest'));
    }

    public function testFromExtensionDefault(): void
    {
        $this->assertSame('application/octet-stream', MimeType::fromExtension('unknown'));
        $this->assertSame('text/plain', MimeType::fromExtension('unknown', 'text/plain'));
        $this->assertSame('application/octet-stream', MimeType::fromExtension(''));
    }

    /*
     * fromFile
     */

    public function testFromFile(): void
    {
        $this->assertSame('image/jpeg', MimeType::fromFile('pretty-photo.jpg'));
        $this->assertSame('image/png', MimeType::fromFile('/path/to/IMAGE.PNG'));
        $this->assertSame('application/gzip', MimeType::fromFile('archive.tar.gz'));
        $this->assertSame('application/manifest+json', MimeType::fromFile('site.webmanifest'));
    }

    public function testFromFileDefault(): void
    {
        $this->assertSame('application/octet-stream', MimeType::fromFile('README'));
        $this->assertSame('text/plain', MimeType::fromFile('README', 'text/plain'));
        $this->assertSame('text/plain', MimeType::fromFile('site.v2/README', 'text/plain'));
    }

}
