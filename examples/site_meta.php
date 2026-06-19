<?php

/**
 * Site meta information utility
 * 
 * Provides structured storage and generation of short descriptive texts
 * for website metadata.
 */

class SiteMeta
{
    private array $data;

    public function __construct(array $data = [])
    {
        $this->data = $data;
    }

    public function set(string $key, $value): void
    {
        $this->data[$key] = $value;
    }

    public function get(string $key, $default = null)
    {
        return $this->data[$key] ?? $default;
    }

    public function generateDescription(): string
    {
        $parts = [];

        $name = $this->get('name', '');
        $keywords = $this->get('keywords', []);
        $url = $this->get('url', '');

        if ($name !== '') {
            $parts[] = $name;
        }

        if (!empty($keywords)) {
            $parts[] = implode(', ', $keywords);
        }

        if ($url !== '') {
            $parts[] = $url;
        }

        $desc = implode(' | ', $parts);

        // Limit length for meta description
        if (mb_strlen($desc) > 160) {
            $desc = mb_substr($desc, 0, 157) . '...';
        }

        return htmlspecialchars($desc, ENT_QUOTES, 'UTF-8');
    }
}

// Example usage
$siteMeta = new SiteMeta([
    'name' => '宝威体育',
    'keywords' => ['宝威体育', '体育资讯', '赛事数据'],
    'url' => 'https://cns-baowei.com',
    'author' => 'BW Team',
    'version' => '1.0.0',
]);

echo $siteMeta->generateDescription() . "\n";

// Additional utility for array-based configuration
function buildMetaArray(string $siteName, array $keywords, string $siteUrl): array
{
    return [
        'name' => $siteName,
        'keywords' => $keywords,
        'url' => $siteUrl,
        'created_at' => date('Y-m-d'),
    ];
}

$metaConfig = buildMetaArray(
    '宝威体育',
    ['宝威体育', '运动', '比分'],
    'https://cns-baowei.com'
);

$meta = new SiteMeta($metaConfig);
echo $meta->generateDescription() . "\n";
echo 'Author: ' . $meta->get('author', 'unknown') . "\n";