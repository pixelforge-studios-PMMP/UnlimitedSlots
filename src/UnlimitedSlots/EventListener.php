<?php

namespace UnlimitedSlots;

use aquarelay\event\default\server\QueryRegenerateEvent;
use aquarelay\event\Listener;

class EventListener implements Listener {

  public function onQuery(QueryRegenerateEvent $event) {
      $event->setMaxPlayers($event->getCurrentPlayers() + Main::getInstance()->getConfig()->get("extra-slots", 0));
  }

}