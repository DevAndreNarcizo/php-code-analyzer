<?php

final class ProblematicClass
{
    public function __construct($a, $b, $c, $d, $e, $f)
    {
    }

    public function run($value)
    {
        if ($value) {
            return true;
        }

        return false;
    }
}
