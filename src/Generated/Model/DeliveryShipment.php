<?php

namespace Datenkraft\Backbone\Client\FulfillmentApi\Generated\Model;

class DeliveryShipment extends \ArrayObject
{
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * The shipment number
     *
     * @var string
     */
    protected $number;
    /**
     * Status of the delivery.
     * - delivered: The delivery is packed and ready to be picked up by the delivery service.
     *
     * @var string
     */
    protected $status;
    /**
     * The delivery service used to send this delivery.\
     * The codes of supported delivery services can be retrieved from the 'GET /delivery-service' endpoint.
     *
     * @var string|null
     */
    protected $deliveryService;
    /**
     * Carrier specific tracking code
     *
     * @var string
     */
    protected $code;
    /**
     * Link to the carrier's specific tracking site
     *
     * @var string
     */
    protected $link;
    /**
     * @var float
     */
    protected $weight;
    /**
     * Weight unit
     *
     * @var string
     */
    protected $weightUnit;
    /**
     * Shipment lines
     *
     * @var list<ShipmentLine>
     */
    protected $shipmentLines;
    /**
     * External id of the shipment
     *
     * @var string|null
     */
    protected $externalShipmentId;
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
    protected $deliveredAt;
    /**
     * Journal entries regarding the shipment
     *
     * @var list<DeliveryShipmentJournal>
     */
    protected $journal;
    /**
     * Packaging dimensions and materials
     *
     * @var DeliveryShipmentPackaging
     */
    protected $packaging;
    /**
     * The shipment number
     *
     * @return string
     */
    public function getNumber(): string
    {
        return $this->number;
    }
    /**
     * The shipment number
     *
     * @param string $number
     *
     * @return self
     */
    public function setNumber(string $number): self
    {
        $this->initialized['number'] = true;
        $this->number = $number;
        return $this;
    }
    /**
     * Status of the delivery.
     * - delivered: The delivery is packed and ready to be picked up by the delivery service.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
    * Status of the delivery.
    - delivered: The delivery is packed and ready to be picked up by the delivery service.
    *
    * @param string $status
    *
    * @return self
    */
    public function setStatus(string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;
        return $this;
    }
    /**
     * The delivery service used to send this delivery.\
     * The codes of supported delivery services can be retrieved from the 'GET /delivery-service' endpoint.
     *
     * @return string|null
     */
    public function getDeliveryService(): ?string
    {
        return $this->deliveryService;
    }
    /**
    * The delivery service used to send this delivery.\
    The codes of supported delivery services can be retrieved from the 'GET /delivery-service' endpoint.
    *
    * @param string|null $deliveryService
    *
    * @return self
    */
    public function setDeliveryService(?string $deliveryService): self
    {
        $this->initialized['deliveryService'] = true;
        $this->deliveryService = $deliveryService;
        return $this;
    }
    /**
     * Carrier specific tracking code
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Carrier specific tracking code
     *
     * @param string $code
     *
     * @return self
     */
    public function setCode(string $code): self
    {
        $this->initialized['code'] = true;
        $this->code = $code;
        return $this;
    }
    /**
     * Link to the carrier's specific tracking site
     *
     * @return string
     */
    public function getLink(): string
    {
        return $this->link;
    }
    /**
     * Link to the carrier's specific tracking site
     *
     * @param string $link
     *
     * @return self
     */
    public function setLink(string $link): self
    {
        $this->initialized['link'] = true;
        $this->link = $link;
        return $this;
    }
    /**
     * @return float
     */
    public function getWeight(): float
    {
        return $this->weight;
    }
    /**
     * @param float $weight
     *
     * @return self
     */
    public function setWeight(float $weight): self
    {
        $this->initialized['weight'] = true;
        $this->weight = $weight;
        return $this;
    }
    /**
     * Weight unit
     *
     * @return string
     */
    public function getWeightUnit(): string
    {
        return $this->weightUnit;
    }
    /**
     * Weight unit
     *
     * @param string $weightUnit
     *
     * @return self
     */
    public function setWeightUnit(string $weightUnit): self
    {
        $this->initialized['weightUnit'] = true;
        $this->weightUnit = $weightUnit;
        return $this;
    }
    /**
     * Shipment lines
     *
     * @return list<ShipmentLine>
     */
    public function getShipmentLines(): array
    {
        return $this->shipmentLines;
    }
    /**
     * Shipment lines
     *
     * @param list<ShipmentLine> $shipmentLines
     *
     * @return self
     */
    public function setShipmentLines(array $shipmentLines): self
    {
        $this->initialized['shipmentLines'] = true;
        $this->shipmentLines = $shipmentLines;
        return $this;
    }
    /**
     * External id of the shipment
     *
     * @return string|null
     */
    public function getExternalShipmentId(): ?string
    {
        return $this->externalShipmentId;
    }
    /**
     * External id of the shipment
     *
     * @param string|null $externalShipmentId
     *
     * @return self
     */
    public function setExternalShipmentId(?string $externalShipmentId): self
    {
        $this->initialized['externalShipmentId'] = true;
        $this->externalShipmentId = $externalShipmentId;
        return $this;
    }
    /**
     * Date and time at which the carrier reported the shipment as delivered to the recipient.
     * Format in ISO 8601.
     * - If the carrier reported the delivery more than once, this is the earliest report.
     * - Is null as long as the carrier has not reported the delivery.
     * A shipment that was set to delivered manually does not count.
     * - The journal entries with the typeCode `fulfillment_delivered` come from the same source.
     * `deliveredAt` is the date of the earliest of them.
     *
     * @return \DateTime|null
     */
    public function getDeliveredAt(): ?\DateTime
    {
        return $this->deliveredAt;
    }
    /**
    * Date and time at which the carrier reported the shipment as delivered to the recipient.
    Format in ISO 8601.
    - If the carrier reported the delivery more than once, this is the earliest report.
    - Is null as long as the carrier has not reported the delivery.
    A shipment that was set to delivered manually does not count.
    - The journal entries with the typeCode `fulfillment_delivered` come from the same source.
    `deliveredAt` is the date of the earliest of them.
    *
    * @param \DateTime|null $deliveredAt
    *
    * @return self
    */
    public function setDeliveredAt(?\DateTime $deliveredAt): self
    {
        $this->initialized['deliveredAt'] = true;
        $this->deliveredAt = $deliveredAt;
        return $this;
    }
    /**
     * Journal entries regarding the shipment
     *
     * @return list<DeliveryShipmentJournal>
     */
    public function getJournal(): array
    {
        return $this->journal;
    }
    /**
     * Journal entries regarding the shipment
     *
     * @param list<DeliveryShipmentJournal> $journal
     *
     * @return self
     */
    public function setJournal(array $journal): self
    {
        $this->initialized['journal'] = true;
        $this->journal = $journal;
        return $this;
    }
    /**
     * Packaging dimensions and materials
     *
     * @return DeliveryShipmentPackaging
     */
    public function getPackaging(): DeliveryShipmentPackaging
    {
        return $this->packaging;
    }
    /**
     * Packaging dimensions and materials
     *
     * @param DeliveryShipmentPackaging $packaging
     *
     * @return self
     */
    public function setPackaging(DeliveryShipmentPackaging $packaging): self
    {
        $this->initialized['packaging'] = true;
        $this->packaging = $packaging;
        return $this;
    }
}