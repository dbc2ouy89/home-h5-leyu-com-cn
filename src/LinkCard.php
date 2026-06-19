<?php

declare(strict_types=1);

namespace App\Renderer;

class LinkCard
{
    private string $platformName;
    private string $platformUrl;
    private string $description;
    private array $keywords;

    public function __construct(
        string $platformName = '乐鱼体育',
        string $platformUrl = 'https://home-h5-leyu.com.cn',
        string $description = '一个提供丰富体育赛事与娱乐互动的平台',
        array $keywords = ['乐鱼体育', '体育赛事', '在线娱乐', '体育直播']
    ) {
        $this->platformName = $platformName;
        $this->platformUrl = $platformUrl;
        $this->description = $description;
        $this->keywords = $keywords;
    }

    public function setPlatformName(string $name): void
    {
        $this->platformName = $name;
    }

    public function setPlatformUrl(string $url): void
    {
        $this->platformUrl = $url;
    }

    public function setDescription(string $desc): void
    {
        $this->description = $desc;
    }

    public function setKeywords(array $kw): void
    {
        $this->keywords = $kw;
    }

    public function render(): string
    {
        $safeName = htmlspecialchars($this->platformName, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $safeUrl = htmlspecialchars($this->platformUrl, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $safeDesc = htmlspecialchars($this->description, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $keywordItems = '';
        foreach ($this->keywords as $kw) {
            $safeKw = htmlspecialchars($kw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $keywordItems .= sprintf(
                '<span class="link-card__keyword">%s</span>',
                $safeKw
            );
        }

        $html = <<<HTML
<div class="link-card">
    <div class="link-card__header">
        <a href="{$safeUrl}" class="link-card__link" target="_blank" rel="noopener noreferrer">{$safeName}</a>
    </div>
    <div class="link-card__body">
        <p class="link-card__description">{$safeDesc}</p>
        <div class="link-card__keywords">{$keywordItems}</div>
    </div>
    <div class="link-card__footer">
        <span class="link-card__url">{$safeUrl}</span>
    </div>
</div>
HTML;

        return $html;
    }

    public function renderInline(): string
    {
        $safeName = htmlspecialchars($this->platformName, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $safeUrl = htmlspecialchars($this->platformUrl, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $safeDesc = htmlspecialchars($this->description, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return sprintf(
            '<a href="%s" title="%s" class="link-card-inline">%s</a>',
            $safeUrl,
            $safeDesc,
            $safeName
        );
    }

    public static function createDefault(): self
    {
        return new self();
    }

    public static function fromConfig(array $config): self
    {
        $name = $config['name'] ?? '乐鱼体育';
        $url = $config['url'] ?? 'https://home-h5-leyu.com.cn';
        $desc = $config['description'] ?? '一个提供丰富体育赛事与娱乐互动的平台';
        $keywords = $config['keywords'] ?? ['乐鱼体育', '体育赛事', '在线娱乐', '体育直播'];

        return new self($name, $url, $desc, $keywords);
    }

    public function __toString(): string
    {
        return $this->render();
    }
}