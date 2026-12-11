<?php

namespace pbo\marketplace;

interface pembayaran
{
    public function pay();
}

class payment implements pembayaran
{
    public function pay()
    {
        return 'metode pembayaran';
    }
}