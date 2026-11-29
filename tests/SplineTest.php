<?php

use PHPUnit\Framework\TestCase;
use DXFighter\lib\Spline;
require_once('./DXFighter.php');

final class SplineTest extends TestCase {
  public function testRendersKnotsBeforeControlPoints(): void {
    $spline = new Spline(3);
    foreach (array(array(0, 0, 0), array(1, 2, 0), array(3, 2, 0), array(4, 0, 0)) as $point) {
      $spline->addPoint($point);
    }
    foreach (array(0, 0, 0, 0, 1, 1, 1, 1) as $knot) {
      $spline->addKnot($knot);
    }
    $id = $spline->getHandle();

    $this->assertEquals(
      "0\nSPLINE\n5\n".$id."\n330\n0\n100\nAcDbEntity\n67\n0\n8\n0\n6\nBYLAYER\n62\n256\n48\n1\n60\n0\n100\nAcDbSpline\n210\n0.000\n220\n0.000\n230\n0.000\n70\n0\n71\n3\n72\n8\n73\n4\n74\n0\n42\n0.0000001\n43\n0.0000001\n44\n0.0000000001\n12\n0.000\n22\n0.000\n32\n0.000\n13\n0.000\n23\n0.000\n33\n0.000\n40\n0\n40\n0\n40\n0\n40\n0\n40\n1\n40\n1\n40\n1\n40\n1\n10\n0.000\n20\n0.000\n30\n0.000\n10\n1.000\n20\n2.000\n30\n0.000\n10\n3.000\n20\n2.000\n30\n0.000\n10\n4.000\n20\n0.000\n30\n0.000",
      $spline->render()
    );
  }
}
