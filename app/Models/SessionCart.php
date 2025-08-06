<?php

namespace App\Models;

class SessionCart
{
    public $items = null;
    public $totalQty = 0;
    public $totalPrice = 0;
    public $newqty = 0;
    public function __construct($oldCart)
    {
        if ($oldCart) {
            $this->items = $oldCart->items;
            $this->totalQty = $oldCart->totalQty;
            $this->totalPrice = $oldCart->totalPrice;
            $this->newqty =  $oldCart->newqty;
        }
    }
    public function add($qty, $item, $pid)
    {
        $storedItem = ['qty' => '0', 'price' => $item['price'], 'item' => $item];
        if ($this->items) {
            if (array_key_exists($pid, $this->items)) {
                $storedItem = $this->items[$pid];
            }
        }
        $storedItem['qty'] = $storedItem['qty'] + $qty;
        $storedItem['price'] = $item['price'] * $storedItem['qty'];
        $this->items[$pid] = $storedItem;
        $this->totalQty = +$qty;       /* $this->totalPrice =+ $item['price']*$storedItem['qty']; */
        $this->newqty += $qty;
    }
    public function reduceByOne($id)
    {
        $this->items[$id]['qty']--;
        $this->items[$id]['price'] -= $this->items[$id]['item']['price'];
        $this->totalQty--;
        $this->totalPrice -= $this->items[$id]['item']['price'];
        if ($this->items[$id]['qty'] <= 0) {
            unset($this->items[$id]);
        }
    }
    public function removeItem($id)
    {
        $this->totalQty -= $this->items[$id]['qty'];
        $this->totalPrice -= $this->items[$id]['price'];
        unset($this->items[$id]);
    }
}
