# ⛅ WeatherControl — PocketMine-MP 5

**Advanced weather control plugin for PocketMine-MP 5 (PMMP5) — Minecraft Bedrock Edition servers.**

Control the weather on your server with a single command. Supports rain, thunder, and clear sky with beautiful effects and multilingual support.

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![PocketMine-MP](https://img.shields.io/badge/PocketMine--MP-5.x-green.svg)](https://github.com/pmmp/PocketMine-MP)
[![API](https://img.shields.io/badge/API-5.0.0-orange.svg)](https://github.com/pmmp/PocketMine-MP)

---

## Features

- 🌤 **Clear Weather** — set the sky to clear
- 🌧 **Rain** — make it rain with particle effects
- ⛈ **Thunder** — enable thunderstorm with lightning
- 🌍 **Per-world support** — change weather in specific worlds
- 🌐 **Multilingual** — English and Russian (configurable)
- 📢 **Broadcast** — notify all players about weather changes
- ⚡ **Lightweight** — zero lag, optimized for performance

## Installation

1. Download the latest `.phar` from [Releases](https://github.com/w1zardz/weather-pmmp5/releases)
2. Place it in your server's `plugins/` folder
3. Restart the server
4. Edit `plugin_data/WeatherControl/config.yml` to customize

## Commands

| Command | Description |
|---|---|
| `/weather clear [world]` | Set weather to clear |
| `/weather rain [world]` | Start rain |
| `/weather thunder [world]` | Start thunderstorm |

## Permissions

| Permission | Description | Default |
|---|---|---|
| `weathercontrol.command` | Access to /weather command | OP |

## Configuration

```yaml
# Language: "en" (English) or "ru" (Russian)
language: "en"

# Default weather on world load
default-weather: "clear"

# Broadcast weather changes to players
broadcast-changes: true
```

## Supported Platforms

- **PocketMine-MP 5.x** (API 5.0.0+)
- **Minecraft Bedrock Edition** (1.20+)
- **Minecraft Pocket Edition** (mobile clients)
- Windows, Linux, macOS servers

## Links

- 🌐 [Website](https://w1zardz.github.io/weather-pmmp5/)
- 📦 [PocketMine-MP](https://github.com/pmmp/PocketMine-MP)
- 🐛 [Issues](https://github.com/w1zardz/weather-pmmp5/issues)

## License

MIT License — see [LICENSE](LICENSE) for details.
