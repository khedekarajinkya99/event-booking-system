<?php

namespace App\Services;

class PaymentService
{
 public function process()
 {
  return rand(0,1)
      ? 'success'
      : 'failed';
 }
}
