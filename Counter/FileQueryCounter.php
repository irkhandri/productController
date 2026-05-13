<?php
namespace App\Counter;

use Override;

class FileQueryCounter implements QueryCounterInterface
{
    public function __construct(private string $filePath)
    {
        if (!file_exists($this->filePath)) {
            file_put_contents($this->filePath, '');
        }
    }

    /**
     * Update the count for a given product and saves it back to the file.
     * @param string $productId product identifier.
     * @return int new incremented count.
     */
    public function increment(string $productId): int
    {
        $data = $this->readFile();
        $data[$productId] = ($data[$productId] ?? 0) + 1;

        $almostFile = [];
        foreach ($data as $id => $queries) {
            $almostFile[] = "{$id}={$queries}";
        }
        file_put_contents($this->filePath, implode(PHP_EOL, $almostFile));

        return $data[$productId];
    }


    /**
     * Parses the storage file into an associative array.
     * @return array<string, int>
     */
    private function readFile(): array
    {
        $cnts = [];
        $iter = fopen($this->filePath, 'r');

        if ($iter) {
            while (($line = fgets($iter)) !== false) {
                $line = trim($line);

                if ($line === '' || !str_contains($line, '='))
                    continue;

                [$id, $cnt] = explode('=', $line, 2);
                $cnts[$id] = (int)$cnt;
            }
            fclose($iter);
        }
        return $cnts;
    }

}