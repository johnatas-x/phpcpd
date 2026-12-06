<?php declare(strict_types=1);
/*
 * This file is part of PHP Copy/Paste Detector (PHPCPD).
 *
 * (c) Sebastian Bergmann <sebastian@phpunit.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace SebastianBergmann\PHPCPD\Detector;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;
use SebastianBergmann\PHPCPD\ArgumentsBuilder;
use SebastianBergmann\PHPCPD\Detector\Strategy\DefaultStrategy;
use SebastianBergmann\PHPCPD\Detector\Strategy\StrategyConfiguration;
use SebastianBergmann\PHPCPD\Detector\Strategy\SuffixTreeStrategy;

#[CoversClass(\SebastianBergmann\PHPCPD\Arguments::class)]
#[CoversClass(\SebastianBergmann\PHPCPD\ArgumentsBuilder::class)]
#[CoversClass(\SebastianBergmann\PHPCPD\Detector\Detector::class)]
#[CoversClass(\SebastianBergmann\PHPCPD\Detector\Strategy\AbstractStrategy::class)]
#[CoversClass(\SebastianBergmann\PHPCPD\Detector\Strategy\DefaultStrategy::class)]
#[CoversClass(\SebastianBergmann\PHPCPD\Detector\Strategy\StrategyConfiguration::class)]
#[CoversClass(\SebastianBergmann\PHPCPD\Detector\Strategy\SuffixTree\ApproximateCloneDetectingSuffixTree::class)]
#[CoversClass(\SebastianBergmann\PHPCPD\Detector\Strategy\SuffixTree\CloneInfo::class)]
#[CoversClass(\SebastianBergmann\PHPCPD\Detector\Strategy\SuffixTree\PairList::class)]
#[CoversClass(\SebastianBergmann\PHPCPD\Detector\Strategy\SuffixTree\Sentinel::class)]
#[CoversClass(\SebastianBergmann\PHPCPD\Detector\Strategy\SuffixTree\SuffixTree::class)]
#[CoversClass(\SebastianBergmann\PHPCPD\Detector\Strategy\SuffixTree\SuffixTreeHashTable::class)]
#[CoversClass(\SebastianBergmann\PHPCPD\Detector\Strategy\SuffixTree\Token::class)]
#[CoversClass(\SebastianBergmann\PHPCPD\Detector\Strategy\SuffixTreeStrategy::class)]
#[UsesClass(\SebastianBergmann\PHPCPD\CodeClone::class)]
#[UsesClass(\SebastianBergmann\PHPCPD\CodeCloneFile::class)]
#[UsesClass(\SebastianBergmann\PHPCPD\CodeCloneMap::class)]
final class EditDistanceTest extends TestCase
{
    public function testEditDistanceWithSuffixtree(): void
    {
        $argv      = [1 => '.', '--min-tokens', '60'];
        $arguments = (new ArgumentsBuilder)->build($argv);
        $config    = new StrategyConfiguration($arguments);
        $strategy  = new SuffixTreeStrategy($config);

        $clones = (new Detector($strategy))->copyPasteDetection(
            [
                __DIR__ . '/../fixture/editdistance1.php',
                __DIR__ . '/../fixture/editdistance2.php',
            ],
        );

        $clones = $clones->clones();
        $this->assertCount(1, $clones);
    }

    public function testEditDistanceWithRabinkarp(): void
    {
        $argv      = [1 => '.', '--min-tokens', '60'];
        $arguments = (new ArgumentsBuilder)->build($argv);
        $config    = new StrategyConfiguration($arguments);
        $strategy  = new DefaultStrategy($config);

        $clones = (new Detector($strategy))->copyPasteDetection(
            [
                __DIR__ . '/../fixture/editdistance1.php',
                __DIR__ . '/../fixture/editdistance2.php',
            ],
        );

        $clones = $clones->clones();
        $this->assertCount(0, $clones);
    }
}
