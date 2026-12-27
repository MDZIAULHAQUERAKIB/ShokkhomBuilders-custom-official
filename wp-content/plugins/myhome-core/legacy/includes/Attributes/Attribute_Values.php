<?php

namespace MyHomeCore\Attributes;


/**
 * Class Attribute_Values
 * @package MyHomeCore\Attributes
 */
class Attribute_Values implements \Iterator, \Countable
{

    /**
     * @var Attribute_Value[]
     */
    private $values;

    /**
     * Attribute_Values constructor.
     *
     * @param Attribute_Value[] $values
     */
    public function __construct($values = array())
    {
        $this->values = $values;
    }

    /**
     * @param Attribute_Value $attribute_value
     */
    public function add(Attribute_Value $attribute_value): void
    {
        $this->values[] = $attribute_value;
    }

    /**
     * @param int $index
     *
     * @return bool|mixed|Attribute_Value
     */
    public function get($index): mixed
    {
        if (array_key_exists($index, $this->values)) {
            return $this->values[$index];
        }

        return false;
    }

    /**
     * @return Attribute_Value[]
     */
    public function get_data(): array
    {
        $values = array();
        foreach ($this->values as $value) {
            $values[] = $value->get_data();
        }

        return $values;
    }

    /**
     * @return array
     */
    public function get_slugs(): array
    {
        $slugs = array();
        foreach ($this->values as $value) {
            $slugs[] = $value->get_slug();
        }

        return $slugs;
    }

    /**
     * @return array
     */
    public function get_names(): array
    {
        $names = array();
        foreach ($this->values as $value) {
            $names[] = $value->get_name();
        }

        return $names;
    }

    /**
     * @return Attribute_Value
     */
    public function current(): mixed
    {
        return current($this->values);
    }

    /**
     * @return mixed|Attribute_Value
     */
    public function next(): void
    {
        next($this->values);
    }

    /**
     * @return mixed
     */
    public function key(): mixed
    {
        return key($this->values);
    }

    /**
     * @return bool
     */
    public function valid(): bool
    {
        $key = key($this->values);

        return ($key !== null && $key !== false);
    }

    public function rewind(): void
    {
        reset($this->values);
    }

    /**
     * @return int
     */
    public function count(): int
    {
        return count($this->values);
    }

    /**
     * @return Attribute_Value[]
     */
    public function get_array(): array
    {
        return $this->values;
    }

}