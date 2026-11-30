<?php

namespace Datenkraft\Backbone\Client\FulfillmentApi\Generated\Model;

use Datenkraft\Backbone\Client\FulfillmentApi\Generated\Runtime\AdditionalAndPatternProperties;
use Datenkraft\Backbone\Client\FulfillmentApi\Generated\Runtime\AdditionalPropertiesInterface;
class DeliveryShipment implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The shipment number
     *
     * @var string
     */
    public string $number;
    /**
     * Status of the delivery.
     * - delivered: The delivery is packed and ready to be picked up by the delivery service.
     *
     * @var string
     */
    public string $status;
    /**
     * The delivery service used to send this delivery.\
     * The codes of supported delivery services can be retrieved from the 'GET /delivery-service' endpoint.
     *
     * @var string|null
     */
    public ?string $deliveryService;
    /**
     * Carrier specific tracking code
     *
     * @var string
     */
    public string $code;
    /**
     * Link to the carrier's specific tracking site
     *
     * @var string
     */
    public string $link;
    /**
     * @var float
     */
    public float $weight;
    /**
     * Weight unit
     *
     * @var string
     */
    public string $weightUnit;
    /**
     * Shipment lines
     *
     * @var list<ShipmentLine>
     */
    public array $shipmentLines;
    /**
     * External id of the shipment
     *
     * @var string|null
     */
    public ?string $externalShipmentId;
    /**
     * Date and time at which the carrier reported the shipment as delivered to the recipient.
     * Format in ISO 8601.
     * - If the carrier reported the delivery more than once, this is the earliest report.
     * - Is null as long as the carrier has not reported the delivery.
     * A shipment that was set to delivered manually does not count.
     * - The journal entries with the typeCode `fulfillment_delivered` come from the same source.
     * `deliveredAt` is the date of the earliest of them.
     *
     * @var \DateTime|null
     */
    public ?\DateTime $deliveredAt;
    /**
     * Journal entries regarding the shipment
     *
     * @var list<DeliveryShipmentJournal>
     */
    public array $journal;
    /**
     * Packaging dimensions and materials
     *
     * @var DeliveryShipmentPackaging
     */
    public DeliveryShipmentPackaging $packaging;
    public function definedProperties(): array
    {
        return ['number' => 'number', 'status' => 'status', 'deliveryService' => 'deliveryService', 'code' => 'code', 'link' => 'link', 'weight' => 'weight', 'weightUnit' => 'weightUnit', 'shipmentLines' => 'shipmentLines', 'externalShipmentId' => 'externalShipmentId', 'deliveredAt' => 'deliveredAt', 'journal' => 'journal', 'packaging' => 'packaging'];
    }
}