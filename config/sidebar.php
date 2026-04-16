<?php

return [

    // Dashboard & My Profile (single items)
    [
        'group_title' => 'MAIN',
        [
            'title'      => 'Dashboard',
            'icon'       => 'fa-solid fa-gauge-high',
            'route'      => '/admin/dashboard',
            'permission' => '',
            'order'      => 1,
        ],
        [
            'title'      => 'My Profile',
            'icon'       => 'fa-solid fa-user',
            'route'      => '/admin/my-profile',
            'permission' => '',
            'order'      => 2,
        ],
    ],


    // Merchandising Management
    [
        'group_title' => '',
        [
            'title'      => 'Merchandising',
            'icon'       => 'fa-solid fa-cart-shopping',
            'icon_color' => 'text-primary',
            'order'      => 4,
            'permission' => '',
            'children'   => [
                [
                    'title'       => 'Sample',
                    'icon'        => 'fa-solid fa-arrow-right',
                    'route'       => '/admin/samples',
                    'icon_color'  => 'text-warning',
                    'permission'  => 'samples'
                ],
                [
                    'title'      => 'Order Details',
                    'icon'       => 'fa-solid fa-arrow-right',
                    'route'      => '/admin/order-details',
                    'icon_color' => 'text-warning',
                    'permission' => 'order_details'
                ],
                [
                    'title'      => 'Proforma Invoice (PI)',
                    'icon'       => 'fa-solid fa-arrow-right',
                    'route'      => '/admin/proforma-invoice',
                    'icon_color' => 'text-warning',
                    'permission' => 'proforma_invoice'
                ],
                [
                    'title'      => 'Budget',
                    'icon'       => 'fa-solid fa-arrow-right',
                    'route'      => '/admin/budget',
                    'icon_color' => 'text-warning',
                    'permission' => 'budget'
                ],
                [
                    'title'       => 'Reference Data',
                    'icon'        => 'fa-solid fa-arrow-right',
                    'icon_color'  => 'text-warning',
                    'permission'  => '',
                    'children'    => [
                        [
                            'title'       => 'Fabrications',
                            'icon'        => 'fa-solid fa-arrow-right',
                            'route'       => '/admin/fabrications',
                            'icon_color'  => 'text-warning',
                            'permission'  => 'fabrications'
                        ],
                        [
                            'title'       => 'Compositions',
                            'icon'        => 'fa-solid fa-arrow-right',
                            'route'       => '/admin/compositions',
                            'icon_color'  => 'text-warning',
                            'permission'  => 'compositions'
                        ],
                        [
                            'title'      => 'Buyer List',
                            'icon'       => 'fa-solid fa-arrow-right',
                            'route'      => '/admin/buyers',
                            'icon_color' => 'text-warning',
                            'permission' => 'buyers'
                        ],
                    ]
                ],
            ]
        ],
    ],


    // Accounts Management
    [
        'group_title' => '',
        [
            'title'      => 'Accounts Management',
            'icon'       => 'fa-solid fa-cogs',
            'icon_color' => 'text-primary',
            'permission' => '',
            'order'      => 8,
            'children'   => [
                [
                    'title'       => 'Expenses List',
                    'icon'        => 'fa-solid fa-list',
                    'route'       => '/admin/expenses',
                    'icon_color'  => 'text-warning',
                    'permission'  => 'expenses'
                ],
                [
                    'title'       => 'Expense Head',
                    'icon'        => 'fa-solid fa-layer-group',
                    'route'       => '/admin/expenses/types',
                    'icon_color'  => 'text-warning',
                    'permission'  => 'expenses_type'
                ],
                [
                    'title'       => 'Expense Reports',
                    'icon'        => 'fa-solid fa-layer-group',
                    'route'       => '/admin/expenses/reports',
                    'icon_color'  => 'text-warning',
                    'permission'  => 'expenses_report'
                ],
                [
                    'title'       => 'I.O.U List',
                    'icon'        => 'fa-solid fa-layer-group',
                    'route'       => '/admin/expenses/iou',
                    'icon_color'  => 'text-warning',
                    'permission'  => 'iou'
                ],
                [
                    'title'       => 'Completed I.O.U List',
                    'icon'        => 'fa-solid fa-layer-group',
                    'route'       => '/admin/expenses/completed-iou',
                    'icon_color'  => 'text-warning',
                    'permission'  => 'iou'
                ],
                [
                    'title'       => 'I.O.U Reports',
                    'icon'        => 'fa-solid fa-layer-group',
                    'route'       => '/admin/expenses/iou-reports',
                    'icon_color'  => 'text-warning',
                    'permission'  => 'iou_report'
                ],
                [
                    'title'       => 'Payment Method',
                    'icon'        => 'fa-solid fa-credit-card',
                    'route'       => '/admin/accounts/payment-methods',
                    'icon_color'  => 'text-primary',
                    'permission'  => 'payment_methods'
                ],
                [
                    'title'       => 'Account List',
                    'icon'        => 'fa-solid fa-list',
                    'route'       => '/admin/accounts/list',
                    'icon_color'  => 'text-primary',
                    'permission'  => 'accounts'
                ],
                [
                    'title'       => 'Creditor List',
                    'icon'        => 'fa-solid fa-arrow-right',
                    'route'       => '/admin/suppliers',
                    'icon_color'  => 'text-primary',
                    'permission'  => 'creditor'
                ],
                [
                    'title'       => 'All Creditor Transactions',
                    'icon'        => 'fas fa-credit-card',
                    'route'       => '/admin/bill-payments',
                    'icon_color'  => 'text-warning',
                    'permission'  => 'bill_payments'
                ],
                [
                    'title'       => 'Fund Received',
                    'icon'        => 'fas fa-wallet',
                    'route'       => '/admin/accounts/deposits',
                    'icon_color'  => 'text-warning',
                    'permission'  => 'deposits'
                ],
                [
                    'title'       => 'Statement',
                    'icon'        => 'fas fa-wallet',
                    'route'       => '/admin/accounts/statement',
                    'icon_color'  => 'text-warning',
                    'permission'  => 'statement'
                ],
            ]
        ],
    ],

    // HR / User Management
    [
        'group_title' => '',
        [
            'title'      => 'User Management',
            'icon'       => 'fa-solid fa-users',
            'icon_color' => 'text-success',
            'permission' => '',
            'order'      => 9,
            'children'   => [
                [
                    'title'       => 'Employee List',
                    'icon'        => 'fa-solid fa-id-badge',
                    'route'       => '/admin/users/employee',
                    'icon_color'  => 'text-success',
                    'permission'  => 'employee'
                ],
                // [
                //     'title'       => 'Staff List',
                //     'icon'        => 'fa-solid fa-user-tie',
                //     'route'       => '/admin/users/staff',
                //     'icon_color'  => 'text-success',
                //     'permission'  => 'staff'
                // ],
                [
                    'title'       => 'Admin List',
                    'icon'        => 'fa-solid fa-user-shield',
                    'route'       => '/admin/users/admin',
                    'icon_color'  => 'text-success',
                    'permission'  => 'admin'
                ],
                [
                    'title'      => 'Merchandiser List',
                    'icon'       => 'fa-solid fa-arrow-right',
                    'route'      => '/admin/merchandisers',
                    'icon_color' => 'text-warning',
                    'permission' => 'merchandisers'
                ],
                [
                    'title'       => 'Roles Setup',
                    'icon'        => 'fa-solid fa-user-gear',
                    'route'       => '/admin/users/roles',
                    'icon_color'  => 'text-success',
                    'permission'  => 'roles'
                ],
                [
                    'title'       => 'Branch/Factory',
                    'icon'        => 'fa-solid fa-building',
                    'route'       => '/admin/hr/branchs',
                    'icon_color'  => 'text-info',
                    'permission'  => 'branchs'
                ],
            ]
        ],
    ],

    // App Settings
    [
        'group_title' => 'APP SETTING',
        [
            'title'      => 'Setting',
            'icon'       => 'fa-solid fa-sliders-h',
            'icon_color' => 'text-secondary',
            'permission' => '',
            'order'      => 999,
            'children'   => [
                [
                    'title'       => 'General Setting',
                    'icon'        => 'fa-solid fa-cog',
                    'route'       => '/admin/setting/general',
                    'icon_color'  => 'text-secondary',
                    'permission'  => 'general'
                ],
                [
                    'title'       => 'Mail Setting',
                    'icon'        => 'fa-solid fa-envelope',
                    'route'       => '/admin/setting/mail',
                    'icon_color'  => 'text-secondary',
                    'permission'  => 'mail'
                ],
                [
                    'title'       => 'SMS Setting',
                    'icon'        => 'fa-solid fa-sms',
                    'route'       => '/admin/setting/sms',
                    'icon_color'  => 'text-secondary',
                    'permission'  => 'sms'
                ],
                [
                    'title'       => 'Roadmap',
                    'icon'        => 'fa-solid fa-route',
                    'route'       => '/admin/roadmap',
                    'icon_color'  => 'text-secondary',
                    'permission'  => 'sms'
                ],
            ]
        ],
    ],
];



