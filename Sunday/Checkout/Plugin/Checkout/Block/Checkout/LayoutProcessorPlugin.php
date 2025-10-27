<?php
/**
 * @author      Anastasiia Miednykh <avmednykh@gmail.com>
 * @copyright   Copyright (c) 2025
 * @license     https://opensource.org/licenses/osl-3.0.php  Open Software License (OSL 3.0)
 */
namespace Sunday\Checkout\Plugin\Checkout\Block\Checkout;

use Magento\Checkout\Block\Checkout\LayoutProcessor;

class LayoutProcessorPlugin
{
    /**
     * Adding comments field to the billing
     *
     * @param LayoutProcessor $subject
     * @param array $result
     * @return array
     */
    public function afterProcess(LayoutProcessor $subject, array $result)
    {
        $commentAttributeCode = 'comments';

        $commentField = [
            'component' => 'Magento_Ui/js/form/element/textarea',
            'config' => [
                'template' => 'ui/form/field',
                'elementTmpl' => 'ui/form/element/textarea',
                'id' => $commentAttributeCode
            ],
            'dataScope' => 'payment.additional_data.comments',
            'label' => __('Comments'),
            'provider' => 'checkoutProvider',
            'sortOrder' => 1000,
            'validation' => [
                'required-entry' => true
            ],
            'visible' => true,
            'id' => $commentAttributeCode
        ];

        $result['components']['checkout']['children']['steps']['children']['billing-step']['children']
        ['payment']['children']['beforeMethods']['children'][$commentAttributeCode] = $commentField;

        return $result;
    }
}

