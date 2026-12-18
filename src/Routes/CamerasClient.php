<?php

namespace Seam\Routes;

use GuzzleHttp\ClientInterface;
use Seam\Http\Body;
use Seam\Http\ResolveActionAttempt;
use Seam\Resources\ActionAttempt;

class CamerasClient
{
    private ClientInterface $client;

    /**
     * @var array{wait_for_action_attempt: bool|array{timeout?: float, polling_interval?: float}}
     */
    private array $defaults;
    public CamerasLiveViewsClient $live_views;
    /**
     * @param array{wait_for_action_attempt: bool|array{timeout?: float, polling_interval?: float}} $defaults
     */
    public function __construct(ClientInterface $client, array $defaults)
    {
        $this->client = $client;
        $this->defaults = $defaults;
        $this->live_views = new CamerasLiveViewsClient($client, $defaults);
    }

    /**
     * Retrieves a short video clip captured for a camera event. Use the returned action attempt to track provider-hosted media retrieval.
     *
     * @param string $event_id ID of the camera event whose clip you want to retrieve.
     * @param bool|array|null $wait_for_action_attempt Whether to wait for the action attempt to finish, optionally with timeout and polling_interval in seconds. Defaults to the value set on the client.
     * @return ActionAttempt OK
     */
    public function get_clip(
        string $event_id,
        bool|array|null $wait_for_action_attempt = null,
    ): ActionAttempt {
        $request_payload = [];

        $request_payload["event_id"] = $event_id;

        $res = Body::decode(
            $this->client->request("POST", "/cameras/get_clip", [
                "json" => (object) $request_payload,
            ]),
        );

        return ResolveActionAttempt::resolve_action_attempt(
            ActionAttempt::from_json(
                Body::read($res, "action_attempt", "/cameras/get_clip"),
            ),
            $this->client,
            $wait_for_action_attempt ??
                $this->defaults["wait_for_action_attempt"],
        );
    }

    /**
     * Retrieves a representative still image captured for a camera event. Use the returned action attempt to track provider-hosted media retrieval.
     *
     * @param string $event_id ID of the camera event whose image you want to retrieve.
     * @param bool|array|null $wait_for_action_attempt Whether to wait for the action attempt to finish, optionally with timeout and polling_interval in seconds. Defaults to the value set on the client.
     * @return ActionAttempt OK
     */
    public function get_image(
        string $event_id,
        bool|array|null $wait_for_action_attempt = null,
    ): ActionAttempt {
        $request_payload = [];

        $request_payload["event_id"] = $event_id;

        $res = Body::decode(
            $this->client->request("POST", "/cameras/get_image", [
                "json" => (object) $request_payload,
            ]),
        );

        return ResolveActionAttempt::resolve_action_attempt(
            ActionAttempt::from_json(
                Body::read($res, "action_attempt", "/cameras/get_image"),
            ),
            $this->client,
            $wait_for_action_attempt ??
                $this->defaults["wait_for_action_attempt"],
        );
    }
}
