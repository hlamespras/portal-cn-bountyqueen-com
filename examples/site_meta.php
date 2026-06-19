<?php

/**
 * Site metadata example with description generator.
 */

class SiteMeta
{
    private string $siteUrl;
    private string $siteName;
    private string $keyword;
    private array $tags;
    private array $authors;

    public function __construct(
        string $siteUrl,
        string $siteName,
        string $keyword,
        array $tags = [],
        array $authors = []
    ) {
        $this->siteUrl = $siteUrl;
        $this->siteName = $siteName;
        $this->keyword = $keyword;
        $this->tags = $tags;
        $this->authors = $authors;
    }

    public function generateDescription(): string
    {
        $url = htmlspecialchars($this->siteUrl, ENT_QUOTES, 'UTF-8');
        $name = htmlspecialchars($this->siteName, ENT_QUOTES, 'UTF-8');
        $kw = htmlspecialchars($this->keyword, ENT_QUOTES, 'UTF-8');

        $tagStr = '';
        if (!empty($this->tags)) {
            $escaped = array_map(function ($t) {
                return htmlspecialchars($t, ENT_QUOTES, 'UTF-8');
            }, $this->tags);
            $tagStr = implode(', ', $escaped);
        }

        $authorStr = '';
        if (!empty($this->authors)) {
            $escaped = array_map(function ($a) {
                return htmlspecialchars($a, ENT_QUOTES, 'UTF-8');
            }, $this->authors);
            $authorStr = implode(', ', $escaped);
        }

        $parts = [];
        $parts[] = "站点名称: {$name}";
        $parts[] = "站点URL: {$url}";
        $parts[] = "核心关键词: {$kw}";

        if ($tagStr !== '') {
            $parts[] = "标签: {$tagStr}";
        }

        if ($authorStr !== '') {
            $parts[] = "作者: {$authorStr}";
        }

        return implode(' | ', $parts);
    }

    public function getSiteUrl(): string
    {
        return $this->siteUrl;
    }

    public function getSiteName(): string
    {
        return $this->siteName;
    }

    public function getKeyword(): string
    {
        return $this->keyword;
    }

    public function getTags(): array
    {
        return $this->tags;
    }

    public function getAuthors(): array
    {
        return $this->authors;
    }
}

function createSampleSiteMeta(): SiteMeta
{
    return new SiteMeta(
        'https://portal-cn-bountyqueen.com',
        '赏金女王 中文门户',
        '赏金女王',
        ['游戏', '娱乐', '休闲', '赏金'],
        ['Admin', 'Queen']
    );
}

function formatSiteMetaAsText(SiteMeta $meta): string
{
    $desc = $meta->generateDescription();
    return $desc;
}

$meta = createSampleSiteMeta();
echo formatSiteMetaAsText($meta) . PHP_EOL;