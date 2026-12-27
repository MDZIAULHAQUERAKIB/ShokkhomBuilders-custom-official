<?php

namespace MyHomeCore\Estates;


/**
 * Class Estates
 * @package MyHomeCore\Estates
 */
class Estates implements \Iterator, \Countable
{

    const DEFAULT_DATA = 'get_data';
    const MARKER_DATA = 'get_marker_data';

    /**
     * @var Estate[]
     */
    private $estates;

    /**
     * Estates constructor.
     *
     * @param Estate[] $estates
     */
    public function __construct($estates = array())
    {
        $this->estates = $estates;
    }

    /**
     * @param Estate $estate
     */
    public function add(Estate $estate): void
    {
        $this->estates[] = $estate;
    }

    /**
     * @param string $data_type
     *
     * @return array
     */
    public function get_data($data_type = self::DEFAULT_DATA): array
    {
        $data = array();
        foreach ($this->estates as $estate) {
            $data[] = $estate->$data_type();
        }

        return $data;
    }

    /**
     * @return mixed|Estate
     */
    public function current(): mixed
    {
        return current($this->estates);
    }

    /**
     * @return mixed|Estate
     */
    public function next(): void
    {
        next($this->estates);
    }

    /**
     * @return mixed
     */
    public function key(): mixed
    {
        return key($this->estates);
    }

    /**
     * @return bool
     */
    public function valid(): bool
    {
        $key = key($this->estates);

        return ($key !== null && $key !== false);
    }

    public function rewind(): void
    {
        reset($this->estates);
    }

    /**
     * @return int
     */
    public function count(): int
    {
        return count($this->estates);
    }

}