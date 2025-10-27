<?php
/**
 * @author      Anastasiia Miednykh <avmednykh@gmail.com>
 * @copyright   Copyright (c) 2025
 * @license     https://opensource.org/licenses/osl-3.0.php  Open Software License (OSL 3.0)
 */
namespace Sunday\Checkout\Plugin\Checkout\Api;

use Magento\Checkout\Api\PaymentInformationManagementInterface;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Quote\Api\Data\AddressInterface;
use Magento\Quote\Api\Data\PaymentInterface;

class PaymentInformationManagementPlugin
{
    public function __construct(
        private readonly CartRepositoryInterface $cartRepository
    )
    {
    }

    /**
     * @param PaymentInformationManagementInterface $subject
     * @param int $cartId
     * @param PaymentInterface $paymentMethod
     * @param AddressInterface $billingAddress
     * @throws CouldNotSaveException
     */
    public function beforeSavePaymentInformationAndPlaceOrder(
        PaymentInformationManagementInterface $subject,
        int $cartId,
        PaymentInterface $paymentMethod,
        AddressInterface $billingAddress
    ) {
        $extensionAttributes = $paymentMethod->getExtensionAttributes();

        $comments = $extensionAttributes ? $extensionAttributes->getComments() : null;

        if (empty($comments)) {
            throw new CouldNotSaveException(
                __('Could you please enter comments?')
            );
        }

        $quote = $this->cartRepository->getActive($cartId);
        $quote->setComments($comments);
        $this->cartRepository->save($quote);

        return [$cartId, $paymentMethod, $billingAddress];

    }
}
