<?php

use PHPUnit\Framework\TestCase;
use DXFighter\lib\Arc;
require_once('./DXFighter.php');

final class ArcTest extends TestCase {
  public function testRendersAnArc(): void {
    $arc = new Arc(array(1, 2, 0), 5, 30, 120);
    $id = $arc->getHandle();

    $this->assertEquals(
      "0\nARC\n5\n".$id."\n330\n0\n100\nAcDbEntity\n67\n0\n8\n0\n6\nBYLAYER\n62\n256\n48\n1\n60\n0\n100\nAcDbCircle\n39\n0\n10\n1.000\n20\n2.000\n30\n0.000\n40\n5\n210\n0.000\n220\n0.000\n230\n1.000\n100\nAcDbArc\n50\n30\n51\n120",
      $arc->render()
    );
  }
}
