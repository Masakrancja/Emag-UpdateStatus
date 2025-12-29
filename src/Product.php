<?php

declare(strict_types=1);

namespace Piotr\Updatestatus;

class Product
{
    private DB $db;

    public function __construct(DB $db)
    {
        $this->db = $db;
    }

    public function getProductCount(): int
    {
        $sql = 'SELECT COUNT(*) as c FROM emag_ro_products';
        try {
            $stmt = $this->db->getConn()->query($sql);
            $result = $stmt->fetch();
            return (int) $result['c'];
        } catch (\PDOException $e) {
            return 0;
        }
    }

    public function getProducts(
        int $offset, 
        int $limit
    ): array
    {
        $sql = '
            SELECT 
                emag_id as id, 
                ean, 
                general_stock as stock, 
                sale_price as price, 
                status 
            FROM emag_ro_products 
            LIMIT :limit 
            OFFSET :offset';
        try {
            $stmt = $this->db->getConn()->prepare($sql);
            $stmt->bindValue(
                ':limit', 
                $limit, 
                \PDO::PARAM_INT
            );
            $stmt->bindValue(
                ':offset', 
                $offset, 
                \PDO::PARAM_INT
            );
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            return [];
        }
    }

    public function getStock(string $ean): int
    {
        $sql = '
            SELECT ilosc 
            FROM magazyn_sexshop 
            WHERE ean = :ean';
        try {
            $stmt = $this->db->getConn()->prepare($sql);
            $stmt->bindValue(
                ':ean', 
                $ean, 
                \PDO::PARAM_STR
            );
            $stmt->execute();
            $result = $stmt->fetch();
            return (int) $result['ilosc'];
        } catch (\PDOException $e) {
            return 0;
        }
    }

    public function getStockToEmag(int $stock): int
    {
        if ($stock < 3) {
            return 0;
        }
        if ($stock < 10) {
            return 3;
        }
        if ($stock < 20) {
            return 7;
        }
        if ($stock < 50) {
            return 15;
        }
        return 20;
    }
}