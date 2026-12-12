<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    protected $fillable = [
        'store_name',
        'logo',
        'phone',
        'address',
        'invoice_header',
        'invoice_footer',
        'show_logo_on_invoice',
        'allow_negative_stock',
        'default_tax_rate',
        'currency',
        'storefront_theme',
        'storefront_hero_green',
        'storefront_hero_red',
        'storefront_hero_title',
        'storefront_hero_subtitle',
        'storefront_is_closed',
        'storefront_reopens_at',
        'storefront_closure_message',
        'storefront_opens_at',
        'storefront_closes_at',
    ];

    protected function casts(): array
    {
        return [
            'show_logo_on_invoice' => 'boolean',
            'allow_negative_stock' => 'boolean',
            'default_tax_rate' => 'decimal:2',
            'storefront_is_closed' => 'boolean',
            'storefront_reopens_at' => 'datetime',
        ];
    }
}
