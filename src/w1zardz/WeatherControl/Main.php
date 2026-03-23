<?php

declare(strict_types=1);

namespace w1zardz\WeatherControl;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\event\Listener;
use pocketmine\player\Player;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\Config;
use pocketmine\world\World;

class Main extends PluginBase implements Listener{

	private array $messages = [];
	private string $lang;

	protected function onEnable() : void{
		$this->saveDefaultConfig();
		$this->saveResource("lang/en.yml");
		$this->saveResource("lang/ru.yml");

		$this->lang = $this->getConfig()->get("language", "en");
		$this->loadLanguage();

		$this->getServer()->getPluginManager()->registerEvents($this, $this);
		$this->getLogger()->info("WeatherControl enabled! Language: " . $this->lang);
	}

	private function loadLanguage() : void{
		$langFile = $this->getDataFolder() . "lang/" . $this->lang . ".yml";
		if(!file_exists($langFile)){
			$this->getLogger()->warning("Language file '$this->lang' not found, falling back to English.");
			$langFile = $this->getDataFolder() . "lang/en.yml";
		}
		$config = new Config($langFile, Config::YAML);
		$this->messages = $config->getAll();
	}

	private function getMessage(string $key, array $params = []) : string{
		$msg = $this->messages[$key] ?? $key;
		foreach($params as $k => $v){
			$msg = str_replace("{" . $k . "}", $v, $msg);
		}
		return ($this->messages["prefix"] ?? "") . $msg;
	}

	private function getWeatherName(string $type) : string{
		return $this->messages["weather-name-" . $type] ?? $type;
	}

	public function onCommand(CommandSender $sender, Command $command, string $label, array $args) : bool{
		if($command->getName() !== "weather"){
			return false;
		}

		if(!$sender->hasPermission("weathercontrol.command")){
			$sender->sendMessage($this->getMessage("no-permission"));
			return true;
		}

		if(count($args) < 1){
			$sender->sendMessage($this->getMessage("usage"));
			return true;
		}

		$weatherType = strtolower($args[0]);
		if(!in_array($weatherType, ["clear", "rain", "thunder"], true)){
			$sender->sendMessage($this->getMessage("weather-invalid"));
			return true;
		}

		$world = null;
		if(isset($args[1])){
			$worldManager = $this->getServer()->getWorldManager();
			$world = $worldManager->getWorldByName($args[1]);
			if($world === null){
				$sender->sendMessage($this->getMessage("world-not-found", ["world" => $args[1]]));
				return true;
			}
		}elseif($sender instanceof Player){
			$world = $sender->getWorld();
		}else{
			$sender->sendMessage($this->getMessage("console-specify-world"));
			return true;
		}

		$this->setWeather($world, $weatherType, $sender);
		return true;
	}

	private function setWeather(World $world, string $type, ?CommandSender $sender = null) : void{
		$weatherName = $this->getWeatherName($type);
		$worldName = $world->getFolderName();

		match($type){
			"clear" => $this->applyClear($world),
			"rain" => $this->applyRain($world),
			"thunder" => $this->applyThunder($world),
		};

		if($sender !== null){
			$sender->sendMessage($this->getMessage("weather-changed", [
				"weather" => $weatherName,
				"world" => $worldName,
			]));
		}

		if($this->getConfig()->get("broadcast-changes", true)){
			$broadcastMsg = $this->getMessage("weather-broadcast", [
				"weather" => $weatherName,
				"world" => $worldName,
			]);
			foreach($world->getPlayers() as $player){
				if($sender instanceof Player && $player === $sender){
					continue;
				}
				$player->sendMessage($broadcastMsg);
			}
		}
	}

	private function applyClear(World $world) : void{
		foreach($world->getPlayers() as $player){
			$pk = new \pocketmine\network\mcpe\protocol\LevelEventPacket();
			$pk->eventId = \pocketmine\network\mcpe\protocol\LevelEventPacket::EVENT_STOP_RAIN;
			$pk->eventData = 0;
			$player->getNetworkSession()->sendDataPacket($pk);

			$pk2 = new \pocketmine\network\mcpe\protocol\LevelEventPacket();
			$pk2->eventId = \pocketmine\network\mcpe\protocol\LevelEventPacket::EVENT_STOP_THUNDER;
			$pk2->eventData = 0;
			$player->getNetworkSession()->sendDataPacket($pk2);
		}
	}

	private function applyRain(World $world) : void{
		foreach($world->getPlayers() as $player){
			$pk = new \pocketmine\network\mcpe\protocol\LevelEventPacket();
			$pk->eventId = \pocketmine\network\mcpe\protocol\LevelEventPacket::EVENT_START_RAIN;
			$pk->eventData = 65535;
			$player->getNetworkSession()->sendDataPacket($pk);

			$pk2 = new \pocketmine\network\mcpe\protocol\LevelEventPacket();
			$pk2->eventId = \pocketmine\network\mcpe\protocol\LevelEventPacket::EVENT_STOP_THUNDER;
			$pk2->eventData = 0;
			$player->getNetworkSession()->sendDataPacket($pk2);
		}
	}

	private function applyThunder(World $world) : void{
		foreach($world->getPlayers() as $player){
			$pk = new \pocketmine\network\mcpe\protocol\LevelEventPacket();
			$pk->eventId = \pocketmine\network\mcpe\protocol\LevelEventPacket::EVENT_START_RAIN;
			$pk->eventData = 65535;
			$player->getNetworkSession()->sendDataPacket($pk);

			$pk2 = new \pocketmine\network\mcpe\protocol\LevelEventPacket();
			$pk2->eventId = \pocketmine\network\mcpe\protocol\LevelEventPacket::EVENT_START_THUNDER;
			$pk2->eventData = 65535;
			$player->getNetworkSession()->sendDataPacket($pk2);
		}
	}
}
