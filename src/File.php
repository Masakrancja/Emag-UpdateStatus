<?php
declare(strict_types=1);

namespace Piotr\Updatestatus;

class File
{
    private string $file;
    public function __construct(
        string $file
    ){
        $this->file = $file;
    }

    public function setOffset(
        int $offset
    ): void 
    {
        file_put_contents(
            $this->file, 
            $offset
        );
    }

    public function getOffset(): int
    {
        $result = 0;
        if (!file_exists($this->file)) {
            $this->setOffset($result);
        } else {
            $data = file_get_contents($this->file);
            $result = (int) $data;
        }
        return $result;
    }
}