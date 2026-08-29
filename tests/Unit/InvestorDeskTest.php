<?php

declare(strict_types=1);

namespace Switon\DeskInvestor\Tests\Unit;

use Composer\InstalledVersions;
use Switon\Agency\ProfilesInterface;
use Switon\Ai\AgentInterface;
use Switon\Ai\Charter;
use Switon\Ai\Profile;
use Switon\Ai\Thread;
use Switon\Ai\ToolCall;
use Switon\Core\PathAliasInterface;
use Switon\Desk\DesksInterface;
use Switon\Desk\Tool\DeskSwitchTool;
use Switon\DeskInvestor\Tests\TestCase;
use Switon\Search\SitesInterface;
use Switon\Thread\ThreadsInterface;

final class InvestorDeskTest extends TestCase
{
    protected function setUpContainer(): void
    {
        $path = InstalledVersions::getInstallPath('switon/desk');
        self::assertNotNull($path);
        $this->container->get(PathAliasInterface::class)->set('@switon/desk', $path);
        $this->container->get(DesksInterface::class)->load(dirname(__DIR__, 2) . '/resources');
    }

    public function testDeskMountsItsProfilesAndSearchSites(): void
    {
        $profiles = $this->container->get(ProfilesInterface::class);
        $sites = $this->container->get(SitesInterface::class);

        $this->assertTrue($profiles->get('investor.agent')->selectable);
        $this->assertTrue($profiles->get('investor.chat')->selectable);
        $this->assertTrue($profiles->has('investor.customize'));
        foreach (['investor.xueqiu', 'investor.eastmoney', 'investor.guba', 'investor.taoguba', 'investor.jisilu'] as $id) {
            $this->assertTrue($sites->has($id), $id);
        }
    }

    public function testSwitchWithoutProfileSelectsTheDefaultHost(): void
    {
        $agent = $this->createStub(AgentInterface::class);
        $agent->method('thread')->willReturn(new Thread('session'));
        $agent->method('profile')->willReturn(new Profile('previous'));
        $agent->method('charter')->willReturn(new Charter());
        $tool = $this->make(DeskSwitchTool::class, ['threads' => $this->createStub(ThreadsInterface::class)]);

        $result = $tool->call($agent, new ToolCall(name: 'desk_switch'), ['desk' => 'investor']);

        $this->assertSame('investor.agent', $result['profile']);
    }
}
