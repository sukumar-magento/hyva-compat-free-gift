<?php
/**
 * Copyright © Mage2Expert. All rights reserved.
 */
declare(strict_types=1);

namespace Mage2Expert\HyvaCompatFreeGift\Plugin;

use Hyva\Theme\Service\CurrentTheme;
use Magento\Checkout\CustomerData\Cart;
use Magento\Checkout\Model\Session as CheckoutSession;
use Mage2Expert\FreeGift\Helper\Config;
use Mage2Expert\FreeGift\Model\GiftRuleProcessor;
use Psr\Log\LoggerInterface;

/**
 * Adds the base module's mini cart progress messages to the "cart" section data on Hyvä store views.
 *
 * Hyvä's cart drawer is rendered from section data, so the messages the base module prints into the
 * Luma mini cart are passed along here. The rules and texts come from the base module unchanged.
 */
class AddProgressToCartSection
{
    public const SECTION_KEY = 'mage2expert_freegift';

    /**
     * @param CurrentTheme $currentTheme
     * @param CheckoutSession $checkoutSession
     * @param GiftRuleProcessor $giftRuleProcessor
     * @param Config $config
     * @param LoggerInterface $logger
     */
    public function __construct(
        private readonly CurrentTheme $currentTheme,
        private readonly CheckoutSession $checkoutSession,
        private readonly GiftRuleProcessor $giftRuleProcessor,
        private readonly Config $config,
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * Append the progress messages for rules the cart does not qualify for yet.
     *
     * @param Cart $subject
     * @param array $result
     * @return array
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function afterGetSectionData(Cart $subject, array $result): array
    {
        if (!$this->currentTheme->isHyva()) {
            return $result;
        }

        $messages = [];
        try {
            if ($this->config->isActive() && $this->config->isShowInMiniCart()
                && !empty($result['summary_count'])
            ) {
                $quote = $this->checkoutSession->getQuote();
                foreach ($this->giftRuleProcessor->getGiftRulesForQuote($quote) as $giftRule) {
                    if (!$giftRule->isEligible() && $giftRule->getProgressBarText()) {
                        $messages[] = [
                            'rule_id' => $giftRule->getRuleId(),
                            'text' => (string)$giftRule->getProgressBarText(),
                            'percent' => $giftRule->getProgressPercent(),
                        ];
                    }
                }
            }
        } catch (\Throwable $e) {
            $this->logger->error('Mage2Expert_HyvaCompatFreeGift: ' . $e->getMessage());
        }

        $result[self::SECTION_KEY] = $messages;

        return $result;
    }
}
