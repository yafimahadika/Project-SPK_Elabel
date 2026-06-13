<?php

namespace App\Support;

use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

class XlsxReader
{
    public function rows(string $path): array
    {
        $zip = new ZipArchive();

        if ($zip->open($path) !== true) {
            throw new RuntimeException('File Excel tidak dapat dibuka.');
        }

        $sharedStrings = $this->sharedStrings($zip);
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXml === false) {
            throw new RuntimeException('Sheet pertama tidak ditemukan di file Excel.');
        }

        $sheet = $this->xml($sheetXml);
        $rows = [];

        foreach ($sheet->sheetData->row as $row) {
            $values = [];

            foreach ($row->c as $cell) {
                $reference = (string) $cell['r'];
                $column = preg_replace('/[^A-Z]/', '', $reference);
                $index = $this->columnIndex($column);
                $type = (string) $cell['t'];

                if ($type === 's') {
                    $value = $sharedStrings[(int) $cell->v] ?? '';
                } elseif ($type === 'inlineStr') {
                    $value = (string) ($cell->is->t ?? '');
                } else {
                    $value = isset($cell->v) ? (string) $cell->v : '';
                }

                $values[$index] = trim($value);
            }

            if ($values === []) {
                $rows[] = [];
                continue;
            }

            ksort($values);
            $max = max(array_keys($values));
            $filled = [];

            for ($i = 0; $i <= $max; $i++) {
                $filled[] = $values[$i] ?? '';
            }

            $rows[] = $filled;
        }

        return $rows;
    }

    private function sharedStrings(ZipArchive $zip): array
    {
        $xml = $zip->getFromName('xl/sharedStrings.xml');

        if ($xml === false) {
            return [];
        }

        $strings = [];
        $root = $this->xml($xml);

        foreach ($root->si as $item) {
            $parts = [];

            if (isset($item->t)) {
                $parts[] = (string) $item->t;
            }

            foreach ($item->r as $run) {
                $parts[] = (string) $run->t;
            }

            $strings[] = implode('', $parts);
        }

        return $strings;
    }

    private function xml(string $content): SimpleXMLElement
    {
        $xml = simplexml_load_string($content);

        if (! $xml) {
            throw new RuntimeException('Format XML di dalam Excel tidak valid.');
        }

        return $xml;
    }

    private function columnIndex(string $column): int
    {
        $index = 0;

        foreach (str_split($column) as $char) {
            $index = ($index * 26) + (ord($char) - 64);
        }

        return $index - 1;
    }
}
