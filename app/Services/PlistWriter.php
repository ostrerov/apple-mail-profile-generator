<?php

namespace App\Services;

use InvalidArgumentException;
use XMLWriter;

class PlistWriter
{
    /**
     * Сериализует ассоциативный массив в Apple plist XML. Экранирование
     * значений гарантирует XMLWriter, булевы значения — пустые элементы
     * <true/> и <false/> по требованиям формата.
     *
     * @param  array<string, mixed>  $root
     */
    public function toXml(array $root): string
    {
        $xml = new XMLWriter;
        $xml->openMemory();
        $xml->setIndent(true);
        $xml->setIndentString('    ');
        $xml->startDocument('1.0', 'UTF-8');
        $xml->writeDtd('plist', '-//Apple//DTD PLIST 1.0//EN', 'http://www.apple.com/DTDs/PropertyList-1.0.dtd');
        $xml->startElement('plist');
        $xml->writeAttribute('version', '1.0');
        $this->writeValue($xml, $root);
        $xml->endElement();
        $xml->endDocument();

        return $xml->outputMemory();
    }

    private function writeValue(XMLWriter $xml, mixed $value): void
    {
        match (true) {
            is_bool($value) => $xml->writeElement($value ? 'true' : 'false'),
            is_int($value) => $xml->writeElement('integer', (string) $value),
            is_string($value) => $xml->writeElement('string', $value),
            is_array($value) && array_is_list($value) => $this->writeArray($xml, $value),
            is_array($value) => $this->writeDict($xml, $value),
            default => throw new InvalidArgumentException(
                sprintf('Unsupported plist value type [%s].', get_debug_type($value)),
            ),
        };
    }

    /**
     * @param  list<mixed>  $values
     */
    private function writeArray(XMLWriter $xml, array $values): void
    {
        $xml->startElement('array');

        foreach ($values as $value) {
            $this->writeValue($xml, $value);
        }

        $xml->endElement();
    }

    /**
     * @param  array<string, mixed>  $dict
     */
    private function writeDict(XMLWriter $xml, array $dict): void
    {
        $xml->startElement('dict');

        foreach ($dict as $key => $value) {
            $xml->writeElement('key', (string) $key);
            $this->writeValue($xml, $value);
        }

        $xml->endElement();
    }
}
