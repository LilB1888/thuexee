<?php

namespace Tests\Unit;

use App\Support\ImageOrientation;
use PHPUnit\Framework\TestCase;

class ImageOrientationTest extends TestCase
{
    public function test_orientation_6_rotates_90_degrees_clockwise(): void
    {
        // 16x8 image with left 8x8 block red -> 90 deg CW yields 8x16 with top 8x8 block red
        $path = $this->createTestJpeg();

        $applied = ImageOrientation::applyOrientationFromFile($path, 6, 100);
        $this->assertTrue($applied);

        $info = getimagesize($path);
        $this->assertSame(8, $info[0]);
        $this->assertSame(16, $info[1]);

        $img = imagecreatefromjpeg($path);
        $this->assertIsRedPixel(imagecolorat($img, 4, 4));
        $this->assertIsWhitePixel(imagecolorat($img, 4, 12));
        imagedestroy($img);
        @unlink($path);
    }

    public function test_orientation_8_rotates_90_degrees_counter_clockwise(): void
    {
        // 16x8 image with left 8x8 block red -> 90 deg CCW yields 8x16 with bottom 8x8 block red
        $path = $this->createTestJpeg();

        $applied = ImageOrientation::applyOrientationFromFile($path, 8, 100);
        $this->assertTrue($applied);

        $info = getimagesize($path);
        $this->assertSame(8, $info[0]);
        $this->assertSame(16, $info[1]);

        $img = imagecreatefromjpeg($path);
        $this->assertIsWhitePixel(imagecolorat($img, 4, 4));
        $this->assertIsRedPixel(imagecolorat($img, 4, 12));
        imagedestroy($img);
        @unlink($path);
    }

    public function test_orientation_3_rotates_180_degrees(): void
    {
        // 16x8 image with left 8x8 block red -> 180 deg yields 16x8 with right 8x8 block red
        $path = $this->createTestJpeg();

        $applied = ImageOrientation::applyOrientationFromFile($path, 3, 100);
        $this->assertTrue($applied);

        $info = getimagesize($path);
        $this->assertSame(16, $info[0]);
        $this->assertSame(8, $info[1]);

        $img = imagecreatefromjpeg($path);
        $this->assertIsWhitePixel(imagecolorat($img, 4, 4));
        $this->assertIsRedPixel(imagecolorat($img, 12, 4));
        imagedestroy($img);
        @unlink($path);
    }

    public function test_orientation_2_flips_horizontally(): void
    {
        // 16x8 image with left 8x8 block red -> horizontal flip yields 16x8 with right 8x8 block red
        $path = $this->createTestJpeg();

        $applied = ImageOrientation::applyOrientationFromFile($path, 2, 100);
        $this->assertTrue($applied);

        $img = imagecreatefromjpeg($path);
        $this->assertIsWhitePixel(imagecolorat($img, 4, 4));
        $this->assertIsRedPixel(imagecolorat($img, 12, 4));
        imagedestroy($img);
        @unlink($path);
    }

    private function createTestJpeg(): string
    {
        $img = imagecreatetruecolor(16, 8);
        $white = imagecolorallocate($img, 255, 255, 255);
        $red = imagecolorallocate($img, 255, 0, 0);
        imagefill($img, 0, 0, $white);
        imagefilledrectangle($img, 0, 0, 7, 7, $red);

        $path = tempnam(sys_get_temp_dir(), 'ori_test_').'.jpg';
        imagejpeg($img, $path, 100);
        imagedestroy($img);

        return $path;
    }

    private function assertIsRedPixel(int $rgb): void
    {
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;

        $this->assertGreaterThan(200, $r);
        $this->assertLessThan(60, $g);
        $this->assertLessThan(60, $b);
    }

    private function assertIsWhitePixel(int $rgb): void
    {
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;

        $this->assertGreaterThan(200, $r);
        $this->assertGreaterThan(200, $g);
        $this->assertGreaterThan(200, $b);
    }
}
