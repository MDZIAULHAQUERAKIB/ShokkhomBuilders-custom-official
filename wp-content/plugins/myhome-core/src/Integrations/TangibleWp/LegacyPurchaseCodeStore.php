<?php

namespace Tangibledesign\MyHome\Integrations\TangibleWp;

class LegacyPurchaseCodeStore
{
    private const PURCHASE_CODE_OPTION = 'myhome_purchase_code';
    private const INVALID_PURCHASE_CODE_OPTION = 'myhome_invalid_purchase_code';

    public function code(): string
    {
        $purchaseCode = get_option(self::PURCHASE_CODE_OPTION);

        if (!is_string($purchaseCode)) {
            return '';
        }

        $purchaseCode = sanitize_text_field(trim($purchaseCode));

        return $this->looksLikePurchaseCode($purchaseCode) ? $purchaseCode : '';
    }

    public function hasCode(): bool
    {
        return $this->code() !== '';
    }

    public function remove(): void
    {
        delete_option(self::PURCHASE_CODE_OPTION);
        delete_option(self::INVALID_PURCHASE_CODE_OPTION);
    }

    private function looksLikePurchaseCode(string $purchaseCode): bool
    {
        return (bool)preg_match(
            '/^[a-f0-9]{8}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{12}$/i',
            $purchaseCode
        );
    }
}
