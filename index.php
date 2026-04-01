<?php 

class Product {
    private $id;
    private $name;
    private $price;
    public function __construct($id, $name, $price) {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
    }
    public function getId() {
        return $this->id;
    }
    public function getName() {
        return $this->name;
    }
    public function getPrice(): float {
        return $this->price;
    }
}

$product1 = new Product(1, 'iPhone', 1000);
$product2 = new Product(2, 'Mouse', 100);

class OrderItem { 
    public Product $product;
    public int $quantity;
    public function __construct(Product $product, int $quantity) {
        $this->product = $product;
        $this->quantity = $quantity;
    }
    public function getTotalPrice(): float {
        return $this->product->getPrice() * $this->quantity;}
}
class Order {
    public $id;
    public $item;
    public array $items = [];
    public $discount = 0;
    public function addItem(OrderItem $item ) {
        $this->items[] = $item;
    }
    public function getSubtotal(): float {
        $subtotal = 0;
        foreach ($this->items as $item) {
            $subtotal += $item->getTotalPrice();
        }
        return $subtotal;
    }
    public function setDiscount(DiscountInterface $discount): void {
        $this->discount = $discount->calculateDiscount($this->getSubtotal());
    }
    public function getDiscountAmount(): float {
        return $this->discount;
    }
    public function getTotal(): float {
        return $this->getSubtotal() - $this->getDiscountAmount();
    }
}
interface DiscountInterface {
    public function calculateDiscount(float $amount): float;
}
class PercentageDiscount implements DiscountInterface {
    private $percentage;
    public function __construct(float $percentage) {
        $this->percentage = $percentage;
    }
    public function calculateDiscount(float $amount): float {
        return $amount * ($this->percentage / 100);
    }
}
class FixedAmountDiscount implements DiscountInterface {
    private $amount;
    public function __construct(float $amount) {
        $this->amount = $amount;
    }
    public function calculateDiscount(float $amount): float {
        return min($this->amount, $amount);
    }
}
$order = new Order(1);
$order->addItem(new OrderItem($product1, 1));
$order->addItem(new OrderItem($product2, 2));

$order->setDiscount(new PercentageDiscount(10));

echo $order->getTotal();
