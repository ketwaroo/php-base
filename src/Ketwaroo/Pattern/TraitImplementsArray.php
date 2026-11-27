<?php

namespace Ketwaroo\Pattern;

/**
 * Description of TraitImplementsArray
 *
 * @author Yaasir Ketwaroo
 */
trait TraitImplementsArray {

    /**
     * @return \Iterator|\ArrayAccess|\Countable
     */
    abstract public function getIterator();

    public function offsetExists(mixed $offset): bool {
        return $this->getIterator()->offsetExists($offset);

    }

    public function offsetGet($offset): mixed {
        return $this->getIterator()->offsetGet($offset);

    }

    public function offsetSet(mixed $offset, mixed $value): void {
        $this->getIterator()->offsetSet($offset, $value);

    }

    public function offsetUnset(mixed $offset): void {
        $this->getIterator()->offsetUnset($offset);

    }

    public function count(): int {
        return $this->getIterator()->count();

    }

    public function current(): mixed {
        return $this->getIterator()->current();

    }

    public function key(): mixed {
        return $this->getIterator()->key();

    }

    public function next(): void {
        $this->getIterator()->next();

    }

    public function rewind(): void {
        $this->getIterator()->rewind();

    }

    public function valid(): bool {
        return $this->getIterator()->valid();

    }
}
