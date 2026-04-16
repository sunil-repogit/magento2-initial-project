<?php

namespace Eighteentech\MagentoCheckoutExtend\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Sales\Model\Order;

class SaveGenderToOrder implements ObserverInterface
{
    protected $order;

    public function __construct(
        Order $order
    ) {
        $this->order = $order;
    }

    public function execute(Observer $observer)
    {
        $order = $observer->getEvent()->getOrder();
        $billingAddress = $order->getBillingAddress();

        // Save the gender field from the checkout form to the order
        $gender = $billingAddress->getGender();
        if ($gender) {
            $order->setGender($gender);
        }

        return $this;
    }
}
