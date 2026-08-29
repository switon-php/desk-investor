<?php

declare(strict_types=1);

namespace Switon\DeskInvestor\Tests\Unit;

use Switon\DeskInvestor\Tests\TestCase;
use Switon\Search\SiteExtractorInterface;
use Switon\Search\Sites;

class InvestorSitesTest extends TestCase
{
    public function testXueqiuParseMapsStatusList(): void
    {
        $json = json_encode([
            'count' => 1,
            'list' => [
                [
                    'id' => 410609883,
                    'title' => '',
                    'description' => '<span>茅台</span>讨论',
                    'target' => '/1539211389/410609883',
                    'user' => ['id' => 1539211389, 'screen_name' => '球友'],
                ],
            ],
        ], JSON_THROW_ON_ERROR);

        $results = $this->rows('xueqiu', $json, 'https://xueqiu.com/query/v1/search/status.json?q=a');
        $this->assertCount(1, $results);
        $this->assertSame('https://xueqiu.com/1539211389/410609883', $results[0]['url']);
        $this->assertStringContainsString('茅台', $results[0]['title']);
        $this->assertSame('球友', $results[0]['author']);
        $this->assertStringContainsString('茅台', $results[0]['snippet']);
    }

    public function testEastmoneyParseMapsCmsArticles(): void
    {
        $inner = json_encode([
            'code' => 0,
            'result' => [
                'cmsArticleWebOld' => [
                    [
                        'title' => '节后行情观察',
                        'url' => 'http://stock.eastmoney.com/a/1.html',
                        'content' => '券商偏乐观',
                        'mediaName' => '证券时报',
                        'date' => '2026-09-26',
                    ],
                ],
            ],
        ], JSON_THROW_ON_ERROR);

        $results = $this->rows('eastmoney', 'cb(' . $inner . ');', 'https://search-api-web.eastmoney.com/search/jsonp');
        $this->assertCount(1, $results);
        $this->assertSame('节后行情观察', $results[0]['title']);
        $this->assertSame('https://stock.eastmoney.com/a/1.html', $results[0]['url']);
        $this->assertSame('券商偏乐观', $results[0]['snippet']);
        $this->assertSame('证券时报', $results[0]['media']);
        $this->assertSame('2026-09-26', $results[0]['date']);
    }

    public function testGubaParseMapsPosts(): void
    {
        $inner = json_encode([
            'code' => 0,
            'result' => [
                'gubaArticleWebHome' => [
                    [
                        'title' => '<em>茅台</em>调价',
                        'url' => 'http://guba.eastmoney.com/news,600519,1.html',
                        'content' => '股吧讨论',
                        'shortName' => '贵州茅台',
                    ],
                ],
            ],
        ], JSON_THROW_ON_ERROR);

        $results = $this->rows('guba', 'cb(' . $inner . ');', 'https://search-api-web.eastmoney.com/search/jsonp');
        $this->assertCount(1, $results);
        $this->assertSame('茅台调价', $results[0]['title']);
        $this->assertSame('https://guba.eastmoney.com/news,600519,1.html', $results[0]['url']);
        $this->assertSame('贵州茅台', $results[0]['board']);
        $this->assertSame('股吧讨论', $results[0]['snippet']);
    }

    public function testTaogubaParseMapsTopicAttr(): void
    {
        $json = json_encode([
            'status' => true,
            'dto' => [
                'topicAttr' => [
                    [
                        'subject' => '茅台调价',
                        'body' => '飞天零售价上调',
                        'newTopicID' => '2vn8chxVGi1',
                        'userName' => '气泡水',
                    ],
                ],
            ],
        ], JSON_THROW_ON_ERROR);

        $results = $this->rows('taoguba', $json, 'https://www.tgb.cn/search/getSearchTopicResult');
        $this->assertCount(1, $results);
        $this->assertSame('https://www.tgb.cn/a/2vn8chxVGi1', $results[0]['url']);
        $this->assertSame('气泡水', $results[0]['author']);
        $this->assertSame('飞天零售价上调', $results[0]['snippet']);
    }

    public function testJisiluParseMapsAwItems(): void
    {
        $html = <<<'HTML'
<div class="aw-item active">
  <p class="aw-title">
    <a href="https://www.jisilu.cn/question/524283" target="_blank">分析一下茅台</a>
  </p>
  <p class="aw-hide-text aw-text-color-666">
    <a class="aw-search-result-tags">问题</a> 2026-08-10 梦影江河 • 匹配 100 %<br>
    <span class="aw-search-result-detail">最近看到茅台涨价的信息</span>
  </p>
</div>
HTML;

        $results = $this->rows('jisilu', $html, 'https://www.jisilu.cn/search/ajax/search_result/');
        $this->assertCount(1, $results);
        $this->assertSame('分析一下茅台', $results[0]['title']);
        $this->assertSame('https://www.jisilu.cn/question/524283', $results[0]['url']);
        $this->assertStringContainsString('茅台涨价', $results[0]['snippet']);
    }

    /** @return list<array<string, string>> */
    protected function rows(string $id, string $document, string $url): array
    {
        $file = $this->make(Sites::class)->load(dirname(__DIR__, 2) . '/resources/sites/' . $id . '.yml');

        return $this->make(SiteExtractorInterface::class)->extract($file, $document, $url);
    }
}
