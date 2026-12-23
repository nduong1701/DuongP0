<?php
/**
 * PRODUCT & SERVICE CATALOG – ENGLISH
 * --------------------------------------------------------------
 * English version of data/catalog.php. Keep the same category slugs
 * (dao-phay, mui-khoan…) so category links work in both languages.
 * Edit products, brands and specs to match what the company actually sells.
 */

return [
    'categories' => [
        'dao-phay' => [
            'name'  => 'End Mills',
            'icon'  => 'endmill',
            'intro' => 'Square end mills, ball nose, face mills and form cutters for CNC machining centers.',
            'products' => [
                ['name' => 'Carbide End Mill, 4 Flutes', 'desc' => 'Shoulder milling and slotting of carbon and alloy steels. Heat-resistant coating.',
                 'specs' => ['Material' => 'Solid carbide', 'Diameter' => 'Ø1 – Ø20 mm', 'Flutes' => '4', 'Coating' => 'AlTiN / TiSiN']],
                ['name' => 'Ball Nose End Mill', 'desc' => '3D surface machining, mold making and contour finishing.',
                 'specs' => ['Material' => 'Carbide', 'Radius' => 'R0.5 – R10 mm', 'Flutes' => '2 / 4']],
                ['name' => 'Indexable Face Mill', 'desc' => 'High-productivity face milling with quick insert change and lower cost per part.',
                 'specs' => ['Diameter' => 'Ø40 – Ø160 mm', 'Mounting' => 'Arbor / cylindrical shank']],
            ],
        ],
        'mui-khoan' => [
            'name'  => 'Drills',
            'icon'  => 'drill',
            'intro' => 'Carbide drills, HSS drills, coolant-through drills and center drills for all materials.',
            'products' => [
                ['name' => 'Coolant-Through Carbide Drill', 'desc' => 'Deep, high-speed drilling on CNC machines with excellent chip evacuation.',
                 'specs' => ['Diameter' => 'Ø3 – Ø20 mm', 'Depth' => '3xD / 5xD / 8xD', 'Point angle' => '140°']],
                ['name' => 'HSS-Co Drill', 'desc' => 'Drilling stainless and alloy steels on drill presses and milling machines.',
                 'specs' => ['Material' => 'HSS-Co 5% / 8%', 'Diameter' => 'Ø1 – Ø13 mm']],
                ['name' => 'Center Drill', 'desc' => 'Spotting before drilling to prevent hole wander.',
                 'specs' => ['Angle' => '60° / 90°', 'Material' => 'HSS / Carbide']],
            ],
        ],
        'mui-taro' => [
            'name'  => 'Taps & Threading',
            'icon'  => 'tap',
            'intro' => 'Spiral flute, straight flute and forming taps, plus thread mills for metric, UNC, UNF and pipe threads.',
            'products' => [
                ['name' => 'Spiral Flute Tap for Blind Holes', 'desc' => 'Pulls chips back out of the hole – ideal for blind holes.',
                 'specs' => ['Thread size' => 'M2 – M24', 'Material' => 'HSS-E / HSS-PM']],
                ['name' => 'Spiral Point Tap for Through Holes', 'desc' => 'Pushes chips forward for high cutting speeds.',
                 'specs' => ['Thread size' => 'M2 – M24', 'Coating' => 'TiN / TiCN']],
                ['name' => 'Carbide Thread Mill', 'desc' => 'CNC thread milling – one tool for multiple diameters.',
                 'specs' => ['Pitch' => '0.5 – 3.0 mm', 'Material' => 'Carbide']],
            ],
        ],
        'dao-tien' => [
            'name'  => 'Turning Tools & Inserts',
            'icon'  => 'insert',
            'intro' => 'External and internal turning holders, parting-off tools and ISO standard inserts.',
            'products' => [
                ['name' => 'CNMG / WNMG / DNMG Turning Inserts', 'desc' => 'Roughing and semi-finishing of steel, stainless steel and cast iron.',
                 'specs' => ['Standard' => 'ISO', 'Workpiece material' => 'P / M / K']],
                ['name' => 'External Turning Holder', 'desc' => 'Rigid insert clamping, compatible with standard inserts.',
                 'specs' => ['Shank size' => '16×16 – 32×32 mm']],
                ['name' => 'Parting & Grooving Tool', 'desc' => 'Parting off, internal and external grooving.',
                 'specs' => ['Width' => '2 – 6 mm']],
            ],
        ],
        'dau-kep' => [
            'name'  => 'Tool Holders & Workholding',
            'icon'  => 'holder',
            'intro' => 'BT/HSK tool holders, ER collets, hydraulic chucks, vises and fixturing accessories.',
            'products' => [
                ['name' => 'BT30 / BT40 / BT50 Tool Holder', 'desc' => 'Low runout and dynamically balanced for high spindle speeds.',
                 'specs' => ['Taper' => 'BT / HSK / CAT', 'Runout' => '≤ 3 µm']],
                ['name' => 'ER Collet', 'desc' => 'Clamping for straight-shank tools in many sizes.',
                 'specs' => ['Series' => 'ER11 – ER40']],
                ['name' => 'CNC Machine Vise', 'desc' => 'Precise, rigid workpiece clamping.',
                 'specs' => ['Jaw opening' => '100 – 200 mm']],
            ],
        ],
        'dung-cu-do' => [
            'name'  => 'Measuring Tools',
            'icon'  => 'caliper',
            'intro' => 'Calipers, micrometers, dial indicators and thread gauges for quality inspection.',
            'products' => [
                ['name' => 'Digital Caliper', 'desc' => 'Fast measurement with 0.01 mm resolution.',
                 'specs' => ['Range' => '0 – 150 / 200 / 300 mm']],
                ['name' => 'Outside Micrometer', 'desc' => 'Precise outside diameter measurement.',
                 'specs' => ['Accuracy' => '0.001 mm']],
                ['name' => 'Thread Gauge (Go / No-Go)', 'desc' => 'Inspection of internal and external threads to standard.',
                 'specs' => ['Tolerance class' => '6H / 6g']],
            ],
        ],
    ],

    'services' => [
        ['icon' => 'globe',  'title' => 'Import & Distribution', 'text' => 'Direct import of cutting tools, workholding and industrial supplies with reliable supply to factories.'],
        ['icon' => 'gear',   'title' => 'Machining Consulting', 'text' => 'Selecting the right tool, cutting data and coating for your material to extend tool life and cut cycle time.'],
        ['icon' => 'truck',  'title' => 'Fast Delivery', 'text' => 'Delivery to factories in Hanoi and industrial zones across Northern Vietnam.'],
        ['icon' => 'shield', 'title' => 'Genuine Products', 'text' => 'Products with clear origin, full import documentation and VAT invoices.'],
    ],

    'industries' => [
        'Precision machining', 'Electronic components', 'Automotive & motorcycle', 'Mold & die', 'Machine building', 'Industrial equipment',
    ],
];
