<?php

namespace UnlimitedSlots;

use aquarelay\plugin\Plugin;
use aquarelay\utils\InstanceTrait;

class Main extends Plugin {

    use InstanceTrait;

    public function onEnable(): void{
        $this->setInstance($this);
        $this->saveResource("config.yml");
        $this->registerEvent(new EventListener());
    }
}
