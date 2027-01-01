<?php

namespace Seam\Routes;

use GuzzleHttp\ClientInterface;
use Seam\Http\Body;
use Seam\NullValue;
use Seam\Resources\PoolSchedule;

class PoolsSchedulesClient
{
    private ClientInterface $client;

    /**
     * @var array{wait_for_action_attempt: bool|array{timeout?: float, polling_interval?: float}}
     */
    private array $defaults;

    /**
     * @param array{wait_for_action_attempt: bool|array{timeout?: float, polling_interval?: float}} $defaults
     */
    public function __construct(ClientInterface $client, array $defaults)
    {
        $this->client = $client;
        $this->defaults = $defaults;
    }

    /**
     * Creates a pool schedule, which heats specified pool or spa water to a set point from `starts_at` until `ends_at`. When the schedule ends, Seam turns the heating off unless another schedule is active. When schedules on the same water overlap, Seam heats to the highest set point among them. The set point must be within the range reported by the device's `properties.min_heating_set_point_*` and `properties.max_heating_set_point_*` fields.
     *
     * @param string $device_id ID of the device for the pool or spa water that the schedule heats.
     * @param string $ends_at Date and time at which Seam stops heating for this schedule, in [ISO 8601](https://www.iso.org/iso-8601-date-and-time-format.html) format.
     * @param string $starts_at Date and time at which Seam starts heating the water, in [ISO 8601](https://www.iso.org/iso-8601-date-and-time-format.html) format. Heating can take hours, so set this early enough for the water to reach the set point.
     * @param mixed $temperature_setting Temperature setting that Seam applies during the schedule.
     * @param string $name Name of the pool schedule.
     * @param string $pool_schedule_key Your key for the pool schedule, for example the ID of the reservation it heats the pool for. Use it to find the schedule with `/pools/schedules/list`.
     * @return PoolSchedule OK
     */
    public function create(
        string $device_id,
        string $ends_at,
        string $starts_at,
        mixed $temperature_setting,
        ?string $name = null,
        ?string $pool_schedule_key = null,
    ): PoolSchedule {
        $request_payload = [];

        $request_payload["device_id"] = $device_id;
        $request_payload["ends_at"] = $ends_at;
        $request_payload["starts_at"] = $starts_at;
        $request_payload["temperature_setting"] = $temperature_setting;
        if ($name !== null) {
            $request_payload["name"] = $name;
        }
        if ($pool_schedule_key !== null) {
            $request_payload["pool_schedule_key"] = $pool_schedule_key;
        }

        $res = Body::decode(
            $this->client->request("POST", "/pools/schedules/create", [
                "json" => (object) $request_payload,
            ]),
        );

        return PoolSchedule::from_json(
            Body::read($res, "pool_schedule", "/pools/schedules/create"),
        );
    }

    /**
     * Deletes a specified pool schedule. If the schedule is active, Seam turns the heating off right away unless another schedule is active. A client session for a customer can delete only the pool schedules that it created. A pool schedule that a reservation automation created follows its reservation and cannot be deleted.
     *
     * @param string $pool_schedule_id ID of the pool schedule that you want to delete.
     * @return void OK
     */
    public function delete(string $pool_schedule_id): void
    {
        $request_payload = [];

        $request_payload["pool_schedule_id"] = $pool_schedule_id;

        $this->client->request("DELETE", "/pools/schedules/delete", [
            "query" => $request_payload,
        ]);
    }

    /**
     * Returns a specified pool schedule.
     *
     * @param string $pool_schedule_id ID of the pool schedule that you want to get.
     * @return PoolSchedule OK
     */
    public function get(string $pool_schedule_id): PoolSchedule
    {
        $request_payload = [];

        $request_payload["pool_schedule_id"] = $pool_schedule_id;

        $res = Body::decode(
            $this->client->request("GET", "/pools/schedules/get", [
                "query" => $request_payload,
            ]),
        );

        return PoolSchedule::from_json(
            Body::read($res, "pool_schedule", "/pools/schedules/get"),
        );
    }

    /**
     * Returns a list of pool schedules, newest first.
     *
     * @param list<string> $device_ids IDs of the pool or spa devices for which you want to list schedules.
     * @param int $limit Maximum number of records to return per page.
     * @param string|NullValue $page_cursor Identifies the specific page of results to return, obtained from the previous page's `next_page_cursor`.
     * @param string $pool_schedule_key Key of the pool schedules that you want to list.
     * @param callable|null $on_response Called with the raw response envelope, used by the paginator to read the pagination metadata.
     * @return array OK
     */
    public function list(
        ?array $device_ids = null,
        ?int $limit = null,
        string|NullValue|null $page_cursor = null,
        ?string $pool_schedule_key = null,
        ?callable $on_response = null,
    ): array {
        $request_payload = [];

        if ($device_ids !== null) {
            $request_payload["device_ids"] = $device_ids;
        }
        if ($limit !== null) {
            $request_payload["limit"] = $limit;
        }
        if ($page_cursor !== null) {
            $request_payload["page_cursor"] = $page_cursor;
        }
        if ($pool_schedule_key !== null) {
            $request_payload["pool_schedule_key"] = $pool_schedule_key;
        }

        $res = Body::decode(
            $this->client->request("GET", "/pools/schedules/list", [
                "query" => $request_payload,
            ]),
        );

        if ($on_response !== null) {
            $on_response($res);
        }

        return array_map(
            fn($r) => PoolSchedule::from_json($r),
            Body::read_list($res, "pool_schedules", "/pools/schedules/list"),
        );
    }

    /**
     * Updates a specified pool schedule. Seam applies the change to the pool or spa right away if it affects the heating now. A client session for a customer can update only the pool schedules that it created. A pool schedule that a reservation automation created follows its reservation and cannot be updated.
     *
     * @param string $pool_schedule_id ID of the pool schedule that you want to update.
     * @param string $ends_at Date and time at which Seam stops heating for this schedule, in [ISO 8601](https://www.iso.org/iso-8601-date-and-time-format.html) format.
     * @param string $name Name of the pool schedule.
     * @param string $pool_schedule_key Your key for the pool schedule.
     * @param string $starts_at Date and time at which Seam starts heating the water, in [ISO 8601](https://www.iso.org/iso-8601-date-and-time-format.html) format.
     * @param mixed $temperature_setting Temperature setting that Seam applies during the schedule.
     * @return void OK
     */
    public function update(
        string $pool_schedule_id,
        ?string $ends_at = null,
        ?string $name = null,
        ?string $pool_schedule_key = null,
        ?string $starts_at = null,
        mixed $temperature_setting = null,
    ): void {
        $request_payload = [];

        $request_payload["pool_schedule_id"] = $pool_schedule_id;
        if ($ends_at !== null) {
            $request_payload["ends_at"] = $ends_at;
        }
        if ($name !== null) {
            $request_payload["name"] = $name;
        }
        if ($pool_schedule_key !== null) {
            $request_payload["pool_schedule_key"] = $pool_schedule_key;
        }
        if ($starts_at !== null) {
            $request_payload["starts_at"] = $starts_at;
        }
        if ($temperature_setting !== null) {
            $request_payload["temperature_setting"] = $temperature_setting;
        }

        $this->client->request("PATCH", "/pools/schedules/update", [
            "json" => (object) $request_payload,
        ]);
    }
}
