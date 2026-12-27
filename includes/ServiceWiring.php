<?php

use DiscordAuth\DiscordGuildClient;
use MediaWiki\MediaWikiServices;

/** @phpcs-require-sorted-array */
return [
	'DiscordGuildClient' => static function ( MediaWikiServices $services ): DiscordGuildClient {
		return new DiscordGuildClient(
			$services->getHttpRequestFactory(),
			(string)$services->getMainConfig()->get( 'DiscordAuthBotToken' )
		);
	},
];
