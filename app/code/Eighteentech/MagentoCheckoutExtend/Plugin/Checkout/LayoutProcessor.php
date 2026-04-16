<?php

namespace Eighteentech\MagentoCheckoutExtend\Plugin\Checkout;

class LayoutProcessor
{
    /**
     * Add the DOB field to the checkout billing address form
     *
     * @param LayoutProcessor $subject
     * @param array $result
     * @return array
     */
    public function afterProcess(\Magento\Checkout\Block\Checkout\LayoutProcessor $subject, array $result)
    {
        $dobField = [
            'component' => 'Magento_Ui/js/form/element/date',
            'config' => [
                'customScope' => 'billingAddress',
                'template' => 'ui/form/field',
                'elementTmpl' => 'ui/form/element/date',
                'id' => 'dob',
                'label' => __('Date of Birth'),
                'dataScope' => 'billingAddress.dob',
                'provider' => 'checkoutProvider',
                'visible' => true,
                'validation' => [
                    'required-entry' => true,
                    'validate-dob' => true
                ]
            ],
            'sortOrder' => 500,
            'dataScope' => 'billingAddress.dob',
            'label' => __('Date of Birth'),
            'provider' => 'checkoutProvider',
            'visible' => true,
        ];

         // Define the Gender field
        $genderField = [
            'component' => 'Magento_Ui/js/form/element/select',
            'config' => [
                'customScope' => 'billingAddress',
                'template' => 'ui/form/field',
                'elementTmpl' => 'ui/form/element/select',
                'id' => 'gender',
                'label' => __('Gender'),
                'dataScope' => 'billingAddress.gender',
                'provider' => 'checkoutProvider',
                'options' => [
                    ['value' => '0', 'label' => __('Select Gender')],
                    ['value' => '1', 'label' => __('Male')],
                    ['value' => '2', 'label' => __('Female')]
                ],
                'visible' => true,
                'validation' => [
                    'required-entry' => true
                ]
            ],
            'sortOrder' => 400,
            'dataScope' => 'billingAddress.gender',
            'label' => __('Gender'),
            'provider' => 'checkoutProvider',
            'visible' => true,
        ];

         // Add the DOB field to the billing address section
        if (isset($result['components']['checkout']['children']['steps']['children']['billing-step']['children']['billingAddress']['children'])) {
            $result['components']['checkout']['children']['steps']['children']['billing-step']['children']['billingAddress']['children']['dob'] = $dobField;
        }
        //file_put_contents(BP. '/var/log/temp.txt', date("Y-m-d H:i:s", time()) ." additionalOptions : ".print_r($result,true)."\n", FILE_APPEND);

        // Add the Gender field to the checkout layout under the billing address
        if (isset($result['components']['checkout']['children']['steps']['children']['billing-step']['children']['billingAddress']['children'])) {
            $result['components']['checkout']['children']['steps']['children']['billing-step']['children']['billingAddress']['children']['gender'] = $genderField;
        }


        return $result;
    }
}

