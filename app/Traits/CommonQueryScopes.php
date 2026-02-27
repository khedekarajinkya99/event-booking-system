<?php

trait CommonQueryScopes
{
 public function scopeFilterByDate($q,$date)
 {
  return $q->whereDate('date',$date);
 }

 public function scopeSearchByTitle($q,$title)
 {
  return $q->where(
    'title','like',"%$title%"
  );
 }
}
