<?php

namespace Eighteentech\MagentoCheckoutExtend\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Sales\Model\Order;

class SaveDateOfBirth implements ObserverInterface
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

        // Save DOB from the checkout form to the order
        $dob = $billingAddress->getDob();
        if ($dob) {
            $order->setDob($dob);
        }

        return $this;
    }
}
