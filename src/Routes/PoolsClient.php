<?php

namespace Seam\Routes;

use GuzzleHttp\ClientInterface;
use Seam\Http\Body;
use Seam\Http\ResolveActionAttempt;
use Seam\Resources\ActionAttempt;
use Seam\Resources\Device;

class PoolsClient
{
    private ClientInterface $client;

    /**
     * @var array{wait_for_action_attempt: bool|array{timeout?: float, polling_interval?: float}}
     */
    private array $defaults;
    public PoolsSchedulesClient $schedules;
    /**
     * @param array{wait_for_action_attempt: bool|array{timeout?: float, polling_interval?: float}} $defaults
     */
    public function __construct(ClientInterface $client, array $defaults)
    {
        $this->client = $client;
        $this->defaults = $defaults;
        $this->schedules = new PoolsSchedulesClient($client, $defaults);
    }

    /**
     * Requests heating of specified pool or spa water to a set point. The set point must be within the range reported by the device's `properties.min_heating_set_point_*` and `properties.max_heating_set_point_*` fields. The returned action attempt stays `pending` until the pool controller reports the requested state back, and fails with `temperature_setting_not_confirmed` if it never does. To check whether the water supports temperature control, use `device.can_control_temperature`. While heating is on and the water is not circulating, the device carries a `water_not_circulating` warning, because the heater cannot heat water that is not flowing through it.
     *
     * @param string $device_id ID of the device for the pool or spa water that you want to heat.
     * @param float $heating_set_point_celsius Target water temperature in °C. Provide exactly one of `heating_set_point_celsius` and `heating_set_point_fahrenheit`.
     * @param float $heating_set_point_fahrenheit Target water temperature in °F. Provide exactly one of `heating_set_point_celsius` and `heating_set_point_fahrenheit`.
     * @param bool $will_start_circulation Indicates whether Seam starts water circulation if the water is not circulating when heating is requested. A heater only heats water that is flowing through it. Seam asks the pool controller to stop the circulation that it started once the water reaches the set point, heating is turned off, or 72 hours pass, and never stops circulation that it did not start. If the controller is offline, Seam sends the stop when it reconnects. Seam starts circulation only when it handles this request; if circulation stops later, Seam does not start it again. Not every pool or spa supports this: the request fails with `start_circulation_not_supported` if Seam cannot start circulation for the water.
     * @param bool|array|null $wait_for_action_attempt Whether to wait for the action attempt to finish, optionally with timeout and polling_interval in seconds. Defaults to the value set on the client.
     * @return ActionAttempt OK
     */
    public function heat(
        string $device_id,
        ?float $heating_set_point_celsius = null,
        ?float $heating_set_point_fahrenheit = null,
        ?bool $will_start_circulation = null,
        bool|array|null $wait_for_action_attempt = null,
    ): ActionAttempt {
        $request_payload = [];

        $request_payload["device_id"] = $device_id;
        if ($heating_set_point_celsius !== null) {
            $request_payload[
                "heating_set_point_celsius"
            ] = $heating_set_point_celsius;
        }
        if ($heating_set_point_fahrenheit !== null) {
            $request_payload[
                "heating_set_point_fahrenheit"
            ] = $heating_set_point_fahrenheit;
        }
        if ($will_start_circulation !== null) {
            $request_payload[
                "will_start_circulation"
            ] = $will_start_circulation;
        }

        $res = Body::decode(
            $this->client->request("POST", "/pools/heat", [
                "json" => (object) $request_payload,
            ]),
        );

        return ResolveActionAttempt::resolve_action_attempt(
            ActionAttempt::from_json(
                Body::read($res, "action_attempt", "/pools/heat"),
            ),
            $this->client,
            $wait_for_action_attempt ??
                $this->defaults["wait_for_action_attempt"],
        );
    }

    /**
     * Returns a list of all pool controllers, pools, and spas. Each controller lists its pools and spas in `child_device_ids`, and each pool or spa carries its controller in `parent_device_id`.
     *
     * @param string $connect_webview_id ID of the Connect Webview for which you want to list devices.
     * @param string $connected_account_id ID of the connected account for which you want to list devices.
     * @param string $customer_key Customer key for which you want to list devices.
     * @param string $device_type Device type by which you want to filter pool devices.
     * @param list<string> $device_types Array of device types by which you want to filter pool devices.
     * @return array OK
     */
    public function list(
        ?string $connect_webview_id = null,
        ?string $connected_account_id = null,
        ?string $customer_key = null,
        ?string $device_type = null,
        ?array $device_types = null,
    ): array {
        $request_payload = [];

        if ($connect_webview_id !== null) {
            $request_payload["connect_webview_id"] = $connect_webview_id;
        }
        if ($connected_account_id !== null) {
            $request_payload["connected_account_id"] = $connected_account_id;
        }
        if ($customer_key !== null) {
            $request_payload["customer_key"] = $customer_key;
        }
        if ($device_type !== null) {
            $request_payload["device_type"] = $device_type;
        }
        if ($device_types !== null) {
            $request_payload["device_types"] = $device_types;
        }

        $res = Body::decode(
            $this->client->request("GET", "/pools/list", [
                "query" => $request_payload,
            ]),
        );

        return array_map(
            fn($r) => Device::from_json($r),
            Body::read_list($res, "devices", "/pools/list"),
        );
    }

    /**
     * Turns off equipment that Seam controls for specified pool or spa water. To turn off only the temperature controller, pass `temperature_controller_mode: "off"`. If you omit every equipment option, Seam turns off all equipment that it controls for the water. Seam controls only the temperature controller today, so both requests do the same thing, but a request without options will also turn off any equipment that Seam adds control of later, such as lights. The set point is left unchanged. The returned action attempt stays `pending` until the pool controller reports temperature control as off, and fails with `temperature_setting_not_confirmed` if it never does. To check whether the water supports temperature control, use `device.can_control_temperature`.
     *
     * @param string $device_id ID of the device for the pool or spa water that you want to turn off.
     * @param string $temperature_controller_mode Pass `off` to turn off the temperature controller of the water. If you omit every equipment option, Seam turns off all equipment that it controls for the water.
     * @param bool|array|null $wait_for_action_attempt Whether to wait for the action attempt to finish, optionally with timeout and polling_interval in seconds. Defaults to the value set on the client.
     * @return ActionAttempt OK
     */
    public function turn_off(
        string $device_id,
        ?string $temperature_controller_mode = null,
        bool|array|null $wait_for_action_attempt = null,
    ): ActionAttempt {
        $request_payload = [];

        $request_payload["device_id"] = $device_id;
        if ($temperature_controller_mode !== null) {
            $request_payload[
                "temperature_controller_mode"
            ] = $temperature_controller_mode;
        }

        $res = Body::decode(
            $this->client->request("POST", "/pools/turn_off", [
                "json" => (object) $request_payload,
            ]),
        );

        return ResolveActionAttempt::resolve_action_attempt(
            ActionAttempt::from_json(
                Body::read($res, "action_attempt", "/pools/turn_off"),
            ),
            $this->client,
            $wait_for_action_attempt ??
                $this->defaults["wait_for_action_attempt"],
        );
    }
}
