<?php

use Rector\Config\RectorConfig;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallRector;
use Rector\Renaming\Rector\Name\RenameClassRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->import(__DIR__ . '/../config.php');

    $rectorConfig->ruleWithConfiguration(RemoveFuncCallRector::class, [
        'wc_page_noindex',
    ]);

    $rectorConfig->ruleWithConfiguration(RenameClassRector::class, [
        'Automattic\WooCommerce\StoreApi\Utilities\UcpUtils' => 'Automattic\WooCommerce\StoreApi\Utilities\Ucp\Utils',
    ]);

    /*
     * TODO: these are not handled currently
     *
     * METHODS
     * - Automattic\WooCommerce\Blocks\BlockTypes\MiniCartFooterBlock::get_cart_instance → WC()->cart
     * - WC_Comments::clear_transients (no public replacement)
     */
};
