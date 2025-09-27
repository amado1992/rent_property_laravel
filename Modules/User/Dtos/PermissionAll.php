<?php

namespace Modules\User\Dtos;

/**
 * Class PermissionAll
 * @package Modules\User\Dtos
 */
class PermissionAll
{
    public static function getPermissions()
    {
        return [
            [
                'module' => 'Clientes',
                'permissions' => [
                    'customer.customers.read',
                    'customer.customers.create',
                    'customer.customers.update',
                    'customer.customers.destroy'
                ]
            ],
            [
                'module' => 'Sucursales',
                'permissions' => [
                    'common.branchOffices.read',
                    'common.branchOffices.create',
                    'common.branchOffices.update',
                    'common.branchOffices.destroy'
                ]
            ],
            [
                'module' => 'Proveedores',
                'permissions' => [
                    'provider.providers.read',
                    'provider.providers.create',
                    'provider.providers.update',
                    'provider.providers.destroy'
                ]
            ],
            [
                'module' => 'Productos',
                'permissions' => [
                    'product.products.read',
                    'product.products.create',
                    'product.products.update',
                    'product.products.destroy'
                ]
            ],
            [
                'module' => 'Usuarios',
                'permissions' => [
                    'user.users.read',
                    'user.users.create',
                    'user.users.update',
                    'user.users.destroy'
                ]
            ],
            [
                'module' => 'Roles',
                'permissions' => [
                    'user.roles.read',
                    'user.roles.create',
                    'user.roles.update',
                    'user.roles.destroy'
                ]
            ],
            [
                'module' => 'Configuraciones',
                'permissions' => [
                    'configuration.configurations.read',
                    'configuration.configurations.create',
                    'configuration.configurations.update',
                    'configuration.configurations.destroy'
                ]
            ],
            [
                'module' => 'Ordenes',
                'permissions' => [
                    'order.orders.read',
                    'order.orders.create',
                    'order.orders.update',
                    'order.orders.destroy'
                ]
            ],
            [
                'module' => 'Propietarios',
                'permissions' => [
                    'proprietary.proprietors.read',
                    'proprietary.proprietors.create',
                    'proprietary.proprietors.update',
                    'proprietary.proprietors.destroy'
                ]
            ],
            [
                'module' => 'Propiedades',
                'permissions' => [
                    'property.properties.read',
                    'property.properties.create',
                    'property.properties.update',
                    'property.properties.destroy'
                ]
            ],
            [
                'module' => 'Unidades',
                'permissions' => [
                    'unit.units.read',
                    'unit.units.create',
                    'unit.units.update',
                    'unit.units.destroy'
                ]
            ],
            [
                'module' => 'Inventarios',
                'permissions' => [
                    'inventory.inventories.read',
                    'inventory.inventories.create',
                    'inventory.inventories.update',
                    'inventory.inventories.destroy'
                ]
            ],
            [
                'module' => 'Contratos',
                'permissions' => [
                    'contract.contracts.read',
                    'contract.contracts.create',
                    'contract.contracts.update',
                    'contract.contracts.destroy'
                ]
            ],
            [
                'module' => 'Facturas',
                'permissions' => [
                    'invoice.invoices.read',
                    'invoice.invoices.create',
                    'invoice.invoices.update',
                    'invoice.invoices.destroy'
                ]
            ],
            [
                'module' => 'Pagos',
                'permissions' => [
                    'payment.payments.read',
                    'payment.payments.create',
                    'payment.payments.update',
                    'payment.payments.destroy'
                ]
            ],
            [
                'module' => 'Gastos',
                'permissions' => [
                    'expense.expenses.read',
                    'expense.expenses.create',
                    'expense.expenses.update',
                    'expense.expenses.destroy'
                ]
            ]
        ];
    }
}
