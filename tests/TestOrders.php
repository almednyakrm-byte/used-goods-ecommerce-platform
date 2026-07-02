<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use OrdersModule\OrdersController;

class TestOrders extends TestCase
{
    private $ordersController;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(\PDO::class);
        $this->ordersController = new OrdersController($this->pdo);
    }

    public function testGetAllOrders()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM orders')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->ordersController->getAllOrders($request, $response);
    }

    public function testGetOrderById()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM orders WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->ordersController->getOrderById($request, $response);
    }

    public function testCreateOrder()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn([
                'customer_id' => 1,
                'order_date' => '2022-01-01',
                'total' => 100.00,
            ]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO orders (customer_id, order_date, total) VALUES (:customer_id, :order_date, :total)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->ordersController->createOrder($request, $response);
    }

    public function testUpdateOrder()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn([
                'customer_id' => 1,
                'order_date' => '2022-01-01',
                'total' => 100.00,
            ]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE orders SET customer_id = :customer_id, order_date = :order_date, total = :total WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->ordersController->updateOrder($request, $response);
    }

    public function testDeleteOrder()
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM orders WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->ordersController->deleteOrder($request, $response);
    }
}