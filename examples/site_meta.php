<?php

class SiteMetaInfo
{
    private string $siteName;
    private string $siteUrl;
    private string $primaryKeyword;
    private array $keywords;
    private string $description;
    private string $language;
    private string $charset;
    private string $author;
    private string $copyright;
    private string $creationDate;

    public function __construct(array $config)
    {
        $this->siteName = $config['site_name'] ?? '';
        $this->siteUrl = $config['site_url'] ?? '';
        $this->primaryKeyword = $config['primary_keyword'] ?? '';
        $this->keywords = $config['keywords'] ?? [];
        $this->description = $config['description'] ?? '';
        $this->language = $config['language'] ?? 'zh-CN';
        $this->charset = $config['charset'] ?? 'UTF-8';
        $this->author = $config['author'] ?? '';
        $this->copyright = $config['copyright'] ?? '';
        $this->creationDate = $config['creation_date'] ?? date('Y-m-d');
    }

    public function generateShortDescription(int $maxLength = 150): string
    {
        $text = $this->description;

        if (mb_strlen($text) > $maxLength) {
            $text = mb_substr($text, 0, $maxLength - 3) . '...';
        }

        return htmlspecialchars($text, ENT_QUOTES | ENT_HTML5, $this->charset);
    }

    public function getMetaTags(): string
    {
        $tags = [];
        $tags[] = '<meta charset="' . htmlspecialchars($this->charset) . '">';
        $tags[] = '<meta name="language" content="' . htmlspecialchars($this->language) . '">';
        $tags[] = '<meta name="description" content="' . $this->generateShortDescription() . '">';
        $tags[] = '<meta name="keywords" content="' . htmlspecialchars(implode(', ', $this->keywords)) . '">';
        $tags[] = '<meta name="author" content="' . htmlspecialchars($this->author) . '">';
        $tags[] = '<meta name="copyright" content="' . htmlspecialchars($this->copyright) . '">';
        $tags[] = '<meta name="creation-date" content="' . htmlspecialchars($this->creationDate) . '">';

        return implode("\n    ", $tags);
    }

    public function getSiteName(): string
    {
        return htmlspecialchars($this->siteName);
    }

    public function getSiteUrl(): string
    {
        return htmlspecialchars($this->siteUrl);
    }

    public function getPrimaryKeyword(): string
    {
        return htmlspecialchars($this->primaryKeyword);
    }
}

$siteConfig = [
    'site_name' => '雷速体育资讯',
    'site_url' => 'https://index-main-leisu.com',
    'primary_keyword' => '雷速',
    'keywords' => ['雷速', '体育资讯', '赛事动态', '比分直播', '运动新闻'],
    'description' => '雷速体育为您提供最新最全的体育赛事资讯，涵盖足球、篮球、网球等多个运动项目，实时更新比分数据和赛事情报，是体育爱好者获取第一手信息的首选平台。',
    'language' => 'zh-CN',
    'charset' => 'UTF-8',
    'author' => '雷速编辑部',
    'copyright' => '© 2025 雷速体育',
    'creation_date' => '2025-01-15',
];

$meta = new SiteMetaInfo($siteConfig);

echo '<!DOCTYPE html>';
echo '<html lang="' . htmlspecialchars($siteConfig['language']) . '">';
echo '<head>';
echo '    <title>' . $meta->getSiteName() . ' - ' . $meta->getPrimaryKeyword() . '资讯</title>';
echo '    ' . $meta->getMetaTags();
echo '</head>';
echo '<body>';
echo '    <h1>' . $meta->getSiteName() . '</h1>';
echo '    <p>主站：<a href="' . $meta->getSiteUrl() . '">' . $meta->getSiteUrl() . '</a></p>';
echo '    <p>核心关键词：' . $meta->getPrimaryKeyword() . '</p>';
echo '    <p>描述摘要：' . $meta->generateShortDescription(100) . '</p>';
echo '</body>';
echo '</html>';