<?php

namespace JoinRanks;

use pocketmine\plugin\PluginBase as BasePHP;
use pocketmine\event\Listener as DarkoBR;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\Server;
use pocketmine\utils\Config;
use _64FF00\PurePerms\PurePerms;

class Main extends BasePHP implements DarkoBR {

    private $config;
    private $purePerms = null;

    public function onEnable(){
        $this->saveDefaultConfig();
        $this->config = $this->getConfig();

        $this->purePerms = $this->getServer()->getPluginManager()->getPlugin("PurePerms");
        if (!$this->purePerms instanceof PurePerms){
            $this->getLogger()->error("PurePerms no está cargado. Desactivando plugin.");
            $this->getServer()->getPluginManager()->disablePlugin($this);
            return;
        }

        $this->getServer()->getPluginManager()->registerEvents($this, $this);
    }

    public function onJoin(PlayerJoinEvent $event){
        $player = $event->getPlayer();
        $group = $this->purePerms->getUserDataMgr()->getGroup($player);

        if ($group === null) return;

        $groupName = $group->getName();
        $mensajes = $this->config->get("rango-mensajes", []);

        if (!isset($mensajes[$groupName])) return;

        $mensaje = str_replace("{player}", $player->getName(), $mensajes[$groupName]);
        Server::getInstance()->broadcastMessage($mensaje);
    }
}