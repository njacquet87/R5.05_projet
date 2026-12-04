<?php

namespace App\Tests\Entity;

use App\Entity\JeuVideo;
use PHPUnit\Framework\TestCase;

class JeuVideoTest extends TestCase {
    
    public function testConstructorInitializesEmptyCollects(): void
    {
        $jeuVideo = new JeuVideo();
        $this->assertInstanceOf(\Doctrine\Common\Collections\Collection::class, $jeuVideo->getCollects());
        $this->assertCount(0, $jeuVideo->getCollects());
    }

    public function testAddCollectKeepsBothSidesInSync(): void
    {
        $jeuVideo = new JeuVideo();
        $collect = new \App\Entity\Collect();
        $jeuVideo->addCollect($collect);
        $this->assertCount(1, $jeuVideo->getCollects());
        $this->assertSame($jeuVideo, $collect->getJeuVideo());
    }

    public function testAddingSameCollectTwiceDoesNotDuplicateIt(): void
    {
        $jeuVideo = new JeuVideo();
        $collect = new \App\Entity\Collect();
        $jeuVideo->addCollect($collect);
        $jeuVideo->addCollect($collect);
        $this->assertCount(1, $jeuVideo->getCollects());
    }

    public function testRemoveCollectRemovesItAndClearsOwningSide(): void
    {
        $jeuVideo = new JeuVideo();
        $collect = new \App\Entity\Collect();
        $jeuVideo->addCollect($collect);
        $jeuVideo->removeCollect($collect);
        $this->assertCount(0, $jeuVideo->getCollects());
        $this->assertNull($collect->getJeuVideo());
    }
}