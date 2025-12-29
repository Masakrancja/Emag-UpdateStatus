<?php
declare(strict_types=1);

namespace Piotr\Updatestatus;

class Api
{
    private string $url;
    private string $user;
    private string $pass;

    public function __construct(
        string $url, 
        string $user, 
        string $pass
    )
    {
        $this->url = $url;
        $this->user = $user;
        $this->pass = $pass;
    }

    public function getProductsCount(): array
    {
        $type = 'POST';
        $url = $this->url . '/product_offer/count';
        return $this->commandRequest(
            $url, 
            $type
        );
    }

    public function getProducts(
        int $currentPage = 1,
        int $itemsPerPage = 1
    ): array
    {
        $type = 'POST';
        $content = [
            'currentPage' => $currentPage,
            'itemsPerPage' => $itemsPerPage
        ];
        $url = $this->url . '/product_offer/read';
        return $this->commandRequest(
            $url, 
            $type,
            $content
        );
    }

    public function updateSalePrice(
        int $id,
        float $sale_price
    ): array
    {
        $type = 'POST';
        $content = [
            [
                'id'=> $id,
                'sale_price' => $sale_price,
            ],
        ];
        $url = $this->url . '/product_offer/save';
        return $this->commandRequest(
            $url, 
            $type,
            $content
        );
    }

    public function updateStatus(
        int $id,
        int $status
    ): array
    {
        $type = 'POST';
        $content = [
            [
                'id'=> $id,
                'status' => $status,
            ],
        ];
        $url = $this->url . '/product_offer/save';
        return $this->commandRequest(
            $url, 
            $type,
            $content
        );
    }

    public function updateStock(
        int $id, 
        int $stock
    ): array
    {
        $type = 'PATCH';
        $content = [
            'stock' => $stock,
        ];
        $url = $this->url . '/offer_stock/' . (string) $id;
        return $this->commandRequest(
            $url, 
            $type,
            $content
        );
        
    }

    private function hash(
        string $user, 
        string $pass
    ): string
    {
        return base64_encode($user . ':' . $pass);
    }

    private function getHeaders(): array
    {
        return [
            'Authorization: Basic ' . $this->hash(
                $this->user, $this->pass
            ),
            'Content-Type: application/json',
        ];
    }

    private function commandRequest(
        string $url,
        string $type = 'GET', 
        $content = null
    ): array
    {
        $result = [];
        $headers = $this->getHeaders();
        if ($content !== null) {
            if (is_object($content) || is_array($content)) {
                $content = json_encode(
                    $content, 
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                );
            }
        }
        $ch = $this->getCurl(
            $url, $headers, $type, $content
        );
        $response = json_decode(curl_exec($ch));
        $resultCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        $result['response'] = $response;
        $result['resultCode'] = $resultCode;
        return $result;
    }

    private function getCurl(
        string $url,
        array $headers,
        string $type,
        ?string $content = null
    ) {
        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $type
        ));
        if ($content !== null) {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $content);
        }
        return $ch;
    }


}
