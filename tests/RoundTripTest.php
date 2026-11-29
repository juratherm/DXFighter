<?php

use PHPUnit\Framework\TestCase;
use DXFighter\DXFighter;
use DXFighter\lib\Arc;
use DXFighter\lib\Block;
use DXFighter\lib\Circle;
use DXFighter\lib\Ellipse;
use DXFighter\lib\Insert;
use DXFighter\lib\Line;
use DXFighter\lib\LWPolyline;
use DXFighter\lib\Polyline;
use DXFighter\lib\Spline;
use DXFighter\lib\Text;
require_once('./DXFighter.php');

/**
 * Writes a drawing, reads it back and expects the same entities.
 */
final class RoundTripTest extends TestCase {
  private $file;

  protected function setUp(): void {
    $this->file = tempnam(sys_get_temp_dir(), 'dxf');
  }

  protected function tearDown(): void {
    @unlink($this->file);
  }

  private function readBack(DXFighter $dxf): DXFighter {
    $dxf->saveAs($this->file);
    return new DXFighter($this->file);
  }

  /**
   * Group code / value pairs of an entity, without the handles a new read hands out.
   */
  private static function withoutHandles($entity): array {
    $pairs = array_chunk(explode(PHP_EOL, $entity->render()), 2);
    return array_values(array_filter($pairs, function ($pair) {
      return !in_array($pair[0], ['5', '330'], true);
    }));
  }

  public function testReadsBackEveryEntityTypeItCanRead(): void {
    $dxf = new DXFighter();
    $line = new Line([1, 2, 0], [3, 4, 0]);
    $line->setColor(3);
    $dxf->addEntity($line);
    $dxf->addEntity(new Circle([5, 6, 0], 7));
    $dxf->addEntity(new Arc([1, 1, 0], 2, 30, 120));
    $dxf->addEntity(new Ellipse([0, 0, 0], [10, 0, 0], 0.5));
    $dxf->addEntity(new Text('Behälter 1', [1, 2, 0], 3));
    $lwpolyline = new LWPolyline();
    $lwpolyline->addPoint([0, 0, 0])->addPoint([5, 0, 0], 0.5)->addPoint([5, 5, 0]);
    $dxf->addEntity($lwpolyline);
    $polyline = new Polyline(3);
    $polyline->addPoint([0, 0, 0])->addPoint([1, 2, 3]);
    $dxf->addEntity($polyline);
    $spline = new Spline(3);
    foreach ([[0, 0, 0], [1, 2, 0], [3, 2, 0], [4, 0, 0]] as $point) {
      $spline->addPoint($point);
    }
    foreach ([0, 0, 0, 0, 1, 1, 1, 1] as $knot) {
      $spline->addKnot($knot);
    }
    $dxf->addEntity($spline);
    $dxf->addEntity(new Insert('Pump', [5, 5, 0], [2, 2, 1], 45));

    $written = $dxf->getEntities();
    $read = $this->readBack($dxf)->getEntities();

    $this->assertSame(array_map('get_class', $written), array_map('get_class', $read));
    foreach ($written as $i => $entity) {
      $this->assertSame(self::withoutHandles($entity), self::withoutHandles($read[$i]), get_class($entity));
    }
  }

  public function testKeepsTheEntitiesOfEachBlockApart(): void {
    $dxf = new DXFighter();
    $pump = new Block('Pump');
    $pump->addEntity(new Line([0, 0, 0], [1, 0, 0]));
    $dxf->getBlocks()->addItem($pump);
    $valve = new Block('Valve');
    $valve->addEntity(new Circle([0, 0, 0], 2));
    $dxf->getBlocks()->addItem($valve);

    $blocks = [];
    foreach ($this->readBack($dxf)->getBlocks()->getItems() as $block) {
      $blocks[$block->getName()] = array_map('get_class', $block->getEntities());
    }

    // Block names are written in upper case
    $this->assertSame([Line::class], $blocks['PUMP']);
    $this->assertSame([Circle::class], $blocks['VALVE']);
  }
}
