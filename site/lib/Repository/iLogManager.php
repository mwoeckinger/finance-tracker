<?php

namespace Repository;

interface iLogManager {
    public static function log(mixed $meta = null): void;
}