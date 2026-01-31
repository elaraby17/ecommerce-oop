<?php

namespace EcommerceOop\EcommerceOop;

use PDO;

class product
{
    private int $id;
    private string $title;
    private float $price;
    private float $discount;
    private string $description;
    private int $stock;
    private string $image;
    private string $categories;
    private string $color;
    private string $advantage;
    private string $createdAt;

    public
    function __construct(
        int $id,
        string $title,
        float $price,
        float $discount,
        string $description,
        int $stock,
        string $image,
        string $categories,
        string $color,
        string $advantage,
        string $createdAt,

    ) {
        $this->id = $id;
        $this->title = $title;
        $this->price = $price;
        $this->discount = $discount;
        $this->description = $description;
        $this->stock = $stock;
        $this->image = $image;
        $this->categories = $categories;
        $this->color = $color;
        $this->advantage = $advantage;
        $this->createdAt = $createdAt;
    }


    // Getters
    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getDiscount(): float
    {
        return $this->discount;
    }
    public function getDescription(): string
    {
        return $this->description;
    }
    public function getStock(): int
    {
        return $this->stock;
    }
    public function getImage(): string
    {
        return $this->image;
    }
    public function getCategories(): string
    {
        return $this->categories;
    }
    public function getColor(): string
    {
        return $this->color;
    }
    public function getAdvantage(): string
    {
        return $this->advantage;
    }
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }



    public static function create(
        PDO $db,
        string $title,
        float $price,
        float $discount,
        string $description,
        int $stock,
        string $image,
        string $categories,
        string $color,
        string $advantage,
        string $createdAt,
    ): ?product {

        $stmt = $db->prepare('INSERT INTO products (title, price, discount, description, stock, image, categories, color, advantage, createdAt) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $success = $stmt->execute([
            $title,
            $price,
            $discount,
            $description,
            $stock,
            $image,
            $categories,
            $color,
            $advantage,
            $createdAt,
        ]);
        if ($success) {
            $id = (int)$db->lastInsertId();
            return new self(
                $id,
                $title,
                $price,
                $discount,
                $description,
                $stock,
                $image,
                $categories,
                $color,
                $advantage,
                $createdAt
            );
        }
        return null;
    }

    public static function getAll(PDO $db)
    {
        $stmt = $db->query('SELECT * FROM products');
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $products = [];
        foreach ($rows as $row) {
            $products[] = new product(
                (int)$row['id'],
                $row['title'],
                (float)$row['price'],
                (float)$row['discount'],
                $row['description'],
                (int)$row['stock'],
                $row['image'],
                $row['categories'],
                $row['color'],
                $row['advantage'],
                $row['createdAt']
            );
        }
        return $products;
    }
    public static function getById(PDO $db, int $id): ?product
    {
        $stmt = $db->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            return new product(
                (int)$row['id'],
                $row['title'],
                (float)$row['price'],
                (float)$row['discount'],
                $row['description'],
                (int)$row['stock'],
                $row['image'],
                $row['categories'],
                $row['color'],
                $row['advantage'],
                $row['createdAt']
            );
        }
        return null;
    }
}

?>