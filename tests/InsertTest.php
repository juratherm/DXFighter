<?php

use PHPUnit\Framework\TestCase;
use DXFighter\lib\Insert;
require_once('./DXFighter.php');

final class InsertTest extends TestCase {
  public function testRendersAnInsertWithUpperCaseBlockName(): void {
    $insert = new Insert('Tank', array(5, 5, 0), array(2, 2, 1), 45);
    $insert->move(array(1, -1, 0));
    $id = $insert->getHandle();

    $this->assertEquals(
      "0\nINSERT\n5\n".$id."\n330\n0\n100\nAcDbEntity\n67\n0\n8\n0\n6\nBYLAYER\n62\n256\n48\n1\n60\n0\n100\nAcDbBlockReference\n2\nTANK\n10\n6.000\n20\n4.000\n30\n0.000\n41\n2\n42\n2\n43\n1\n50\n45",
      $insert->render()
    );
  }
}
