<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Tests;

use Initearth\ThinkUeditor\Support\Catcher;
use Initearth\ThinkUeditor\Support\Config;
use Initearth\ThinkUeditor\Support\LocalStorage;

final class CatcherTest extends TestCase
{
    public function testDisabledByDefault(): void
    {
        [, , , $catcher] = $this->makeServices();

        $result = $catcher->fetch('http://93.184.216.34/a.png');

        self::assertSame('未开启远程图片抓取', $result['state']);
        self::assertSame('http://93.184.216.34/a.png', $result['source']);
    }

    public function testRejectsInvalidUrls(): void
    {
        [, , , $catcher] = $this->makeServices(['catcher' => ['enable' => true]]);
        $urls = [
            'file:///etc/passwd',
            'gopher://93.184.216.34/1',
            'http://user:pass@93.184.216.34/a.png',
            'http://93.184.216.34:99999/a.png',
        ];

        foreach ($urls as $url) {
            self::assertSame('图片地址不合法', $catcher->fetch($url)['state'], $url);
        }
    }

    public function testRejectsPrivateAndReservedIps(): void
    {
        [, , , $catcher] = $this->makeServices(['catcher' => ['enable' => true]]);
        $urls = [
            'http://127.0.0.1/a.png',
            'http://10.0.0.1/a.png',
            'http://192.168.1.1/a.png',
            'http://169.254.169.254/latest/meta-data',
            'http://[::1]/a.png',
        ];

        foreach ($urls as $url) {
            self::assertSame('禁止抓取内网地址', $catcher->fetch($url)['state'], $url);
        }
    }

    public function testBlocksRedirectToPrivateAddress(): void
    {
        $catcher = $this->makeStubCatcher([
            ['body' => null, 'status' => 302, 'content_type' => '', 'location' => 'http://127.0.0.1/secret', 'too_large' => false],
        ]);

        self::assertSame('禁止抓取内网地址', $catcher->fetch('http://93.184.216.34/start.png')['state']);
    }

    public function testRejectsDisallowedContentTypeAndInvalidImage(): void
    {
        $catcher = $this->makeStubCatcher([
            ['body' => 'content', 'status' => 200, 'content_type' => 'text/html', 'location' => null, 'too_large' => false],
            ['body' => '<?php echo 1;', 'status' => 200, 'content_type' => 'image/png', 'location' => null, 'too_large' => false],
        ]);

        self::assertSame('图片类型不允许', $catcher->fetch('http://93.184.216.34/a.png')['state']);
        self::assertSame('文件不是有效的图片', $catcher->fetch('http://93.184.216.34/b.png')['state']);
    }

    public function testAbortsOversizedResponse(): void
    {
        $catcher = $this->makeStubCatcher([
            ['body' => null, 'status' => 200, 'content_type' => '', 'location' => null, 'too_large' => true],
        ]);

        self::assertSame('文件大小超出限制', $catcher->fetch('http://93.184.216.34/big.png')['state']);
    }

    public function testSavesValidImageWithSource(): void
    {
        $png = $this->samplePng();
        $catcher = $this->makeStubCatcher([
            ['body' => $png, 'status' => 200, 'content_type' => 'image/png; charset=binary', 'location' => null, 'too_large' => false],
        ]);
        $source = 'http://93.184.216.34/photo.png';

        $result = $catcher->fetch($source);

        self::assertSame('SUCCESS', $result['state']);
        self::assertSame($source, $result['source']);
        self::assertStringContainsString('/ueditor/image/', $result['url']);
        self::assertFileExists($this->tempDir . $result['url']);
    }

    /** @param list<array<string, mixed>> $responses */
    private function makeStubCatcher(array $responses): StubCatcher
    {
        [$config, $storage] = $this->makeServices(['catcher' => ['enable' => true]]);

        return new StubCatcher($config, $storage, $responses);
    }
}

final class StubCatcher extends Catcher
{
    /** @param list<array<string, mixed>> $responses */
    public function __construct(Config $config, LocalStorage $storage, private array $responses)
    {
        parent::__construct($config, $storage);
    }

    /**
     * @param list<string> $ips
     * @return array<string, mixed>
     */
    protected function request(string $url, string $host, int $port, array $ips, int $maxSize): array
    {
        return array_shift($this->responses) ?? [
            'body' => null,
            'status' => 0,
            'content_type' => '',
            'location' => null,
            'too_large' => false,
        ];
    }
}
