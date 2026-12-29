<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Tests;

use Initearth\ThinkUeditor\Support\Catcher;
use Initearth\ThinkUeditor\Support\Config;
use Initearth\ThinkUeditor\Support\LocalStorage;

final class CatcherHttpTest extends TestCase
{
    /** @var resource|false|null */
    private $serverProcess;

    private int $port;

    private string $router;

    protected function setUp(): void
    {
        parent::setUp();

        $this->router = $this->tempDir . '/router.php';
        $png = base64_encode($this->samplePng());
        file_put_contents($this->router, <<<PHP
<?php
\$path = parse_url(\$_SERVER['REQUEST_URI'], PHP_URL_PATH);
match (\$path) {
    '/ok.png' => (function () { header('Content-Type: image/png'); echo base64_decode('{$png}'); })(),
    '/redirect' => header('Location: /ok.png', true, 302),
    '/to-private' => header('Location: http://127.0.0.1/secret', true, 302),
    '/loop' => header('Location: /loop', true, 302),
    '/fake.png' => (function () { header('Content-Type: image/png'); echo '<?php echo 1;'; })(),
    '/big.png' => (function () { header('Content-Type: image/png'); echo str_repeat('A', 50000); })(),
    '/declared-big.png' => (function () { header('Content-Type: image/png'); header('Content-Length: 50000'); echo 'short'; })(),
    default => http_response_code(404),
};
PHP);

        $socket = stream_socket_server('tcp://127.0.0.1:0', $errno, $errstr);

        if ($socket === false) {
            self::fail("无法分配测试端口：{$errstr}");
        }

        $address = (string) stream_socket_get_name($socket, false);
        fclose($socket);
        $this->port = (int) substr($address, strrpos($address, ':') + 1);

        $devNull = PHP_OS_FAMILY === 'Windows' ? 'NUL' : '/dev/null';
        $this->serverProcess = proc_open(
            [PHP_BINARY, '-S', '127.0.0.1:' . $this->port, $this->router],
            [0 => ['file', $devNull, 'r'], 1 => ['file', $devNull, 'w'], 2 => ['file', $devNull, 'w']],
            $pipes
        );

        if (!is_resource($this->serverProcess)) {
            self::fail('无法启动测试 HTTP 服务');
        }

        for ($i = 0; $i < 60; $i++) {
            $connection = @fsockopen('127.0.0.1', $this->port, $errno, $errstr, 0.1);

            if (is_resource($connection)) {
                fclose($connection);

                return;
            }

            usleep(50000);
        }

        self::fail('测试 HTTP 服务启动超时');
    }

    protected function tearDown(): void
    {
        if (is_resource($this->serverProcess)) {
            proc_terminate($this->serverProcess);
            proc_close($this->serverProcess);
        }

        parent::tearDown();
    }

    public function testFetchesValidImageOverHttp(): void
    {
        $catcher = $this->makeCatcher();
        $source = $this->url('/ok.png');

        $result = $catcher->fetch($source);

        self::assertSame('SUCCESS', $result['state']);
        self::assertSame($source, $result['source']);
        self::assertFileExists($this->tempDir . $result['url']);
        self::assertSame($this->samplePng(), file_get_contents($this->tempDir . $result['url']));
    }

    public function testFollowsSameHostRedirect(): void
    {
        $result = $this->makeCatcher()->fetch($this->url('/redirect'));

        self::assertSame('SUCCESS', $result['state']);
        self::assertFileExists($this->tempDir . $result['url']);
    }

    public function testBlocksRedirectToPrivateAddress(): void
    {
        self::assertSame(
            '禁止抓取内网地址',
            $this->makeCatcher()->fetch($this->url('/to-private'))['state']
        );
    }

    public function testStopsRedirectLoop(): void
    {
        self::assertSame(
            '图片抓取重定向次数过多',
            $this->makeCatcher()->fetch($this->url('/loop'))['state']
        );
    }

    public function testAbortsOversizedDownload(): void
    {
        self::assertSame(
            '文件大小超出限制',
            $this->makeCatcher()->fetch($this->url('/big.png'))['state']
        );
    }

    public function testAbortsOnDeclaredContentLength(): void
    {
        self::assertSame(
            '文件大小超出限制',
            $this->makeCatcher()->fetch($this->url('/declared-big.png'))['state']
        );
    }

    public function testRejectsNonImagePayload(): void
    {
        self::assertSame(
            '文件不是有效的图片',
            $this->makeCatcher()->fetch($this->url('/fake.png'))['state']
        );
    }

    public function testRejectsMissingResource(): void
    {
        self::assertSame(
            '图片抓取失败',
            $this->makeCatcher()->fetch($this->url('/missing.png'))['state']
        );
    }

    private function url(string $path): string
    {
        return 'http://public.test:' . $this->port . $path;
    }

    private function makeCatcher(): PinnedCatcher
    {
        [$config, $storage] = $this->makeServices([
            'catcher' => ['enable' => true, 'max_size' => 2000],
        ]);

        return new PinnedCatcher($config, $storage);
    }
}

final class PinnedCatcher extends Catcher
{
    protected function resolvePublicIps(string $host): array
    {
        return $host === 'public.test' ? ['127.0.0.1'] : parent::resolvePublicIps($host);
    }
}
