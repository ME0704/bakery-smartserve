<?php

    namespace Database\Seeders;

    use App\Libraries\AppLibrary;
    use App\Models\Menu;
    use App\Models\Order;
    use App\Models\User;
    use Illuminate\Database\Seeder;


    class MenuTableSeeder extends Seeder
    {
        public function run() : void
        {
            //UPDATE `orders` SET `user_type`='App\\Models\\User' WHERE user_type is null;
            Order::where('user_type' , null)->update([ 'user_type' => User::class ]);
            $menus = [
                [
                    'name'       => 'Dashboard' ,
                    'language'   => 'dashboard' ,
                    'url'        => 'dashboard' ,
                    'icon'       => 'lab lab-dashboard' ,
                    'svg'        => null ,
                    'priority'   => 100 ,
                    'status'     => 1 ,
                    'created_at' => now() ,
                    'updated_at' => now()
                ] ,
                [
                    'name'       => 'Pos & Orders' ,
                    'language'   => 'pos_and_orders' ,
                    'url'        => '#' ,
                    'icon'       => 'lab lab-pos' ,
                    'svg'        => null ,
                    'priority'   => 100 ,
                    'status'     => 1 ,
                    'created_at' => now() ,
                    'updated_at' => now() ,
                    'children'   => [
                        [
                            'name'       => 'POS' ,
                            'url'        => 'pos' ,
                            'language'   => 'pos' ,
                            'icon'       => 'lab lab-pos' ,
                            'priority'   => 100 ,
                            'svg'        => null ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()

                        ] ,
                        [
                            'name'       => 'POS Orders' ,
                            'language'   => 'pos_orders' ,
                            'url'        => 'pos-orders' ,
                            'icon'       => 'lab lab-pos-orders' ,
                            'priority'   => 100 ,
                            'svg'        => null ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ] ,
                    ] ,
                ] ,

                [
                    'name'       => 'Items & Ingredients' ,
                    'language'   => 'menus' ,
                    'url'        => '#' ,
                    'icon'       => 'lab lab-pos' ,
                    'priority'   => 100 ,
                    'svg'        => null ,
                    'status'     => 1 ,
                    'created_at' => now() ,
                    'updated_at' => now() ,
                    'children'   => [
                        [
                            'name'       => 'Menu Items' ,
                            'url'        => 'items' ,
                            'language'   => 'items' ,
                            'icon'       => 'lab lab-pos' ,
                            'priority'   => 100 ,
                            'svg'        => null ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ] ,
                        [
                            'name'       => 'Ingredients & Stock' ,
                            'language'   => 'ingredients_and_stock' ,
                            'url'        => 'ingredients_and_stock' ,
                            'icon'       => 'lab lab-pos-orders' ,
                            'svg'        => 'ingredient.svg' ,
                            'priority'   => 100 ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ]
                        ,
                        [
                            'name'       => 'Item Categories' ,
                            'language'   => 'item_categories' ,
                            'url'        => 'item-categories' ,
                            'icon'       => 'lab lab-item-categories' ,
                            'svg'        => null ,
                            'priority'   => 100 ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ],
                        [
                            'name'       => 'Item Attributes' ,
                            'language'   => 'item_attributes' ,
                            'url'        => 'item-attributes' ,
                            'icon'       => 'lab lab-item-categories' ,
                            'svg'        => null ,
                            'priority'   => 100 ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ],
                    ] ,
                ] ,

                [
                    'name'       => 'Production' ,
                    'language'   => 'production' ,
                    'url'        => '#' ,
                    'icon'       => 'lab ' ,
                    'priority'   => 100 ,
                    'status'     => 1 ,
                    'svg'        => null ,
                    'created_at' => now() ,
                    'updated_at' => now() ,
                    'children'   => [
                        [
                            'name'       => 'Planning/Setup' ,
                            'language'   => 'start_production' ,
                            'url'        => 'production/setup' ,
                            'icon'       => 'lab lab-transactions' ,
                            'priority'   => 100 ,
                            'svg'        => 'planning.svg' ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ] ,
                        [
                            'name'       => 'Manufacturing' ,
                            'language'   => 'complete_production' ,
                            'url'        => 'production/manufacturing' ,
                            'icon'       => 'lab lab-transactions' ,
                            'priority'   => 100 ,
                            'svg'        => 'Manufacturing.svg' ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ] ,
                        [
                            'name'       => 'Output/Results' ,
                            'language'   => 'complete_production' ,
                            'url'        => 'production/output' ,
                            'icon'       => 'lab lab-transactions' ,
                            'priority'   => 100 ,
                            'svg'        => 'output.svg' ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ] ,
                    ]
                ] ,

                [
                    'name'       => 'Dinging Table' ,
                    'language'   => 'dinging_table' ,
                    'url'        => '#' ,
                    'icon'       => 'lab lab-pos' ,
                    'svg'        => 'dinning-table.svg' ,
                    'priority'   => 100 ,
                    'status'     => 1 ,
                    'created_at' => now() ,
                    'updated_at' => now() ,
                    'children'   => [
                        [
                            'name'       => 'Tables' ,
                            'url'        => 'dining-tables' ,
                            'language'   => 'pos' ,
                            'icon'       => 'lab lab-pos' ,
                            'svg'        => 'dinning_table.svg' ,
                            'priority'   => 100 ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ] ,

                        [
                            'name'       => 'Table Orders' ,
                            'language'   => 'table_orders' ,
                            'url'        => 'table-orders' ,
                            'icon'       => 'lab lab-reserve-line' ,
                            'priority'   => 100 ,
                            'svg'        => null ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()

                        ]

                    ] ,
                ] ,

                [
                    'name'       => 'Kitchen' ,
                    'language'   => 'kitchen' ,
                    'url'        => '#' ,
                    'icon'       => 'lab lab-pos' ,
                    'priority'   => 100 ,
                    'status'     => 1 ,
                    'svg'        => null ,
                    'created_at' => now() ,
                    'updated_at' => now() ,
                    'children'   => [
                        [
                            'name'       => 'Chef Board' ,
                            'url'        => 'kitchen-orders' ,
                            'language'   => 'pos' ,
                            'icon'       => 'lab lab-pos' ,
                            'svg'        => 'chef_board.svg' ,
                            'priority'   => 100 ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()

                        ] ,
                        [
                            'name'       => 'Completed Orders' ,
                            'url'        => 'kitchen-orders/completed' ,
                            'language'   => 'pos' ,
                            'icon'       => 'lab lab-pos' ,
                            'svg'        => 'completed_orders.svg' ,
                            'priority'   => 100 ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ] ,
                    ] ,
                ] ,
                [
                    'name'       => 'Royalty & Rewards' ,
                    'language'   => 'menus' ,
                    'url'        => '#' ,
                    'icon'       => 'lab lab-pos' ,
                    'priority'   => 100 ,
                    'status'     => 1 ,
                    'svg'        => null ,
                    'created_at' => now() ,
                    'updated_at' => now() ,
                    'children'   => [
                        [
                            'name'       => 'Packages' ,
                            'url'        => 'royalty' ,
                            'language'   => 'royalty' ,
                            'icon'       => 'lab lab-pos' ,
                            'priority'   => 100 ,
                            'svg'        => 'loyalty_packages.svg' ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ] ,
                        [
                            'name'       => 'Benefits' ,
                            'url'        => 'benefits' ,
                            'language'   => 'benefits' ,
                            'icon'       => 'lab lab-pos' ,
                            'svg'        => 'loyalty_benefits.svg' ,
                            'priority'   => 100 ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ] ,
                        [
                            'name'       => 'Royalty Customers' ,
                            'url'        => 'royalty/customers' ,
                            'language'   => 'customers' ,
                            'icon'       => 'lab lab-pos' ,
                            'svg'        => 'customer_royalty.svg' ,
                            'priority'   => 100 ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ] ,
                        [
                            'name'       => 'Special Days' ,
                            'url'        => 'royalty/special-days' ,
                            'language'   => 'special_days' ,
                            'icon'       => 'lab lab-pos' ,
                            'svg'        => 'special_day.svg' ,
                            'priority'   => 100 ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ] ,
                        [
                            'name'       => 'Royalty Settings' ,
                            'url'        => 'royalty/settings' ,
                            'language'   => 'loyalty_settings' ,
                            'icon'       => 'lab lab-pos' ,
                            'svg'        => 'loyalty_settings.svg' ,
                            'priority'   => 100 ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ] ,
                    ] ,

                ] ,

                [
                    'name'       => 'Promo' ,
                    'language'   => 'promo' ,
                    'url'        => '#' ,
                    'icon'       => 'lab ' ,
                    'priority'   => 100 ,
                    'status'     => 1 ,
                    'created_at' => now() ,
                    'updated_at' => now() ,
                    'svg'        => null ,
                    'children'   => [
                        [
                            'name'       => 'Offers' ,
                            'language'   => 'offers' ,
                            'url'        => 'offers' ,
                            'icon'       => 'lab lab-offers' ,
                            'priority'   => 100 ,
                            'svg'        => null ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()

                        ]
                    ]
                ] ,
                [
                    'name'       => 'Expenses & Categories' ,
                    'language'   => 'expenses' ,
                    'url'        => '#' ,
                    'icon'       => 'lab lab-item' ,
                    'priority'   => 100 ,
                    'svg'        => null ,
                    'status'     => 1 ,
                    'created_at' => now() ,
                    'updated_at' => now() ,
                    'children'   => [
                        [
                            'name'       => 'Categories' ,
                            'language'   => 'categories' ,
                            'url'        => 'categories' ,
                            'icon'       => 'lab lab-line-items' ,
                            'svg'        => 'expenses_category.svg' ,
                            'priority'   => 100 ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()

                        ] ,
                        [
                            'name'       => 'Expenses' ,
                            'url'        => 'expenses' ,
                            'language'   => 'expenses' ,
                            'icon'       => 'lab lab-line-add-purchase' ,
                            'svg'        => 'expenses.svg' ,
                            'priority'   => 100 ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ] ,
                    ]
                ] ,
                [
                    'name'       => 'Users' ,
                    'language'   => 'users' ,
                    'url'        => '#' ,
                    'icon'       => 'lab ' ,
                    'priority'   => 100 ,
                    'status'     => 1 ,
                    'created_at' => now() ,
                    'svg'        => null ,
                    'updated_at' => now() ,
                    'children'   => [
                        [
                            'name'       => 'Administrators' ,
                            'language'   => 'administrators' ,
                            'url'        => 'administrators' ,
                            'icon'       => 'lab lab-administrators' ,
                            'priority'   => 100 ,
                            'status'     => 1 ,
                            'svg'        => null ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ] ,
                        [
                            'name'       => 'Customers' ,
                            'language'   => 'customers' ,
                            'url'        => 'customers' ,
                            'icon'       => 'lab lab-customers' ,
                            'priority'   => 100 ,
                            'status'     => 1 ,
                            'svg'        => null ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ] ,
                        [
                            'name'       => 'Employees' ,
                            'language'   => 'employees' ,
                            'url'        => 'employees' ,
                            'icon'       => 'lab lab-employee' ,
                            'priority'   => 100 ,
                            'status'     => 1 ,
                            'svg'        => null ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ] ,
                    ]
                ] ,
                [
                    'name'       => 'Accounts' ,
                    'language'   => 'accounts' ,
                    'url'        => '#' ,
                    'icon'       => 'lab ' ,
                    'priority'   => 100 ,
                    'status'     => 1 ,
                    'svg'        => null ,
                    'created_at' => now() ,
                    'updated_at' => now() ,
                    'children'   => [
                        [
                            'name'       => 'Transactions' ,
                            'language'   => 'transactions' ,
                            'url'        => 'transactions' ,
                            'icon'       => 'lab lab-transactions' ,
                            'priority'   => 100 ,
                            'status'     => 1 ,
                            'svg'        => null ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ]
                    ]
                ] ,
                [
                    'name'       => 'Activity Logs' ,
                    'language'   => 'activity_logs' ,
                    'url'        => '#' ,
                    'icon'       => 'lab ' ,
                    'priority'   => 100 ,
                    'status'     => 1 ,
                    'svg'        => null ,
                    'created_at' => now() ,
                    'updated_at' => now() ,
                    'children'   => [
                        [
                            'name'       => 'Logs' ,
                            'language'   => 'logs' ,
                            'url'        => 'activity_logs' ,
                            'icon'       => 'lab lab-transactions' ,
                            'priority'   => 100 ,
                            'svg'        => 'activity_logs.svg' ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ]
                    ]
                ] ,
                [
                    'name'       => 'Reports' ,
                    'language'   => 'reports' ,
                    'url'        => '#' ,
                    'icon'       => 'lab ' ,
                    'priority'   => 100 ,
                    'status'     => 1 ,
                    'svg'        => null ,
                    'created_at' => now() ,
                    'updated_at' => now() ,
                    'children'   => [
                        [
                            'name'       => 'Sales Report' ,
                            'language'   => 'sales_report' ,
                            'url'        => 'sales-report' ,
                            'icon'       => 'lab lab-sales-report' ,
                            'priority'   => 100 ,
                            'status'     => 1 ,
                            'svg'        => null ,
                            'created_at' => now() ,
                            'updated_at' => now()

                        ] ,

                        [
                            'name'       => 'Items Report' ,
                            'language'   => 'items_report' ,
                            'url'        => 'items-report' ,
                            'icon'       => 'lab lab-items-report' ,
                            'priority'   => 100 ,
                            'status'     => 1 ,
                            'svg'        => null ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ] ,
                        [
                            'name'       => 'Production Report' ,
                            'language'   => 'production_report' ,
                            'url'        => 'production-report' ,
                            'icon'       => 'lab lab-items-report' ,
                            'priority'   => 100 ,
                            'status'     => 1 ,
                            'svg'        => null ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ] ,
                    ]
                ] ,
                [
                    'name'       => 'Payments' ,
                    'language'   => 'subscriptions' ,
                    'url'        => '#' ,
                    'icon'       => 'lab ' ,
                    'svg'        => null ,
                    'priority'   => 100 ,
                    'status'     => 1 ,
                    'created_at' => now() ,
                    'updated_at' => now() ,
                    'children'   => [
                        [
                            'name'       => 'Subscriptions' ,
                            'language'   => 'subscriptions' ,
                            'url'        => 'subscriptions' ,
                            'icon'       => 'lab lab-line-settings' ,
                            'priority'   => 100 ,
                            'svg'        => null ,
                            'status'     => 1 ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ]
                    ]
                ] ,
                [
                    'name'       => 'Setup' ,
                    'language'   => 'setup' ,
                    'url'        => '#' ,
                    'icon'       => 'lab ' ,
                    'priority'   => 100 ,
                    'status'     => 1 ,
                    'svg'        => null ,
                    'created_at' => now() ,
                    'updated_at' => now() ,
                    'children'   => [
                        [
                            'name'       => 'Settings' ,
                            'language'   => 'settings' ,
                            'url'        => 'settings' ,
                            'icon'       => 'lab lab-settings' ,
                            'priority'   => 100 ,
                            'status'     => 1 ,
                            'svg'        => null ,
                            'created_at' => now() ,
                            'updated_at' => now()
                        ]
                    ]
                ]
            ];
            Menu::insert(AppLibrary::associativeToNumericArrayBuilder($menus));
        }
    }
