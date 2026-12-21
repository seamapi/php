<?php

namespace Seam\Routes;

use GuzzleHttp\ClientInterface;
use Seam\Http\Body;
use Seam\Http\ResolveActionAttempt;
use Seam\NullValue;
use Seam\Resources\AccessMethod;
use Seam\Resources\ActionAttempt;
use Seam\Resources\Batch;

class AccessMethodsClient
{
    private ClientInterface $client;

    /**
     * @var array{wait_for_action_attempt: bool|array{timeout?: float, polling_interval?: float}}
     */
    private array $defaults;
    public AccessMethodsUnmanagedClient $unmanaged;
    /**
     * @param array{wait_for_action_attempt: bool|array{timeout?: float, polling_interval?: float}} $defaults
     */
    public function __construct(ClientInterface $client, array $defaults)
    {
        $this->client = $client;
        $this->defaults = $defaults;
        $this->unmanaged = new AccessMethodsUnmanagedClient($client, $defaults);
    }

    /**
     * Assigns a card, identified by `card_number`, to a card-mode access method. On access systems that use pre-registered cards, the card must already be registered on the access system. On access systems that accept any card number, Seam records the number on the access system for the access method's card. Assigning a card credential also triggers issuance of the access method.
     *
     * @param string $access_method_id ID of the `access_method` to assign the credential to.
     * @param string $card_number Card number of the credential to assign.
     * @param bool|array|null $wait_for_action_attempt Whether to wait for the action attempt to finish, optionally with timeout and polling_interval in seconds. Defaults to the value set on the client.
     * @return ActionAttempt OK
     */
    public function assign_card(
        string $access_method_id,
        string $card_number,
        bool|array|null $wait_for_action_attempt = null,
    ): ActionAttempt {
        $request_payload = [];

        $request_payload["access_method_id"] = $access_method_id;
        $request_payload["card_number"] = $card_number;

        $res = Body::decode(
            $this->client->request("POST", "/access_methods/assign_card", [
                "json" => (object) $request_payload,
            ]),
        );

        return ResolveActionAttempt::resolve_action_attempt(
            ActionAttempt::from_json(
                Body::read(
                    $res,
                    "action_attempt",
                    "/access_methods/assign_card",
                ),
            ),
            $this->client,
            $wait_for_action_attempt ??
                $this->defaults["wait_for_action_attempt"],
        );
    }

    /**
     * Deletes an access method.
     *
     * @param string $access_grant_id ID of access grant whose access methods should be deleted.
     * @param string $access_method_id ID of access method to delete.
     * @param string $reservation_key Reservation key of the access grant whose access methods should be deleted.
     * @return void OK
     * @deprecated Access methods are managed by their access grant. Some workflows still need this endpoint today; access grant routes will replace it for them soon.
     */
    public function delete(
        ?string $access_grant_id = null,
        ?string $access_method_id = null,
        ?string $reservation_key = null,
    ): void {
        $request_payload = [];

        if ($access_grant_id !== null) {
            $request_payload["access_grant_id"] = $access_grant_id;
        }
        if ($access_method_id !== null) {
            $request_payload["access_method_id"] = $access_method_id;
        }
        if ($reservation_key !== null) {
            $request_payload["reservation_key"] = $reservation_key;
        }
        \Seam\Http\RequestParameters::requireAtLeastOne(
            "/access_methods/delete",
            $request_payload,
            ["access_grant_id", "access_method_id", "reservation_key"],
        );

        $this->client->request("DELETE", "/access_methods/delete", [
            "query" => $request_payload,
        ]);
    }

    /**
     * Encodes an existing access method onto a plastic card placed on the specified [encoder](https://www.seam.co/docs/low-level-apis/access-systems/working-with-card-encoders-and-scanners).
     *
     * @param string $access_method_id ID of the `access_method` to encode onto a card.
     * @param string $acs_encoder_id ID of the `acs_encoder` to use to encode the `access_method`.
     * @param bool|array|null $wait_for_action_attempt Whether to wait for the action attempt to finish, optionally with timeout and polling_interval in seconds. Defaults to the value set on the client.
     * @return ActionAttempt OK
     */
    public function encode(
        string $access_method_id,
        string $acs_encoder_id,
        bool|array|null $wait_for_action_attempt = null,
    ): ActionAttempt {
        $request_payload = [];

        $request_payload["access_method_id"] = $access_method_id;
        $request_payload["acs_encoder_id"] = $acs_encoder_id;

        $res = Body::decode(
            $this->client->request("POST", "/access_methods/encode", [
                "json" => (object) $request_payload,
            ]),
        );

        return ResolveActionAttempt::resolve_action_attempt(
            ActionAttempt::from_json(
                Body::read($res, "action_attempt", "/access_methods/encode"),
            ),
            $this->client,
            $wait_for_action_attempt ??
                $this->defaults["wait_for_action_attempt"],
        );
    }

    /**
     * Gets an access method.
     *
     * @param string $access_method_id ID of access method to get.
     * @return AccessMethod OK
     */
    public function get(string $access_method_id): AccessMethod
    {
        $request_payload = [];

        $request_payload["access_method_id"] = $access_method_id;

        $res = Body::decode(
            $this->client->request("GET", "/access_methods/get", [
                "query" => $request_payload,
            ]),
        );

        return AccessMethod::from_json(
            Body::read($res, "access_method", "/access_methods/get"),
        );
    }

    /**
     * Gets the current QR code of a specified `qr_code` access method. Returns an [action attempt](https://www.seam.co/docs/core-concepts/action-attempts) whose result contains the QR code as an SVG image.
     *
     * @param string $access_method_id ID of the `qr_code` access method whose QR code to get.
     * @param bool|array|null $wait_for_action_attempt Whether to wait for the action attempt to finish, optionally with timeout and polling_interval in seconds. Defaults to the value set on the client.
     * @return ActionAttempt OK
     */
    public function get_qr_code(
        string $access_method_id,
        bool|array|null $wait_for_action_attempt = null,
    ): ActionAttempt {
        $request_payload = [];

        $request_payload["access_method_id"] = $access_method_id;

        $res = Body::decode(
            $this->client->request("POST", "/access_methods/get_qr_code", [
                "json" => (object) $request_payload,
            ]),
        );

        return ResolveActionAttempt::resolve_action_attempt(
            ActionAttempt::from_json(
                Body::read(
                    $res,
                    "action_attempt",
                    "/access_methods/get_qr_code",
                ),
            ),
            $this->client,
            $wait_for_action_attempt ??
                $this->defaults["wait_for_action_attempt"],
        );
    }

    /**
     * Gets all related resources for one or more Access Methods.
     *
     * @param list<string> $access_method_ids IDs of the access methods that you want to get along with their related resources.
     * @param list<string> $exclude
     * @param list<string> $include
     * @return Batch OK
     */
    public function get_related(
        array $access_method_ids,
        ?array $exclude = null,
        ?array $include = null,
    ): Batch {
        $request_payload = [];

        $request_payload["access_method_ids"] = $access_method_ids;
        if ($exclude !== null) {
            $request_payload["exclude"] = $exclude;
        }
        if ($include !== null) {
            $request_payload["include"] = $include;
        }

        $res = Body::decode(
            $this->client->request("GET", "/access_methods/get_related", [
                "query" => $request_payload,
            ]),
        );

        return Batch::from_json(
            Body::read($res, "batch", "/access_methods/get_related"),
        );
    }

    /**
     * Lists all access methods, usually filtered by Access Grant.
     *
     * @param string $access_code_id ID of the access code by which to filter the returned access methods. Must be combined with `access_grant_id`, `access_grant_key`, or `acs_entrance_id`.
     * @param string $access_grant_id ID of Access Grant to list access methods for.
     * @param string $access_grant_key Key of Access Grant to list access methods for.
     * @param string $acs_entrance_id ID of the entrance for which you want to retrieve all access methods that grant access to it.
     * @param string $customer_key Customer key for which you want to list access methods.
     * @param string $device_id ID of the device by which to filter the returned access methods. Must be combined with `access_grant_id`, `access_grant_key`, or `acs_entrance_id`.
     * @param int $limit Maximum number of records to return per page.
     * @param string|NullValue $page_cursor Identifies the specific page of results to return, obtained from the previous page's `next_page_cursor`.
     * @param string $space_id ID of the space by which to filter the returned access methods. Must be combined with `access_grant_id`, `access_grant_key`, or `acs_entrance_id`.
     * @param callable|null $on_response Called with the raw response envelope, used by the paginator to read the pagination metadata.
     * @return array OK
     */
    public function list(
        ?string $access_code_id = null,
        ?string $access_grant_id = null,
        ?string $access_grant_key = null,
        ?string $acs_entrance_id = null,
        ?string $customer_key = null,
        ?string $device_id = null,
        ?int $limit = null,
        string|NullValue|null $page_cursor = null,
        ?string $space_id = null,
        ?callable $on_response = null,
    ): array {
        $request_payload = [];

        if ($access_code_id !== null) {
            $request_payload["access_code_id"] = $access_code_id;
        }
        if ($access_grant_id !== null) {
            $request_payload["access_grant_id"] = $access_grant_id;
        }
        if ($access_grant_key !== null) {
            $request_payload["access_grant_key"] = $access_grant_key;
        }
        if ($acs_entrance_id !== null) {
            $request_payload["acs_entrance_id"] = $acs_entrance_id;
        }
        if ($customer_key !== null) {
            $request_payload["customer_key"] = $customer_key;
        }
        if ($device_id !== null) {
            $request_payload["device_id"] = $device_id;
        }
        if ($limit !== null) {
            $request_payload["limit"] = $limit;
        }
        if ($page_cursor !== null) {
            $request_payload["page_cursor"] = $page_cursor;
        }
        if ($space_id !== null) {
            $request_payload["space_id"] = $space_id;
        }
        \Seam\Http\RequestParameters::requireAtLeastOne(
            "/access_methods/list",
            $request_payload,
            [
                "access_code_id",
                "access_grant_id",
                "access_grant_key",
                "acs_entrance_id",
                "customer_key",
                "device_id",
                "space_id",
            ],
        );

        $res = Body::decode(
            $this->client->request("GET", "/access_methods/list", [
                "query" => $request_payload,
            ]),
        );

        if ($on_response !== null) {
            $on_response($res);
        }

        return array_map(
            fn($r) => AccessMethod::from_json($r),
            Body::read_list($res, "access_methods", "/access_methods/list"),
        );
    }

    /**
     * Remotely unlocks a specified [entrance](https://www.seam.co/docs/low-level-apis/access-systems/retrieving-entrance-details) using the cloud key credential associated with an access method. Returns an action attempt that tracks the progress of the unlock operation.
     *
     * @param string $access_method_id ID of the cloud_key `access_method` to use for the unlock operation.
     * @param string $acs_entrance_id ID of the entrance to unlock.
     * @param bool|array|null $wait_for_action_attempt Whether to wait for the action attempt to finish, optionally with timeout and polling_interval in seconds. Defaults to the value set on the client.
     * @return ActionAttempt OK
     */
    public function unlock_door(
        string $access_method_id,
        string $acs_entrance_id,
        bool|array|null $wait_for_action_attempt = null,
    ): ActionAttempt {
        $request_payload = [];

        $request_payload["access_method_id"] = $access_method_id;
        $request_payload["acs_entrance_id"] = $acs_entrance_id;

        $res = Body::decode(
            $this->client->request("POST", "/access_methods/unlock_door", [
                "json" => (object) $request_payload,
            ]),
        );

        return ResolveActionAttempt::resolve_action_attempt(
            ActionAttempt::from_json(
                Body::read(
                    $res,
                    "action_attempt",
                    "/access_methods/unlock_door",
                ),
            ),
            $this->client,
            $wait_for_action_attempt ??
                $this->defaults["wait_for_action_attempt"],
        );
    }
}
