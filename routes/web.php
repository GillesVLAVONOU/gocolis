<?php
declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\ClientController;
use App\Controllers\CourierController;
use App\Controllers\DashboardController;
use App\Controllers\DeliveryController;
use App\Controllers\InvoiceController;
use App\Controllers\LivreurController;
use App\Controllers\OrderController;
use App\Controllers\PaymentController;
use App\Controllers\StorefrontController;
use App\Controllers\TarifController;
use App\Controllers\UserController;

return static function (\App\Core\Router $router): void {
    $router->add('GET', '/vitrine', [StorefrontController::class, 'index'], false);
    $router->add('POST', '/vitrine/order', [StorefrontController::class, 'submitOrder'], false);
    $router->add('GET', '/vitrine/facture/{id}', [StorefrontController::class, 'invoice'], false);
    $router->add('GET', '/vitrine/facture/{id}/download', [StorefrontController::class, 'downloadInvoice'], false);
    $router->add('POST', '/vitrine/facture/{id}/pay', [StorefrontController::class, 'pay'], false);

    $router->add('GET', '/login', [AuthController::class, 'loginForm'], false);
    $router->add('POST', '/login', [AuthController::class, 'login'], false);
    $router->add('GET', '/password-admin-tool', [AuthController::class, 'passwordTool'], false);
    $router->add('POST', '/password-admin-tool', [AuthController::class, 'passwordTool'], false);
    $router->add('GET', '/logout', [AuthController::class, 'logout'], true);

    $router->add('GET', '/', [DashboardController::class, 'index'], true, ['Admin', 'Agent']);
    $router->add('GET', '/dashboard', [DashboardController::class, 'index'], true, ['Admin', 'Agent']);

    $router->add('GET', '/clients', [ClientController::class, 'index'], true, ['Admin', 'Agent']);
    $router->add('POST', '/clients/store', [ClientController::class, 'store'], true, ['Admin', 'Agent']);
    $router->add('POST', '/clients/update/{id}', [ClientController::class, 'update'], true, ['Admin', 'Agent']);
    $router->add('GET', '/clients/delete/{id}', [ClientController::class, 'destroy'], true, ['Admin']);

    $router->add('GET', '/orders', [OrderController::class, 'index'], true, ['Admin', 'Agent']);
    $router->add('POST', '/orders/store', [OrderController::class, 'store'], true, ['Admin', 'Agent']);
    $router->add('POST', '/orders/update/{id}', [OrderController::class, 'update'], true, ['Admin', 'Agent']);
    $router->add('GET', '/orders/details/{id}', [OrderController::class, 'details'], true, ['Admin', 'Agent']);
    $router->add('GET', '/orders/delete/{id}', [OrderController::class, 'destroy'], true, ['Admin']);

    $router->add('GET', '/deliveries', [DeliveryController::class, 'index'], true, ['Admin', 'Agent']);
    $router->add('POST', '/deliveries/store', [DeliveryController::class, 'store'], true, ['Admin', 'Agent']);
    $router->add('POST', '/deliveries/status/{id}', [DeliveryController::class, 'updateStatus'], true, ['Admin', 'Agent']);

    $router->add('GET', '/livreurs', [LivreurController::class, 'index'], true, ['Admin']);
    $router->add('POST', '/livreurs/store', [LivreurController::class, 'store'], true, ['Admin']);
    $router->add('POST', '/livreurs/update/{id}', [LivreurController::class, 'update'], true, ['Admin']);
    $router->add('GET', '/livreurs/delete/{id}', [LivreurController::class, 'destroy'], true, ['Admin']);

    $router->add('GET', '/tarifs', [TarifController::class, 'index'], true, ['Admin']);
    $router->add('POST', '/tarifs/store', [TarifController::class, 'store'], true, ['Admin']);
    $router->add('POST', '/tarifs/update/{id}', [TarifController::class, 'update'], true, ['Admin']);
    $router->add('GET', '/tarifs/delete/{id}', [TarifController::class, 'destroy'], true, ['Admin']);

    $router->add('GET', '/invoices', [InvoiceController::class, 'index'], true, ['Admin', 'Agent']);
    $router->add('GET', '/invoices/show/{id}', [InvoiceController::class, 'show'], true, ['Admin', 'Agent']);
    $router->add('POST', '/invoices/generate', [InvoiceController::class, 'generate'], true, ['Admin', 'Agent']);

    $router->add('GET', '/payments', [PaymentController::class, 'index'], true, ['Admin', 'Agent']);
    $router->add('POST', '/payments/store', [PaymentController::class, 'store'], true, ['Admin', 'Agent']);

    $router->add('GET', '/users', [UserController::class, 'index'], true, ['Admin']);
    $router->add('POST', '/users/store', [UserController::class, 'store'], true, ['Admin']);
    $router->add('POST', '/users/update/{id}', [UserController::class, 'update'], true, ['Admin']);
    $router->add('GET', '/users/delete/{id}', [UserController::class, 'destroy'], true, ['Admin']);

    $router->add('GET', '/courier/deliveries', [CourierController::class, 'deliveries'], true, ['Livreur']);
    $router->add('POST', '/courier/deliveries/status/{id}', [CourierController::class, 'updateStatus'], true, ['Livreur']);
    $router->add('POST', '/courier/deliveries/confirm/{id}', [CourierController::class, 'confirm'], true, ['Livreur']);
};
