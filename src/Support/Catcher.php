<?php

declare(strict_types=1);

namespace Initearth\ThinkUeditor\Support;

use RuntimeException;

class Catcher
{
    private const MAX_REDIRECTS = 3;
    private const CONNECT_TIMEOUT = 5;
    private const TIMEOUT = 15;

    public function __construct(
        private readonly Config $config,
        private readonly LocalStorage $storage,
    ) {
    }

    /** @return array<string, mixed> */
    public function fetch(string $url): array
    {
        if ($this->config->get('catcher.enable', false) !== true) {
            return $this->fail('未开启远程图片抓取', $url);
        }

        $conf = (array) $this->config->get('catcher', []);
        $allow = LocalStorage::normalizeExts((array) ($conf['allow_exts'] ?? []));
        $maxSize = (int) ($conf['max_size'] ?? 0);
        $current = $url;

        for ($hop = 0; $hop <= self::MAX_REDIRECTS; $hop++) {
            $parts = parse_url($current);

            if (
                $parts === false
                || !isset($parts['scheme'], $parts['host'])
                || !in_array(strtolower($parts['scheme']), ['http', 'https'], true)
                || isset($parts['user'], $parts['pass'])
                || $parts['host'] === ''
            ) {
                return $this->fail('图片地址不合法', $url);
            }

            $port = (int) ($parts['port'] ?? (strtolower($parts['scheme']) === 'https' ? 443 : 80));

            if ($port < 1) {
                return $this->fail('图片地址不合法', $url);
            }

            $ips = $this->resolvePublicIps($parts['host']);

            if ($ips === []) {
                return $this->fail('禁止抓取内网地址', $url);
            }

            $response = $this->request($current, $parts['host'], $port, $ips, $maxSize);

            if ($response['too_large']) {
                return $this->fail('文件大小超出限制', $url);
            }

            if ($response['status'] >= 300 && $response['status'] < 400 && $response['location'] !== null) {
                $current = self::absoluteUrl($current, $response['location']);

                if ($current === '') {
                    return $this->fail('图片地址不合法', $url);
                }

                continue;
            }

            $body = $response['body'];

            if ($response['status'] !== 200 || $body === null || $body === '') {
                return $this->fail('图片抓取失败', $url);
            }

            $ext = LocalStorage::extFromMime($response['content_type']);

            if ($ext === '' || ($allow !== [] && !in_array($ext, $allow, true))) {
                return $this->fail('图片类型不允许', $url);
            }

            if ($maxSize > 0 && strlen($body) > $maxSize) {
                return $this->fail('文件大小超出限制', $url);
            }

            if (!LocalStorage::isValidImageData($body, $ext)) {
                return $this->fail('文件不是有效的图片', $url);
            }

            return $this->save($body, $ext, $conf, basename((string) ($parts['path'] ?? '')), $url);
        }

        return $this->fail('图片抓取重定向次数过多', $url);
    }

    /** @return list<string> */
    protected function resolvePublicIps(string $host): array
    {
        $host = trim($host, '[]');

        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            $ips = [$host];
        } else {
            $records = @dns_get_record($host, DNS_A | DNS_AAAA);
            $ips = [];

            if (!is_array($records)) {
                return [];
            }

            foreach ($records as $record) {
                foreach (['ip', 'ipv6'] as $field) {
                    if (isset($record[$field]) && is_string($record[$field])) {
                        $ips[] = $record[$field];
                    }
                }
            }
        }

        if ($ips === []) {
            return [];
        }

        foreach ($ips as $ip) {
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
                return [];
            }
        }

        return array_values(array_unique($ips));
    }

    /**
     * @param list<string> $ips
     * @return array<string, mixed>
     */
    protected function request(string $url, string $host, int $port, array $ips, int $maxSize): array
    {
        if ($url === '') {
            return ['body' => null, 'status' => 0, 'content_type' => '', 'location' => null, 'too_large' => false];
        }

        $ch = curl_init();

        if ($ch === false) {
            return ['body' => null, 'status' => 0, 'content_type' => '', 'location' => null, 'too_large' => false];
        }

        $body = '';
        $status = 0;
        $contentType = '';
        $location = null;
        $contentLength = null;
        $tooLarge = false;

        $resolve = [];

        if (filter_var(trim($host, '[]'), FILTER_VALIDATE_IP) === false) {
            foreach ($ips as $ip) {
                $resolve[] = str_contains($ip, ':')
                    ? "[{$host}]:{$port}:{$ip}"
                    : "{$host}:{$port}:{$ip}";
            }
        }

        $options = [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CONNECTTIMEOUT => self::CONNECT_TIMEOUT,
            CURLOPT_TIMEOUT => self::TIMEOUT,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_USERAGENT => 'ThinkUeditor/1.0',
            CURLOPT_HEADERFUNCTION => static function ($ch, string $header) use (&$status, &$contentType, &$location, &$contentLength, &$tooLarge, $maxSize): int {
                $line = trim($header);

                if (preg_match('/^HTTP\/\S+\s+(\d{3})/', $line, $match) === 1) {
                    $status = (int) $match[1];
                    $contentType = '';
                    $location = null;
                    $contentLength = null;
                } elseif (stripos($line, 'Content-Type:') === 0) {
                    $contentType = trim(substr($line, strlen('Content-Type:')));
                } elseif (stripos($line, 'Location:') === 0) {
                    $location = trim(substr($line, strlen('Location:')));
                } elseif (stripos($line, 'Content-Length:') === 0) {
                    $contentLength = (int) trim(substr($line, strlen('Content-Length:')));

                    if ($maxSize > 0 && $contentLength > $maxSize) {
                        $tooLarge = true;

                        return 0;
                    }
                }

                return strlen($header);
            },
            CURLOPT_WRITEFUNCTION => static function ($ch, string $chunk) use (&$body, &$tooLarge, $maxSize): int {
                $body .= $chunk;

                if ($maxSize > 0 && strlen($body) > $maxSize) {
                    $tooLarge = true;

                    return 0;
                }

                return strlen($chunk);
            },
        ];

        if (defined('CURLOPT_PROTOCOLS_STR')) {
            $options[CURLOPT_PROTOCOLS_STR] = 'http,https';
        } else {
            $options[CURLOPT_PROTOCOLS] = CURLPROTO_HTTP | CURLPROTO_HTTPS;
        }

        if ($resolve !== []) {
            $options[CURLOPT_RESOLVE] = $resolve;
        }

        curl_setopt_array($ch, $options);
        curl_exec($ch);
        curl_close($ch);

        return [
            'body' => $body === '' ? null : $body,
            'status' => $status,
            'content_type' => $contentType,
            'location' => $location,
            'too_large' => $tooLarge,
        ];
    }

    /**
     * @param array<string, mixed> $conf
     * @return array<string, mixed>
     */
    private function save(string $body, string $ext, array $conf, string $originalName, string $source): array
    {
        $tmp = tempnam(sys_get_temp_dir(), 'ueditor_');

        if ($tmp === false) {
            return $this->fail('临时文件创建失败', $source);
        }

        try {
            if (file_put_contents($tmp, $body, LOCK_EX) !== strlen($body)) {
                return $this->fail('临时文件写入失败', $source);
            }

            $file = UploadFile::fromRaw($body, 'image', $ext, $originalName, $conf, $tmp);

            return $this->storage->save($file, ['source' => $source]);
        } catch (RuntimeException) {
            return $this->fail('上传目录创建失败', $source);
        } finally {
            @unlink($tmp);
        }
    }

    /** @return array<string, mixed> */
    private function fail(string $state, string $source): array
    {
        return ['state' => $state, 'source' => $source];
    }

    private static function absoluteUrl(string $base, string $location): string
    {
        $parts = parse_url($location);

        if ($parts === false) {
            return '';
        }

        $baseParts = parse_url($base);

        if ($baseParts === false || !isset($baseParts['scheme'], $baseParts['host'])) {
            return '';
        }

        $root = $baseParts['scheme'] . '://' . $baseParts['host']
            . (isset($baseParts['port']) ? ':' . $baseParts['port'] : '');

        if (isset($parts['scheme'])) {
            return $location;
        }

        if (str_starts_with($location, '//')) {
            return $baseParts['scheme'] . ':' . $location;
        }

        if (str_starts_with($location, '/')) {
            return $root . $location;
        }

        $path = (string) ($baseParts['path'] ?? '/');
        $dir = substr($path, 0, (int) strrpos($path, '/') + 1);
        $segments = [];

        foreach (explode('/', $dir . $location) as $segment) {
            if ($segment === '.' || $segment === '') {
                continue;
            }

            if ($segment === '..') {
                array_pop($segments);
                continue;
            }

            $segments[] = $segment;
        }

        return $root . '/' . implode('/', $segments);
    }
}
