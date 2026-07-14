<?php
/**
 * Product data – swap this for a DB query when ready.
 */
return [
    'id'          => 1,
    'name'        => 'Gift Black Set',
    'slug'        => 'gift-black-set',
    'price'       => 270.00,
    'currency'    => '$',
    'image'       => 'assets/images/product.jpg',
    'category'    => 'black friday',
    'category_url'=> '#',
    'breadcrumbs' => [
        ['label' => 'Home', 'url' => '#'],
        ['label' => 'Other', 'url' => '#'],
        ['label' => 'Black friday', 'url' => '#'],
        ['label' => 'Gift Black Set', 'url' => null],
    ],
    'description' =>
        'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque viverra, nunc at mollis consequat, orci neque auctor quam, id semper lectus lectus ut orci. Quisque viverra, nunc at mollis consequat, orci neque auctor quam, id semper lectus lectus ut orci.',
    'stock'       => 12,
    'reviews_count' => 0,
    'tabs' => [
        'description' => [
            'craftsmanship' => [
                'title' => 'Craftsmanship & heritage',
                'paragraphs' => [
                    'Built on a foundation of exceptional quality and meticulous attention to detail. We combine traditional techniques with modern innovation to create products that are not only beautiful but engineered to stand the test of time.',
                    'Our dedicated design team constantly pushes the boundaries of standard manufacturing to deliver unique items. Each piece undergoes a rigorous quality control process to guarantee it arrives in flawless condition.',
                ],
            ],
            'benefits' => [
                'title' => 'Key benefits & features',
                'intro' => 'Carefully crafted to deliver outstanding performance and versatility for modern living. This product adapts seamlessly to your needs, offering a perfect blend of high-end utility and effortless, intuitive operation.',
                'features' => [
                    'Made from high-grade resilient materials',
                    'Designed for seamless daily integration',
                    'Weather-resistant and easy to maintain',
                    'Reinforced structural elements for maximum safety',
                ],
            ],
            'guide' => [
                'size_title' => 'Size & fit guide',
                'size_text' => 'Model is wearing: Size Medium',
                'composition_title' => 'Composition',
                'composition_text' => 'Crafted from a premium blend designed for optimal flexibility, breathability, and everyday wear.',
                'care_title' => 'Care instructions',
                'care_text' => 'Handle with care. Clean with a soft, dry or slightly damp cloth.',
            ],
        ],
        'shipping' => [
            'title' => 'Shipping & delivery',
            'paragraphs' => [
                'We offer free shipping for all orders of $150 and above. Standard delivery takes 3–5 business days. Express options are available at checkout.',
                'International shipments may incur customs duties which are the responsibility of the customer. Tracking information is emailed once your order ships.',
            ],
        ],
    ],
    'related' => [
        [
            'name'     => 'Fleece Tummy',
            'category' => 'Black friday',
            'price'    => 208.00,
            'image'    => 'assets/images/related/fleece-tummy.jpg',
            'url'      => '#',
        ],
        [
            'name'     => 'Kingjoy Tripe',
            'category' => 'Black friday',
            'price'    => 585.00,
            'image'    => 'assets/images/related/kingjoy-tripe.jpg',
            'url'      => '#',
        ],
        [
            'name'     => 'Magical Bracelet',
            'category' => 'Black friday',
            'price'    => 212.00,
            'image'    => 'assets/images/related/magical-bracelet.jpg',
            'url'      => '#',
        ],
        [
            'name'     => 'Pocket Termosu',
            'category' => 'Black friday',
            'price'    => 259.00,
            'image'    => 'assets/images/related/pocket-termosu.jpg',
            'url'      => '#',
        ],
        [
            'name'     => 'Gift Black Set',
            'category' => 'Black friday',
            'price'    => 270.00,
            'image'    => 'assets/images/product.jpg',
            'url'      => '#',
        ],
        [
            'name'     => 'Classic Flask',
            'category' => 'Black friday',
            'price'    => 189.00,
            'image'    => 'assets/images/related/pocket-termosu.jpg',
            'url'      => '#',
        ],
        [
            'name'     => 'Sparkle Band',
            'category' => 'Black friday',
            'price'    => 145.00,
            'image'    => 'assets/images/related/magical-bracelet.jpg',
            'url'      => '#',
        ],
        [
            'name'     => 'Studio Tripod',
            'category' => 'Black friday',
            'price'    => 420.00,
            'image'    => 'assets/images/related/kingjoy-tripe.jpg',
            'url'      => '#',
        ],
    ],
];
