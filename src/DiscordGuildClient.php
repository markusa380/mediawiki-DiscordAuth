<?php

namespace DiscordAuth;

use MediaWiki\Http\HttpRequestFactory;
use MediaWiki\Json\FormatJson;
use RuntimeException;

class DiscordGuildClient {

	private const API_URL = 'https://discord.com/api/v10';

	public function __construct(
		private readonly HttpRequestFactory $httpRequestFactory,
		private readonly string $botToken
	) {
	}

	/**
	 * @throws RuntimeException if the user is not a member of the guild, or Discord cannot be asked
	 */
	public function getMember( string $guildId, string $userId ): array {
		return $this->get(
			"/guilds/$guildId/members/$userId",
			[ 404 => 'You are not a member of the Discord server' ]
		);
	}

	/**
	 * @throws RuntimeException if Discord cannot be asked
	 */
	public function getRoles( string $guildId ): array {
		return $this->get( "/guilds/$guildId/roles" );
	}

	private function get( string $path, array $errorsByHttpStatus = [] ): array {
		$request = $this->httpRequestFactory->create( self::API_URL . $path, [], __METHOD__ );
		$request->setHeader( 'Authorization', "Bot {$this->botToken}" );
		$isSuccessful = $request->execute()->isOK();
		$httpStatus = $request->getStatus();
		$body = $isSuccessful ? FormatJson::decode( $request->getContent(), true ) : null;

		if ( !is_array( $body ) ) {
			throw new RuntimeException(
				$errorsByHttpStatus[$httpStatus] ?? "The Discord API request failed (HTTP status $httpStatus)"
			);
		}

		return $body;
	}
}
