<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Tests\Example;

use think\facade\Config;

class ServerTest extends ExampleTestCase
{
    public function testConfigActionReturnsFrontendConfig(): void
    {
        $response = $this->makeServer()->index($this->makeRequest(['action' => 'config']));
        $data = json_decode((string) $response->getContent(), true);

        self::assertSame('application/json; charset=utf-8', $response->getHeader('Content-Type'));
        self::assertSame('uploadimage', $data['imageActionName']);
        self::assertSame('catchimage', $data['catcherActionName']);
    }

    public function testUnknownActionAndLegacyAliasesAreRejected(): void
    {
        $server = $this->makeServer();

        foreach (['unknown', 'image', 'crawl', 'listImage'] as $action) {
            $response = $server->index($this->makeRequest(['action' => $action]));
            $data = json_decode((string) $response->getContent(), true);
            self::assertStringStartsWith('未知的 action', $data['state']);
        }
    }

    public function testDisabledServer(): void
    {
        $response = $this->makeServer(['enable' => false])->index($this->makeRequest(['action' => 'config']));

        self::assertSame(['state' => 'UEditor 接口已关闭'], json_decode((string) $response->getContent(), true));
    }

    public function testAuthProtectsAllNonConfigActions(): void
    {
        $server = $this->makeServer(['auth' => static fn () => false]);

        foreach (['uploadimage', 'listimage', 'catchimage'] as $action) {
            $response = $server->index($this->makeRequest(['action' => $action]));
            self::assertSame(['state' => '无操作权限'], json_decode((string) $response->getContent(), true));
        }

        $config = $server->index($this->makeRequest(['action' => 'config']));
        self::assertArrayHasKey('imageActionName', json_decode((string) $config->getContent(), true));
    }

    public function testJsonpAllowsOnlySafeCallbacks(): void
    {
        $server = $this->makeServer();

        $valid = $server->index($this->makeRequest(['action' => 'config', 'callback' => 'bd__editor__1abc']));
        self::assertSame('application/javascript; charset=utf-8', $valid->getHeader('Content-Type'));
        self::assertSame('nosniff', $valid->getHeader('X-Content-Type-Options'));
        self::assertStringStartsWith('bd__editor__1abc({"imageActionName"', (string) $valid->getContent());

        foreach (['alert(1)', 'UE.callback_1', 'a.b'] as $callback) {
            $invalid = $server->index($this->makeRequest(['action' => 'config', 'callback' => $callback]));
            self::assertSame('application/json; charset=utf-8', $invalid->getHeader('Content-Type'));
        }
    }

    public function testUploadWithMultipleFilesInSameField(): void
    {
        $server = $this->makeServer();
        $first = $this->tempUploadedFile($this->samplePng(), 'first.png')->getPathname();
        $second = $this->tempUploadedFile($this->samplePng(), 'second.png')->getPathname();
        $files = [
            'upfile' => [
                'name' => ['first.png', 'second.png'],
                'type' => ['image/png', 'image/png'],
                'tmp_name' => [$first, $second],
                'error' => [0, 0],
                'size' => [filesize($first), filesize($second)],
            ],
        ];

        $response = $server->index($this->makeRequest(['action' => 'uploadimage'], $files));
        $data = json_decode((string) $response->getContent(), true);

        self::assertSame('SUCCESS', $data['state']);
        self::assertSame('first.png', $data['original']);
        self::assertFileExists($this->tempDir . $data['url']);
    }

    public function testUploadUsesThinkUploaderDiskAndRules(): void
    {
        $server = $this->makeServer();
        $file = $this->tempUploadedFile($this->samplePng(), 'photo.png');
        $response = $server->index($this->makeRequest(['action' => 'uploadimage'], [
            'upfile' => [
                'name' => 'photo.png',
                'type' => 'image/png',
                'tmp_name' => $file->getPathname(),
                'error' => 0,
                'size' => filesize($file->getPathname()),
            ],
        ]));
        $data = json_decode((string) $response->getContent(), true);

        self::assertSame('SUCCESS', $data['state']);
        self::assertStringStartsWith('/ueditor/image/', $data['url']);
        self::assertSame('.png', $data['type']);
        self::assertFileExists($this->tempDir . $data['url']);

        $disk = Config::get('filesystem.disks.ueditor');
        self::assertSame('initearth', $disk['type']);
        self::assertSame($this->tempDir, rtrim($disk['root'], '/\\'));
    }

    public function testUploadRejectsDisallowedExtensionWithThinkUploaderRules(): void
    {
        $server = $this->makeServer();
        $file = $this->tempUploadedFile('<?php echo 1;', 'shell.php');
        $response = $server->index($this->makeRequest(['action' => 'uploadimage'], [
            'upfile' => [
                'name' => 'shell.php',
                'type' => 'application/x-httpd-php',
                'tmp_name' => $file->getPathname(),
                'error' => 0,
                'size' => filesize($file->getPathname()),
            ],
        ]));
        $data = json_decode((string) $response->getContent(), true);

        self::assertNotSame('SUCCESS', $data['state']);
    }

    public function testUploadUsesConfiguredFieldOnly(): void
    {
        $server = $this->makeServer(['image' => ['field' => 'image_file']]);
        $file = $this->tempUploadedFile($this->samplePng(), 'photo.png');
        $response = $server->index($this->makeRequest(['action' => 'uploadimage'], [
            'upfile' => [
                'name' => 'photo.png',
                'type' => 'image/png',
                'tmp_name' => $file->getPathname(),
                'error' => 0,
                'size' => filesize($file->getPathname()),
            ],
        ]));

        self::assertSame(['state' => '未找到上传文件'], json_decode((string) $response->getContent(), true));
    }

    public function testScrawlActionThroughController(): void
    {
        $server = $this->makeServer();
        $content = 'data:image/png;base64,' . base64_encode($this->samplePng());

        $response = $server->index($this->makeRequest(['action' => 'uploadscrawl', 'upfile' => $content]));
        $data = json_decode((string) $response->getContent(), true);

        self::assertSame('SUCCESS', $data['state']);
        self::assertStringContainsString('/ueditor/scrawl/', $data['url']);
    }

    public function testListActionClampsRange(): void
    {
        $server = $this->makeServer();
        $response = $server->index($this->makeRequest(['action' => 'listimage', 'start' => -10, 'size' => 9999]));
        $data = json_decode((string) $response->getContent(), true);

        self::assertSame('SUCCESS', $data['state']);
        self::assertSame(0, $data['start']);
        self::assertSame([], $data['list']);
    }

    public function testPhpUploadErrorReturnsJsonState(): void
    {
        $server = $this->makeServer();
        $response = $server->index($this->makeRequest(['action' => 'uploadimage'], [
            'upfile' => [
                'name' => 'big.png',
                'type' => 'image/png',
                'tmp_name' => '',
                'error' => 1,
                'size' => 0,
            ],
        ]));

        self::assertSame(['state' => '服务器处理失败'], json_decode((string) $response->getContent(), true));
    }

    public function testInvalidUtf8ResponseFallsBackSafely(): void
    {
        $response = $this->makeServer()->index($this->makeRequest(['action' => "bad\xFFaction"]));

        self::assertSame('{"state":"响应数据编码失败"}', (string) $response->getContent());
    }

    public function testCatchImageReportsDisabledStateWithoutEscapingSource(): void
    {
        $server = $this->makeServer();
        $source = 'http://93.184.216.34/a.png?x=1&y=2';

        $response = $server->index($this->makeRequest(['action' => 'catchimage', 'source' => [$source]]));
        $data = json_decode((string) $response->getContent(), true);

        self::assertSame('SUCCESS', $data['state']);
        self::assertSame('未开启远程图片抓取', $data['list'][0]['state']);
        self::assertSame($source, $data['list'][0]['source']);
    }
}
