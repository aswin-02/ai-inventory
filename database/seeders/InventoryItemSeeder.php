<?php

namespace Database\Seeders;

use App\Models\InventoryItem;
use Illuminate\Database\Seeder;

class InventoryItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Wireless Keyboard', 'sku' => 'ELEC-WKB-001', 'category' => 'Electronics', 'description' => 'Compact wireless keyboard with 2.4GHz connectivity and 12-month battery life.', 'quantity' => 45, 'price' => 1299.00, 'status' => 'in_stock'],
            ['name' => 'Mechanical Mouse', 'sku' => 'ELEC-MMO-002', 'category' => 'Electronics', 'description' => 'Ergonomic mechanical mouse with DPI adjustment up to 12000.', 'quantity' => 30, 'price' => 899.00, 'status' => 'in_stock'],
            ['name' => '27" 4K Monitor', 'sku' => 'ELEC-MON-003', 'category' => 'Electronics', 'description' => '4K UHD IPS monitor with 144Hz refresh rate and HDR support.', 'quantity' => 8, 'price' => 28999.00, 'status' => 'low_stock'],
            ['name' => 'USB-C Hub 7-in-1', 'sku' => 'ELEC-HUB-004', 'category' => 'Electronics', 'description' => '7-in-1 USB-C hub with HDMI, SD card reader and 100W passthrough charging.', 'quantity' => 0, 'price' => 2199.00, 'status' => 'out_of_stock'],
            ['name' => 'Office Chair', 'sku' => 'FURN-CHR-001', 'category' => 'Furniture', 'description' => 'Ergonomic mesh office chair with lumbar support and adjustable armrests.', 'quantity' => 12, 'price' => 15499.00, 'status' => 'in_stock'],
            ['name' => 'Standing Desk', 'sku' => 'FURN-DSK-002', 'category' => 'Furniture', 'description' => 'Height-adjustable electric standing desk with memory settings.', 'quantity' => 5, 'price' => 34999.00, 'status' => 'low_stock'],
            ['name' => 'Ball-point Pens (Box)', 'sku' => 'STAT-PEN-001', 'category' => 'Stationery', 'description' => 'Box of 50 blue ball-point pens, smooth writing, comfortable grip.', 'quantity' => 200, 'price' => 149.00, 'status' => 'in_stock'],
            ['name' => 'A4 Paper Ream', 'sku' => 'STAT-PAP-002', 'category' => 'Stationery', 'description' => '500 sheets of 80gsm A4 white copy paper.', 'quantity' => 85, 'price' => 349.00, 'status' => 'in_stock'],
            ['name' => 'Whey Protein Powder', 'sku' => 'HLTH-WPP-001', 'category' => 'Health & Beauty', 'description' => '1kg chocolate flavour whey protein, 25g protein per serving.', 'quantity' => 3, 'price' => 2499.00, 'status' => 'low_stock'],
            ['name' => 'Running Shoes', 'sku' => 'SPRT-RSH-001', 'category' => 'Sports & Outdoors', 'description' => 'Lightweight breathable running shoes with cushioned sole.', 'quantity' => 22, 'price' => 3299.00, 'status' => 'in_stock'],
        ];

        foreach ($items as $item) {
            InventoryItem::create($item);
        }
    }
}
