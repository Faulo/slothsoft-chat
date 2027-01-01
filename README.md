Chat Module
===========
[![Packagist Version](https://img.shields.io/packagist/v/slothsoft/chat)](https://packagist.org/packages/slothsoft/chat)
[![PHP Version Support](https://img.shields.io/packagist/php-v/slothsoft/chat)](https://www.php.net/)
[![Documentation](https://img.shields.io/badge/docs-reference-blue.svg)](https://faulo.github.io/slothsoft-chat/)
[![Test Status](https://github.com/Faulo/slothsoft-chat/actions/workflows/ci-tests.yml/badge.svg)](https://github.com/Faulo/slothsoft-chat/actions/workflows/ci-tests.yml)
[![license badge](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)

A Farah module that renders a simple shoutbox.

Chat requires PHP 8.2 or newer. Composer installs Farah (`^2.1`), Core (`^1.18`) and SSE (`^1.12.3`) automatically.

Minecraft RCON configuration
----------------------------

Posting messages to `minecraft_log` requires these environment variables in the PHP runtime:

- `MINECRAFT_RCON_ADDRESS`: Minecraft server address.
- `MINECRAFT_RCON_PORT`: RCON port, for example `25575`.
- `MINECRAFT_RCON_PASSWORD`: RCON password.

These replace the PHP constants with the same names. If any are unset or empty, posting throws a `RuntimeException` listing all missing variable names before sending or storing the message. Other chat tables do not require RCON configuration.
