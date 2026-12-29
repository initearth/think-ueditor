<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Tests\Example;

use app\common\ueditor\UploadFile;

class UploaderTest extends ExampleTestCase
{
    public function testValidImageUpload(): void
    {
        [, , $uploader] = $this->makeServices();
        $file = $this->tempUploadedFile($this->samplePng(), 'photo.png');
        $payload = UploadFile::fromUploadedFile($file, 'image', $this->makeConfig()->get('image'));

        $result = $uploader->upload('image', $payload);

        self::assertSame('SUCCESS', $result['state']);
        self::assertStringStartsWith('/ueditor/image/' . date('Ymd') . '/', $result['url']);
        self::assertStringEndsWith('.png', $result['url']);
        self::assertSame('photo.png', $result['original']);
        self::assertSame('.png', $result['type']);
        self::assertFileExists($this->tempDir . $result['url']);
    }

    public function testRejectsDisallowedExtension(): void
    {
        [, , $uploader] = $this->makeServices();
        $file = $this->tempUploadedFile('<?php echo 1;', 'shell.php');
        $payload = UploadFile::fromUploadedFile($file, 'image', $this->makeConfig()->get('image'));

        self::assertSame(['state' => '不允许的文件类型'], $uploader->upload('image', $payload));
    }

    public function testRejectsSpoofedImageContent(): void
    {
        [, , $uploader] = $this->makeServices();
        $file = $this->tempUploadedFile('<?php echo "evil";', 'evil.jpg');
        $payload = UploadFile::fromUploadedFile($file, 'image', $this->makeConfig()->get('image'));

        self::assertSame(['state' => '文件不是有效的图片'], $uploader->upload('image', $payload));
    }

    public function testRejectsOversizeUpload(): void
    {
        [, , $uploader] = $this->makeServices(['image' => ['max_size' => 10]]);
        $file = $this->tempUploadedFile($this->samplePng(), 'big.png');
        $payload = UploadFile::fromUploadedFile($file, 'image', $this->makeConfig(['image' => ['max_size' => 10]])->get('image'));

        self::assertSame(['state' => '文件大小超出限制'], $uploader->upload('image', $payload));
    }

    public function testScrawlBase64Upload(): void
    {
        [, , $uploader] = $this->makeServices();
        $content = 'data:image/png;base64,' . base64_encode($this->samplePng());

        $result = $uploader->uploadScrawl($content);

        self::assertSame('SUCCESS', $result['state']);
        self::assertStringContainsString('/ueditor/scrawl/', $result['url']);
        self::assertFileExists($this->tempDir . $result['url']);
    }

    public function testScrawlRejectsInvalidData(): void
    {
        [, , $uploader] = $this->makeServices();

        self::assertSame(['state' => '涂鸦数据解析失败'], $uploader->uploadScrawl('***not-base64***'));
        self::assertSame(
            ['state' => '不允许的文件类型'],
            $uploader->uploadScrawl('data:image/php;base64,' . base64_encode($this->samplePng()))
        );

        [, , $limited] = $this->makeServices(['scrawl' => ['max_size' => 16]]);
        self::assertSame(
            ['state' => '文件大小超出限制'],
            $limited->uploadScrawl(str_repeat('A', 100000))
        );
    }

    public function testCustomHandlerHandlesFilesAndScrawl(): void
    {
        $calls = [];
        $handler = static function (UploadFile $file) use (&$calls): array {
            $calls[] = [$file->type, $file->extension, $file->originalName, is_file($file->path)];

            return ['state' => 'SUCCESS', 'url' => 'https://cdn.example/' . $file->type . $file->extension];
        };

        [, , $uploader] = $this->makeServices(['upload_handler' => $handler]);
        $file = $this->tempUploadedFile($this->samplePng(), 'photo.png');
        $config = $this->makeConfig(['upload_handler' => $handler]);

        $uploadResult = $uploader->upload('image', UploadFile::fromUploadedFile($file, 'image', $config->get('image')));
        $scrawlResult = $uploader->uploadScrawl('data:image/png;base64,' . base64_encode($this->samplePng()));

        self::assertSame('https://cdn.example/image.png', $uploadResult['url']);
        self::assertSame('https://cdn.example/scrawl.png', $scrawlResult['url']);
        self::assertSame(
            [
                ['image', '.png', 'photo.png', true],
                ['scrawl', '.png', 'scrawl.png', true],
            ],
            $calls
        );
    }

    public function testCustomHandlerInvalidReturn(): void
    {
        [, , $uploader] = $this->makeServices(['upload_handler' => static fn () => ['url' => 'x']]);
        $result = $uploader->uploadScrawl('data:image/png;base64,' . base64_encode($this->samplePng()));

        self::assertSame(['state' => '自定义上传处理器返回格式错误'], $result);
    }

    public function testCustomHandlerExceptionIsConvertedToState(): void
    {
        [, , $uploader] = $this->makeServices([
            'upload_handler' => static function (): array {
                throw new \RuntimeException('cloud credentials leaked');
            },
        ]);
        $result = $uploader->uploadScrawl('data:image/png;base64,' . base64_encode($this->samplePng()));

        self::assertSame(['state' => '自定义上传处理器执行失败'], $result);
    }

    public function testInvalidUtf8OriginalNameIsSanitized(): void
    {
        $file = $this->tempUploadedFile($this->samplePng(), "bad\xFFname.png");
        $payload = UploadFile::fromUploadedFile($file, 'image', $this->makeConfig()->get('image'));

        self::assertSame('.png', $payload->extension);
        self::assertNotFalse(json_encode($payload->originalName, JSON_THROW_ON_ERROR));
    }

    public function testListsClampsSizeAndFiltersExtensions(): void
    {
        [, $storage, $uploader] = $this->makeServices();
        $config = $this->makeConfig();
        $file = $this->tempUploadedFile($this->samplePng(), 'photo.png');
        $uploader->upload('image', UploadFile::fromUploadedFile($file, 'image', $config->get('image')));

        $dir = $this->tempDir . '/' . $storage->relativePath('image');
        file_put_contents($dir . '/note.txt', 'x');

        for ($i = 0; $i < 101; $i++) {
            file_put_contents($dir . '/extra_' . $i . '.png', $this->samplePng());
        }

        $result = $uploader->lists('image', 0, 9999);

        self::assertSame('SUCCESS', $result['state']);
        self::assertSame(102, $result['total']);
        self::assertCount(100, $result['list']);
        self::assertStringEndsWith('.png', $result['list'][0]['url']);
    }
}
